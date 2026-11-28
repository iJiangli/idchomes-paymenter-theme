# IDC.HOMES 主题包 · Paymenter 1.5.9

一套完整的 Paymenter 前台主题：品牌配色、首页模块、产品目录、购物车、客户中心、工单页，附带中英简繁四套语言文件。

基于实际运行的站点源码只读导出，不是测试站临时补丁的叠加。**仅适配官方 Paymenter v1.5.9 基线**——安装器会逐文件比对 81 个核心文件的官方哈希，站点核心被改过就拒绝覆盖。

## 文档

| 文档 | 给谁看 |
|---|---|
| [USAGE.md](USAGE.md) | 人，手工安装。含完整命令、验证方法、回滚、排错 |
| [AI-INSTALL.md](AI-INSTALL.md) | 让 AI 助手替你装。复制一段提示词给 agent 即可 |

## 快速开始

```bash
# 预览，不写任何文件
python3 install.py --root /path/to/paymenter

# 确认后执行
mkdir -p /root/idchomes-backups && chmod 700 /root/idchomes-backups
python3 install.py --root /path/to/paymenter --apply --backup /root/idchomes-backups
```

装完必须做的三件事（漏了主题不生效）：

```bash
chown -R 1000:1000 themes public/idchomes lang storage bootstrap/cache config/app.php
php artisan config:clear && php artisan view:clear && php artisan cache:clear && php artisan optimize:clear
# 然后后台 → 设置 → 主题 → 选 IDC.Homes
```

> ⚠️ 只跑 `config:clear` + `view:clear` **不会**切换主题，页面仍引用 `default/assets/...`。必须再跑 `cache:clear` 和 `optimize:clear`。

## 包含内容

- `themes/idchomes/` — 主题源码（40 个 blade 视图、CSS、JS、`theme.php` 设置定义）
- `public/idchomes/` — 编译后的资源 + `manifest.json`
- `public/idchomes-brand/` — Logo、插画、分类图标，可在后台替换
- `lang/` — `en` / `zh` / `zh_TW` / `zh-Jiang` 四套（各 28 个 PHP 文件）+ 3 个 Filament 用 JSON（各 640 条）
- `integration/` — 相对官方 1.5.9 的后台展示层适配（81 个文件）
- `core-baselines.json` — 81 个核心文件官方哈希，用于判断站点是否 pristine
- `install.py` / `restore.py` — 安装与回滚（默认预览，`--apply` 才写盘，自带备份）
- `SHA256SUMS.json` — 281 个文件的哈希，安装前强制校验
- `working-site-adaptation.patch` — 全部差异，供人工审查

## 环境

- Paymenter **v1.5.9**
- PHP **8.3+**
- Python **3.9+**（仅安装/回滚需要，无第三方依赖）

## 这一版修了什么

相对 rc.7 之前的版本，修复了 10 类实际会出问题的地方：

1. 三套中文补 `product.not_available`（货币不匹配时的错误提示原本回退英文）
2. 三套中文 `account.expires` 补回 `:date` 占位符（原本日期不显示）
3. `dashboard.welcome_back` 的 `{name}` 改为 Laravel 认的 `:name`
4. `validation.after_or_equal` / `before_or_equal` 去掉重复的 `:date`
5. 补 `auth.oauth.unverified_google_account`（en 原本也缺，会显示裸键）
6. 主题页脚版权文案改为走翻译（`idchomes.ui_42`），英文模式不再漏中文
7. 主题 logo 的 `aria-label` 改为走翻译（`idchomes.ui_43`）
8. 工单创建页 placeholder 改为走翻译（`ticket.initial_message`）
9. 新增主题版 `locale-switch.blade.php` 覆盖，语言切换器自身的 `Language` / `Select language` 不再硬编码英文
10. 补齐上游本身缺的 6 个键（`amount_placeholder` / `invalid_payment_gateway` / `no_payment_gateways_available` / `select_plan` / `apply_credit_and_continue` / `unverified_google_account`），三套中文 JSON 各补 24 条

实测结果：四种语言（zh / zh_TW / zh-Jiang / en）首页与登录页均 HTTP 200，中文侧 CJK 41 行、英文侧 0 行，全部 0 裸露翻译键。

## 验证

安装器三重校验，装前可自查：

```bash
python3 -c "
import json,hashlib
from pathlib import Path
R=Path('.')
checks=json.loads((R/'SHA256SUMS.json').read_text())
bad=[n for n,d in checks.items() if not (R/n).is_file() or hashlib.sha256((R/n).read_bytes()).hexdigest()!=d]
print('SHA256SUMS', len(checks)-len(bad), '/', len(checks), 'OK' if not bad else bad[:5])
"
```

## 回滚

```bash
python3 restore.py --root /path/to/paymenter --backup /root/idchomes-backups/idchomes-20261128-xxxxx
# 确认后加 --apply
```

## 许可

见 [LICENSE](LICENSE)。
