# IDC.HOMES 主题包 · Paymenter 1.5.9

一套完整的 Paymenter 前台主题：品牌化配色、首页模块、产品目录、购物车、客户中心、工单页，外加配套的中英简繁语言文件。

**只适配 Paymenter v1.5.9 官方基线。** 安装器会逐文件比对 81 个核心文件的官方哈希，站点核心被改过就拒绝覆盖——这是保护，不是 bug。

---

## 一、这个包里有什么

| 目录 / 文件 | 作用 |
|---|---|
| `themes/idchomes/` | 主题源码：视图（41 个 blade）、CSS、JS、`theme.php` 设置定义 |
| `public/idchomes/` | 主题编译后的 CSS/JS 资源 + `manifest.json` |
| `public/idchomes-brand/` | Logo、插画、分类图标（可在后台换成自己的品牌） |
| `lang/` | 4 套语言：`en`、`zh`（简体）、`zh_TW`（繁体）、`zh-Jiang`（简体兼容版）+ 3 个 Filament 用 JSON |
| `integration/` | 原站相对官方 1.5.9 的后台展示层适配（81 个文件） |
| `core-baselines.json` | 81 个核心文件的官方哈希，安装前用来判断站点是否 pristine |
| `install.py` | 安装器（默认预览，`--apply` 才写盘，自带备份与回滚） |
| `restore.py` | 回滚器 |
| `SHA256SUMS.json` | 包内 281 个文件的哈希，安装前强制校验 |
| `working-site-adaptation.patch` | 全部差异，供人工审查 |

---

## 二、环境要求

- Paymenter **v1.5.9**（其他版本会因核心哈希不符被拒绝）
- PHP **8.3+**
- Python **3.9+**（只在安装/回滚时需要，无第三方依赖）
- 站点能正常访问，数据库可写
- 建议先在**测试站**跑一遍

---

## 三、安装（3 步）

### 1. 上传并解压

把包上传到服务器任意目录（不要放进站点目录），解压：

```bash
cd /root
mkdir -p idchomes-theme && cd idchomes-theme
python3 -m zipfile -e ../IDCHOMES-theme-v0.1.0.zip .
# 或 unzip ../IDCHOMES-theme-v0.1.0.zip -d .
ls    # 应该能看到 install.py
```

> 优先用 `python3 -m zipfile -e`。老版本 `unzip`（Debian 的 Info-ZIP 6.00）不支持 `-O` 参数，遇到非 ASCII 文件名会解成乱码；本包文件名已全部是 ASCII，但用 python 解压最稳。

### 2. 预览（不写任何文件）

```bash
python3 install.py --root /opt/1panel/www/sites/paymenter/index
```

输出形如：

```
PREVIEW: 193 files; no database changes; theme remains unchanged
themes/idchomes/theme.php
...
```

（具体文件数取决于你的站点已有多少同内容文件；内容完全一致的文件不重复写。已经装过本包的站点再预览会显示 `PREVIEW: 0 files`。）

- 看到 **`Core differs from official v1.5.9; refusing overwrite: <文件名>`** → 你的站点核心被改过，**停下**，别强删校验。要么换干净的 1.5.9，要么人工审查 `working-site-adaptation.patch`。
- 看到 **`Package integrity failed: <文件名>`** → 包下载不完整，重新下载。

### 3. 执行安装

```bash
mkdir -p /root/idchomes-backups && chmod 700 /root/idchomes-backups
python3 install.py --root /opt/1panel/www/sites/paymenter/index \
  --apply --backup /root/idchomes-backups
```

输出 `FILES_INSTALLED; backup: /root/idchomes-backups/idchomes-20261128-...`

> `--backup` 必须在**站点目录之外**，否则安装器会拒绝执行（防止备份被当成站点文件）。

---

## 四、安装后必做（否则主题不生效）

### 1. 改文件属主

把新写入的目录交给 PHP 运行用户。1Panel / 宝塔通常是 `www` 或 `1000:1000`：

```bash
cd /opt/1panel/www/sites/paymenter/index
chown -R 1000:1000 themes public/idchomes lang storage bootstrap/cache config/app.php
```

> 容器部署时用容器内的 UID。**不要 `chmod -R 777`。**

