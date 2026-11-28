# AI 提示词安装教程 · IDC.HOMES 主题包

把下面整段复制给你的 AI 助手（Claude / ChatGPT / Cursor / DSH 等能读文件、能跑命令的 agent），它会自己完成安装。

> 前提：你已经把包上传到服务器并解压，知道解压目录和 Paymenter 站点目录的**绝对路径**。先填好方括号里的内容再发。

---

## 提示词（直接复制）

````text
你是运维助手。请在这台服务器上帮我安装 IDC.HOMES 主题包（适配 Paymenter v1.5.9）。

## 路径信息
- 主题包解压目录：[例如 /root/idchomes-theme]
- Paymenter 站点根目录：[例如 /opt/1panel/www/sites/paymenter/index]
- 备份目录：[例如 /root/idchomes-backups]（必须在站点目录之外）

## 部署形态
[二选一，删掉不适用的那行]
- 容器部署：PHP 容器名 [php83-paymenter]，站点在容器内挂载为 [/www/sites/paymenter/index]
- 裸机部署：直接用宿主 php 命令

## 请按顺序做，每步做完告诉我结果再继续

### 第 1 步：预检（只读，不要改任何文件）
1. 确认 `[站点根目录]/artisan` 存在、`[站点根目录]/themes/default` 存在
2. 确认 `python3 --version` >= 3.9
3. 确认 `[主题包目录]/install.py` 存在

### 第 2 步：预览安装（不写文件）
```bash
cd [主题包解压目录]
python3 install.py --root [站点根目录]
```
把完整输出贴给我。注意检查：
- 是否出现 `Core differs from official v1.5.9` → 若出现，**立刻停下**，不要绕过校验，把文件名告诉我
- 是否出现 `Package integrity failed` → 包不完整，停下
- 正常应输出 `PREVIEW: N files; no database changes; theme remains unchanged`

### 第 3 步：正式安装
等我确认后再执行：
```bash
mkdir -p [备份目录] && chmod 700 [备份目录]
cd [主题包解压目录]
python3 install.py --root [站点根目录] --apply --backup [备份目录]
```
记下输出里的 backup 路径。

### 第 4 步：改属主
容器部署：
```bash
cd [站点根目录]
chown -R 1000:1000 themes public/idchomes lang storage bootstrap/cache config/app.php
```
裸机部署把 1000:1000 换成 PHP 运行用户（通常 www）。
不要 chmod 777。

### 第 5 步：清缓存（四步缺一不可）
容器部署：
```bash
docker exec -w [容器内站点目录] [PHP容器名] php artisan config:clear
docker exec -w [容器内站点目录] [PHP容器名] php artisan view:clear
docker exec -w [容器内站点目录] [PHP容器名] php artisan cache:clear
docker exec -w [容器内站点目录] [PHP容器名] php artisan optimize:clear
```
裸机部署：
```bash
cd [站点根目录]
php artisan config:clear && php artisan view:clear && php artisan cache:clear && php artisan optimize:clear
```
重要：只跑 config:clear + view:clear 主题不会切换，必须四步全跑。

### 第 6 步：启用主题
主题存在数据库 settings 表的 theme 键里，安装器不会自动改。
优先让我在后台点：设置 → 常规设置 → 主题 → 选 IDC.Homes → 保存。
如果我要你用命令行，先问我要 DB 密码，然后用：
```bash
docker exec -i [MySQL容器名] mysql -u[DB用户] -p'[DB密码]' [DB名] \
  -e "update settings set value='idchomes' where \`key\`='theme';"
```
注意反引号必须转义，否则会被 bash 当成命令替换。
然后重新执行第 5 步的清缓存。

### 第 7 步：配置语言
前台语言下拉读的是数据库 settings.allowed_languages，不是 config/app.php。
让我在后台勾选 en / zh / zh_TW / zh-Jiang，或问我要密码后用 SQL 改成：
["en","zh","zh_TW","zh-Jiang"]

### 第 8 步：验证
```bash
curl -sk https://[你的域名]/ | grep -oE 'idchomes/assets/[a-zA-Z0-9_.-]+' | sort -u | head
```
- 出现 idchomes/assets/... → 成功
- 出现 default/assets/... → 回第 5 步清缓存
再 curl 一次首页，确认 <html lang="zh" 且页面有中文。

### 第 9 步：报告
告诉我：
1. 写入文件数
2. 备份路径
3. 首页 HTTP 状态码和引用的主题资源路径
4. 是否有任何裸翻译键（形如 filament-panels::xxx 或 general.xxx）

## 约束
- 不要执行 chmod -R 777
- 不要删除 SHA256SUMS.json 或跳过校验
- 不要改数据库业务表（orders / invoices / users 等）
- 遇到校验失败一律停下问我，不要自作主张绕过
- 每一步做完把命令的完整输出贴出来，不要只贴结论
````

---

## 常见追问

**问：「报 Core differs from official v1.5.9 怎么办？」**

把 AI 给你的文件名贴出来。含义是：你站点上这个文件不是官方 1.5.9 原版（可能装了别的补丁）。选项只有两个——换干净站点，或人工对比 `working-site-adaptation.patch` 后决定。

**问：「主题装了但页面还是旧的？」**

100% 是缓存。让它把第 5 步四步全跑一遍，然后硬刷新浏览器（Ctrl+Shift+R）。

**问：「语言下拉只有中文一项？」**

`settings.allowed_languages` 没配。让 AI 执行第 7 步。

**问：「AI 说 artisan 找不到？」**

容器部署时漏了 `-w` 参数，会报 `Could not open input file: artisan`。必须带 `-w [容器内站点目录]`。
