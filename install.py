"""IDCHOMES installer: preview by default; never enables the theme or modifies DB."""
import argparse
import datetime
import hashlib
import json
from pathlib import Path
import shutil


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('--root', required=True, help='Paymenter project root')
    parser.add_argument('--backup', help='Required on apply; outside web root')
    parser.add_argument('--apply', action='store_true')
    args = parser.parse_args()
    source = Path(__file__).resolve().parent
    root = Path(args.root).resolve()
    if not (root / 'artisan').is_file() or not (root / 'themes/default').is_dir():
        raise RuntimeError('Not a complete Paymenter installation')
    checks = json.loads((source / 'SHA256SUMS.json').read_text(encoding='utf-8'))
    for name, digest in checks.items():
        item = source / name
        if not item.resolve().is_relative_to(source) or hashlib.sha256(item.read_bytes()).hexdigest() != digest:
            raise RuntimeError('Package integrity failed: ' + name)
    manifest = json.loads((source / 'public/idchomes/manifest.json').read_text())
    for entry in manifest.values():
        for name in [entry['file'], *entry.get('css', [])]:
            if not (source / 'public/idchomes' / name).is_file():
                raise RuntimeError('Missing built resource: ' + name)
    changes = {}

    def add(name, data):
        dest = root / name
        if not dest.resolve().is_relative_to(root) or dest.is_symlink():
            raise RuntimeError('Unsafe destination: ' + name)
        if not dest.exists() or dest.read_bytes() != data:
            changes[name] = data

    for folder in ['themes', 'public', 'lang']:
        for path in (source / folder).rglob('*'):
            if path.is_file():
                add(path.relative_to(source).as_posix(), path.read_bytes())
    baselines = json.loads((source / 'core-baselines.json').read_text())
    for name, expected in baselines.items():
        destination = root / name
        payload = (source / 'integration' / name).read_bytes()
        current = destination.read_bytes() if destination.exists() else b''
        if current != payload and hashlib.sha256(current).hexdigest() != expected:
            raise RuntimeError('Core differs from official v1.5.9; refusing overwrite: ' + name)
        add(name, payload)
    # Shared language entries preserve existing site customisations.
    for path in (source / 'language-packs').rglob('*'):
        if not path.is_file():
            continue
        name = 'lang/' + path.relative_to(source / 'language-packs').as_posix()
        existing = root / name
        if path.suffix == '.json':
            entries = json.loads(path.read_text(encoding='utf-8'))
            if existing.exists():
                entries.update(json.loads(existing.read_text(encoding='utf-8-sig')))
            add(name, json.dumps(entries, ensure_ascii=False, indent=2).encode('utf-8'))
        else:
            add(name, path.read_bytes())
    # Register labels without forcing the selected language.
    name = 'config/app.php'
    config = (root / name).read_text(encoding='utf-8')
    import re
    match = re.search(r"""(['"])available_locales\1\s*=>\s*\[""", config)
    if not match:
        raise RuntimeError('Unsupported available_locales configuration; manual review required')
    labels = {'zh': '简体中文', 'zh_TW': '繁體中文', 'zh-Jiang': '简体中文（兼容）'}
    entries = ''.join("\n        '" + key + "' => '" + value + "'," for key, value in labels.items()
                      if not re.search(r"['\"]" + re.escape(key) + r"['\"]\s*=>", config))
    add(name, (config[:match.end()] + entries + config[match.end():]).encode('utf-8'))
    print('PREVIEW:', len(changes), 'files; no database changes; theme remains unchanged')
    for name in changes:
        print(name)
    if not args.apply:
        return
    if not args.backup:
        raise RuntimeError('--backup outside web root is required')
    base = Path(args.backup).resolve()
    if base.is_relative_to(root) or root.is_relative_to(base):
        raise RuntimeError('Backup must be a separate private directory')
    backup = base / datetime.datetime.now().strftime('idchomes-%Y%m%d-%H%M%S-%f')
    backup.mkdir(parents=True)
    records = {}
    # Complete backups before writing any destination.
    for name in changes:
        dest = root / name
        records[name] = dest.exists()
        if dest.exists():
            target = backup / name
            target.parent.mkdir(parents=True, exist_ok=True)
            shutil.copy2(dest, target)
    (backup / 'restore-manifest.json').write_text(json.dumps(records, indent=2))
    try:
        for name, data in changes.items():
            dest = root / name
            dest.parent.mkdir(parents=True, exist_ok=True)
            dest.write_bytes(data)
    except Exception:
        for name, existed in records.items():
            dest = root / name
            if existed:
                shutil.copy2(backup / name, dest)
            elif dest.is_file():
                dest.unlink()
        raise
    print('FILES_INSTALLED; backup:', backup)
    print('Next steps:')
    print('  1. chown the written paths to the PHP user (e.g. www / 1000:1000).')
    print('  2. php artisan config:clear && php artisan view:clear && php artisan cache:clear && php artisan optimize:clear')
    print('  3. Set settings.theme = idchomes (Admin -> Settings, or SQL), then clear caches again.')
    print('  4. Admin -> Settings -> add zh / zh_TW / zh-Jiang to allowed languages.')


if __name__ == '__main__':
    main()
