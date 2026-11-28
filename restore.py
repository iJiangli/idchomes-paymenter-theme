"""Restore one installer backup.

Preview by default; writes only with --apply.

Switch the theme back to `default` in the admin panel (or the settings table)
BEFORE running this, otherwise the site will render with a missing theme.

Usage:
    python3 restore.py --root /path/to/paymenter --backup /root/idchomes-backups/idchomes-20261128-...
    python3 restore.py --root /path/to/paymenter --backup /root/idchomes-backups/idchomes-20261128-... --apply
"""
import argparse
import json
from pathlib import Path
import shutil


def prune_empty_dirs(root, candidates):
    """Remove directories that became empty, deepest first. Never removes root."""
    for _ in range(16):
        shrinking = set()
        for parent in candidates:
            if parent == root or not parent.is_dir():
                continue
            try:
                if not any(parent.iterdir()):
                    parent.rmdir()
                    shrinking.add(parent.parent)
            except OSError:
                pass
        if not shrinking:
            return
        candidates = shrinking


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('--root', required=True, help='Paymenter project root')
    parser.add_argument('--backup', required=True, help='Backup directory created by install.py')
    parser.add_argument('--apply', action='store_true')
    args = parser.parse_args()

    root = Path(args.root).resolve()
    backup = Path(args.backup).resolve()

    if not (root / 'artisan').is_file():
        raise RuntimeError('Invalid Paymenter root (artisan not found)')
    manifest_file = backup / 'restore-manifest.json'
    if not manifest_file.is_file():
        raise RuntimeError('Not an installer backup directory: ' + str(backup))

    records = json.loads(manifest_file.read_text(encoding='utf-8'))

    restore = {}
    remove = []
    for name, existed in records.items():
        dest = root / name
        original = backup / name
        if not dest.resolve().is_relative_to(root) or dest.is_symlink():
            raise RuntimeError('Unsafe restore path: ' + name)
        if existed:
            if not original.resolve().is_relative_to(backup) or not original.is_file():
                raise RuntimeError('Incomplete backup, missing: ' + name)
            restore[name] = original
        else:
            remove.append(name)

    print('PREVIEW: restore', len(restore), 'files, remove', len(remove),
          'files that the installer created')
    for name in sorted(restore):
        print('  RESTORE ' + name)
    for name in sorted(remove):
        print('  REMOVE  ' + name)

    if not args.apply:
        print()
        print('Nothing written. Re-run with --apply to perform the rollback.')
        return

    for name, src in restore.items():
        dest = root / name
        dest.parent.mkdir(parents=True, exist_ok=True)
        shutil.copy2(src, dest)
    for name in remove:
        dest = root / name
        if dest.is_file():
            dest.unlink()

    prune_empty_dirs(root, {root / name for name in remove} | {(root / n).parent for n in remove})

    print()
    print('RESTORED; clear config/views; review ownership. Database/settings unchanged.')
    print('Run: php artisan config:clear && php artisan view:clear && php artisan cache:clear && php artisan optimize:clear')


if __name__ == '__main__':
    main()