### 2. 清缓存（关键）

```bash
# 容器部署（1Panel）
docker exec -w /www/sites/paymenter/index php83-paymenter php artisan config:clear
docker exec -w /www/sites/paymenter/index php83-paymenter php artisan view:clear
docker exec -w /www/sites/paymenter/index php83-paymenter php artisan cache:clear
docker exec -w /www/sites/paymenter/index php83-paymenter php artisan optimize:clear

# 裸机部署
php artisan config:clear && php artisan view:clear && php artisan cache:clear && php artisan optimize:clear
```

> ⚠️ **只跑 `config:clear` + `view:clear` 主题不会切换**——页面仍引用 `default/assets/...`。必须再跑 `cache:clear` 和 `optimize:clear`。这是实测踩过的坑。

### 3. 启用主题

主题由数据库 `settings` 表决定，安装器**不会**替你改。两个办法，任选：

**A. 后台点（推荐）**

`后台 → 设置 → 常规设置 → 主题` → 选 `IDC.Homes` → 保存 → 再清一次缓存。

**B. 命令行**

```bash
docker exec -i 1Panel-mysql-UiKM mysql -upaymenter -p'你的DB密码' paymenter \
  -e "update settings set value='idchomes' where \`key\`='theme';"
docker exec -w /www/sites/paymenter/index php83-paymenter php artisan cache:clear
docker exec -w /www/sites/paymenter/index php83-paymenter php artisan optimize:clear
```

DB 密码在站点 `.env` 的 `DB_PASSWORD=`。

### 4. 启用语言

`后台 → 设置 → 允许的语言`：勾上 `en`、`zh`、`zh_TW`、`zh-Jiang`，默认语言选简体或繁体。

> 前台语言下拉读的是数据库 `settings.allowed_languages`，不是 `config/app.php`。**如果下拉里只有「中文」一项而看不到「繁體中文」，就是这一项没配**——在后台勾上即可，或：
>
> ```bash
> docker exec -i 1Panel-mysql-UiKM mysql -upaymenter -p'密码' paymenter \
>   -e "update settings set value='[\"en\",\"zh\",\"zh_TW\",\"zh-Jiang\"]' where \`key\`='allowed_languages';"
> ```

---

## 五、验证装对了

```bash
curl -sk https://你的域名/ | grep -oE 'idchomes/assets/[a-zA-Z0-9_.-]+' | sort -u | head
```

看到 `idchomes/assets/app-xxxx.css` → 主题已生效。
看到 `default/assets/...` → 缓存没清干净，回到第四节第 2 步。

再打开首页：应是品牌配色、中文界面、页脚有 `© 2026 IDC.HOMES`。

---

## 六、回滚

```bash
# 先预览
python3 restore.py --root /opt/1panel/www/sites/paymenter/index \
  --backup /root/idchomes-backups/idchomes-20261128-xxxxx

# 确认后执行
python3 restore.py --root /opt/1panel/www/sites/paymenter/index \
  --backup /root/idchomes-backups/idchomes-20261128-xxxxx --apply
```

回滚只恢复**安装时被覆盖的文件**。安装后你又手工改过的同名文件会被覆盖，先另行备份。数据库里的 `theme` 设置要自己改回去。

---

## 七、换成自己的品牌

`后台 → 主题设置` 里可以改 Logo、配色、文案、联系方式、页脚、社交链接。

- 默认静态图在 `public/idchomes-brand/`
- 后台可上传替换，不用改代码
- 商品名、公告、首页文案**不会被自动翻译**，要自己填多语言版本

---

## 八、已知限制

- 只适配 Paymenter **1.5.9**。升级 Paymenter 后需要重新核对 `core-baselines.json`，否则安装器会拒绝覆盖。
- `zh`（简体）是从官方繁体经 OpenCC 转换 + 人工润色，不是原生简体；个别业务术语建议按自己行业再校一遍。
- 主题里 `home.blade.php` 有分类名到图标的映射表，同时写了简繁两种写法（`'特别活动', '特別活動'`），这是设计，不是 bug。
- 安装器不启用主题、不碰数据库、不下单、不付款。

---

## 九、许可

见 `LICENSE`。
