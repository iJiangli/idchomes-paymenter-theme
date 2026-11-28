<style>
body:has(.idc-dashboard-v2) .idc-shell-nav .idc-container { width:100%;max-width:1440px;padding-inline:40px; }
.idc-client-layout:has(.idc-dashboard-v2) #main-aside { display:none!important; }
.idc-client-layout:has(.idc-dashboard-v2)>div { margin-inline:0!important;width:100%; }
.idc-client-layout:has(.idc-dashboard-v2) main { padding:0!important;margin:0!important; }
.idc-dashboard-v2 { background:#f5f5f7;color:var(--idc-brand-text);min-height:calc(100vh - 106px);padding-bottom:44px; }
.dark .idc-dashboard-v2 { background:color-mix(in srgb,var(--idc-brand-bg) 92%,#000); }
.idc-v2-container { max-width:1440px;padding-inline:40px;margin-inline:auto;width:100%; }
.idc-v2-hero { background:linear-gradient(105deg,var(--idc-green),color-mix(in srgb,var(--idc-green) 77%,#b5f5c3));color:white;padding-block:40px; }
.idc-v2-hero h1 { font-size:42px;font-weight:300;line-height:1.25;margin:0 0 12px;letter-spacing:.01em; }
.idc-v2-hero p { font-size:13px;margin:0;opacity:.95; }
.idc-v2-body { display:grid;grid-template-columns:245px minmax(0,1fr);gap:26px;padding-top:32px;align-items:start; }
.idc-v2-account,.idc-v2-workspace { min-width:0; }.idc-v2-workspace { display:grid;gap:22px; }
.idc-v2-card { background:var(--idc-brand-bg);border:1px solid color-mix(in srgb,var(--idc-border) 65%,transparent);border-radius:var(--idc-radius,6px);box-shadow:0 4px 16px #172c2008;overflow:hidden; }
.idc-v2-side-heading { margin:0 0 14px;font-size:17px;font-weight:500; }.idc-v2-balance { padding:20px;margin-bottom:24px; }.idc-v2-balance small { display:block;opacity:.65;font-size:12px; }.idc-v2-balance strong { display:block;font-size:25px;font-weight:700;margin:6px 0 12px;overflow-wrap:anywhere; }
.idc-dashboard-v2 a:not(.idc-v2-button):not(.idc-v2-stat):not(.idc-v2-news-row) { color:var(--idc-green); }.idc-dashboard-v2 a { text-decoration:none; }
.idc-v2-profile { padding:20px;margin-bottom:20px; }.idc-v2-profile-heading { display:flex;gap:14px;align-items:center;margin-bottom:22px; }.idc-v2-profile-heading strong { font-size:16px;overflow-wrap:anywhere; }.idc-v2-profile-heading small { display:block;opacity:.65;font-size:12px;margin-top:5px; }
.idc-v2-avatar { display:grid;place-items:center;width:56px;height:56px;flex:0 0 56px;border-radius:50%;background:color-mix(in srgb,var(--idc-green) 13%,transparent);color:var(--idc-green);font-size:21px;font-weight:600; }
.idc-v2-button { display:inline-flex;align-items:center;justify-content:center;min-height:36px;padding:7px 17px;border:1px solid var(--idc-border);border-radius:4px;font-size:13px;white-space:nowrap;color:var(--idc-green);transition:border-color .15s,background .15s; }.idc-v2-button:hover { border-color:var(--idc-green);background:color-mix(in srgb,var(--idc-green) 5%,transparent); }
.idc-v2-soft { background:color-mix(in srgb,var(--idc-green) 12%,transparent);border-color:transparent;width:100%; }.idc-v2-primary { background:var(--idc-green);color:white;border-color:transparent; }.idc-v2-logout button { width:100%;justify-content:center;margin-top:10px;border-radius:4px;color:var(--idc-brand-text); }
.idc-v2-menu { padding:10px; }.idc-v2-menu>div { padding:0; }.idc-v2-menu a,.idc-v2-menu button { min-height:42px; }.idc-v2-menu [class~="bg-primary/5"] { background:color-mix(in srgb,var(--idc-green) 10%,transparent);border-radius:5px; }
.idc-v2-alert { display:flex;align-items:center;gap:12px;background:#fff4e4;border:1px solid #f5d49b;border-radius:5px;color:#945300;padding:14px 18px;font-size:13px; }.idc-v2-alert p { flex:1;margin:0; }.idc-v2-alert a { white-space:nowrap; }.dark .idc-v2-alert { background:#342719;color:#ffd08b;border-color:#6b4d23; }
.idc-v2-stats { display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:18px; }.idc-v2-stat { display:flex;flex-direction:column;align-items:center;justify-content:center;position:relative;padding:24px 12px;min-height:145px;color:var(--idc-brand-text); }.idc-v2-stat>svg { position:absolute;right:16px;top:16px;color:#a8afb7; }.idc-v2-stat strong { font-size:47px;font-weight:300;color:var(--idc-green);line-height:1.15;margin-bottom:9px; }.idc-v2-stat span { font-size:14px; }.idc-v2-stat:hover { border-color:var(--idc-green); }
.idc-v2-card-heading { display:flex;align-items:center;justify-content:space-between;gap:16px;min-height:58px;padding:16px 21px;border-bottom:1px solid var(--idc-border); }.idc-v2-card-heading h2 { margin:0;font-size:16px;font-weight:600; }.idc-v2-card-heading a { font-size:12px;white-space:nowrap; }
.idc-v2-row { display:flex;align-items:center;gap:15px;padding:18px 21px;border-bottom:1px solid var(--idc-border);font-size:13px; }.idc-v2-row:last-child { border-bottom:0; }.idc-v2-row>svg { flex-shrink:0;color:var(--idc-green); }.idc-v2-row-content { min-width:0;flex:1; }.idc-v2-row-content strong { display:block;font-size:13px;font-weight:600;overflow-wrap:anywhere; }.idc-v2-row-content small { display:block;opacity:.63;font-size:12px;margin-top:5px;overflow-wrap:anywhere; }.idc-v2-row>a { white-space:nowrap; }
.idc-v2-status { display:inline-flex;align-items:center;padding:3px 7px;border-radius:4px;font-size:11px;white-space:nowrap; }.idc-v2-status-active { color:#16813b;background:#e0f5e6; }.idc-v2-status-pending { color:#a45f00;background:#fff0d9; }.dark .idc-v2-status-active { background:#163a26;color:#9ee2b0; }.dark .idc-v2-status-pending { background:#3e2d16;color:#f4cb91; }
.idc-v2-bottom { display:grid;grid-template-columns:1fr 1fr;gap:22px;align-items:start; }.idc-v2-news-row { color:var(--idc-brand-text); }.idc-v2-news-row:hover { background:color-mix(in srgb,var(--idc-green) 3%,transparent); }.idc-v2-empty { display:flex;align-items:center;justify-content:center;flex-direction:column;gap:13px;padding:28px 20px;text-align:center;min-height:126px;font-size:13px; }.idc-v2-empty svg { color:var(--idc-green); }.idc-v2-empty p { margin:0;opacity:.75; }
@media(max-width:1100px) { .idc-v2-container { padding-inline:24px; }.idc-v2-body { grid-template-columns:210px minmax(0,1fr);gap:20px; }.idc-v2-stats { grid-template-columns:repeat(2,minmax(0,1fr)); }.idc-v2-bottom { grid-template-columns:1fr; } }
@media(max-width:767px) { body:has(.idc-dashboard-v2) .idc-shell-nav .idc-container { padding-inline:16px; }.idc-v2-container { padding-inline:16px; }.idc-v2-hero { padding-block:28px; }.idc-v2-hero h1 { font-size:32px; }.idc-v2-body { grid-template-columns:1fr;padding-top:20px; }.idc-v2-account { display:grid;grid-template-columns:1fr 1fr;gap:14px; }.idc-v2-account>h2 { grid-column:1/-1;margin:0; }.idc-v2-balance,.idc-v2-profile { margin:0; }.idc-v2-menu { grid-column:1/-1; }.idc-v2-alert { flex-wrap:wrap; }.idc-v2-stats { gap:12px; }.idc-v2-stat { min-height:126px; }.idc-v2-row { padding:15px;gap:10px; }.idc-v2-services .idc-v2-row { flex-wrap:wrap; }.idc-v2-services .idc-v2-row-content { flex-basis:100%; }.idc-v2-services .idc-v2-button { margin-inline-start:auto; } }
@media(max-width:420px) { .idc-v2-account { grid-template-columns:1fr; } }
@media(prefers-reduced-motion:reduce) { .idc-v2-button { transition:none; } }
</style>

<style>
/* Dashboard interaction details, isolated to this theme. */
.idc-v2-stat { transition:transform .22s ease,box-shadow .22s ease,border-color .22s ease;will-change:auto; }
.idc-v2-stat>svg { transition:color .2s ease; }
.idc-v2-services .idc-v2-row,.idc-v2-news-row { transition:background-color .18s ease; }
@media(hover:hover) and (pointer:fine) {
 .idc-v2-stat:hover { transform:translateY(-6px);box-shadow:0 12px 28px #173b2514;border-color:color-mix(in srgb,var(--idc-border) 65%,transparent); }
 .idc-v2-stat:hover>svg { color:var(--idc-green); }
 .idc-v2-services .idc-v2-row:hover { background:color-mix(in srgb,var(--idc-green) 9%,var(--idc-brand-bg)); }
}
.idc-v2-stat:focus-visible { outline:2px solid var(--idc-green);outline-offset:3px;box-shadow:0 8px 24px #173b2512; }
.idc-v2-stat:focus-visible>svg { color:var(--idc-green); }
.idc-v2-services .idc-v2-row:focus-within { background:color-mix(in srgb,var(--idc-green) 9%,var(--idc-brand-bg)); }
.idc-v2-services .idc-v2-row a:focus-visible { outline:2px solid var(--idc-green);outline-offset:3px; }
@media(prefers-reduced-motion:reduce) { .idc-v2-stat,.idc-v2-stat>svg,.idc-v2-services .idc-v2-row,.idc-v2-news-row { transition:none!important; }.idc-v2-stat:hover { transform:none!important; } }
</style>

<style>
/* Client navigation and button interaction details. */
.idc-v2-hero .idc-v2-breadcrumb { display:flex;gap:8px;align-items:center;font-size:13px; }
.idc-dashboard-v2 .idc-v2-breadcrumb a { color:#fff!important;opacity:.9;text-underline-offset:4px;transition:opacity .15s; }
.idc-v2-breadcrumb a:hover { opacity:1;text-decoration:underline; }.idc-v2-breadcrumb a:focus-visible { outline:2px solid #fff;outline-offset:4px;border-radius:2px; }
.idc-v2-profile .idc-v2-soft { border:1px solid color-mix(in srgb,var(--idc-green) 24%,transparent); }
.idc-v2-logout button { border:1px solid var(--idc-border);min-height:36px;background:transparent;padding:7px 16px;transition:background-color .18s,border-color .18s,color .18s,box-shadow .18s; }
.idc-v2-logout button:hover { background:color-mix(in srgb,var(--idc-green) 7%,var(--idc-brand-bg));border-color:var(--idc-green);color:var(--idc-green); }
.idc-v2-profile .idc-v2-soft:hover { background:color-mix(in srgb,var(--idc-green) 20%,var(--idc-brand-bg));border-color:var(--idc-green);box-shadow:0 2px 6px #1639210a; }
.idc-v2-profile :is(a,button):focus-visible { outline:2px solid var(--idc-green);outline-offset:3px; }
.idc-v2-alert-actions { display:flex;align-items:center;gap:8px;margin-inline-start:auto; }
.idc-dashboard-v2 .idc-v2-alert-link { display:inline-flex;align-items:center;justify-content:center;gap:7px;color:inherit!important;min-height:32px;padding:5px 9px;border:1px solid transparent;border-radius:4px;transition:background-color .18s,border-color .18s; }
.idc-v2-alert-close { display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;color:inherit;border:1px solid transparent;border-radius:4px;transition:background-color .18s,border-color .18s; }
.idc-v2-alert-link:hover,.idc-v2-alert-close:hover { background:#d58d1620;border-color:#d58d1640; }
.idc-v2-alert-actions :is(a,button):focus-visible { outline:2px solid currentColor;outline-offset:2px; }
@media(max-width:767px) { .idc-v2-alert-link span { display:none; }.idc-v2-alert-actions { margin-inline-start:0; } }
@media(prefers-reduced-motion:reduce) { .idc-v2-logout button,.idc-v2-alert-link,.idc-v2-alert-close,.idc-v2-breadcrumb a { transition:none!important; } }
</style>

<style>
.idc-v2-subpage .idc-v2-page-content { display:block;min-width:0; }
.idc-v2-page-content>.container,.idc-v2-page-content>div { margin-top:0!important;max-width:none; }
.idc-v2-page-content>.container { padding:24px;background:var(--idc-brand-bg);border:1px solid var(--idc-border);border-radius:var(--idc-radius);box-shadow:0 4px 16px #172c2008; }
.idc-v2-page-content :is(input:not([type=checkbox]):not([type=radio]):not([type=hidden]),select,textarea) { border-color:var(--idc-border);background:var(--idc-brand-bg);color:var(--idc-brand-text);border-radius:5px; }
.idc-v2-page-content :is(input,select,textarea):focus-visible { outline:2px solid var(--idc-green);outline-offset:1px; }
.idc-v2-page-content button[type=submit] { background:var(--idc-green);color:white;border:1px solid var(--idc-green);border-radius:5px;min-height:38px;padding:8px 20px; }
.idc-v2-page-content button[type=submit]:hover { background:var(--idc-deep); }
.idc-v2-page-content [class~="border-neutral"] { border-color:var(--idc-border); }
.idc-dashboard-v2 .idc-v2-menu a,.idc-dashboard-v2 .idc-v2-menu button { color:var(--idc-brand-text); }
.idc-v2-menu [class~="bg-primary/5"] { box-shadow:inset 3px 0 var(--idc-green); }
.idc-v2-menu [class~="bg-primary/5"]>a { color:var(--idc-green)!important; }
.idc-v2-menu [class~="hover:bg-primary/5"]:hover { background:color-mix(in srgb,var(--idc-green) 7%,transparent); }
@media(max-width:767px){.idc-v2-page-content>.container{padding:18px;}}
</style>

<style>
.idc-notification-settings table { border:1px solid var(--idc-border);border-collapse:separate;border-spacing:0;overflow:hidden;background:var(--idc-brand-bg); }
.idc-notification-settings table :is(tr,th,td) { border-color:var(--idc-border)!important; }
.idc-notification-settings th { color:var(--idc-brand-text);background:color-mix(in srgb,var(--idc-green) 4%,var(--idc-brand-bg)); }
.idc-notification-settings tbody tr:hover { background:color-mix(in srgb,var(--idc-green) 5%,var(--idc-brand-bg)); }
.idc-notification-settings button { display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:38px;padding:8px 18px;background:var(--idc-green);color:#fff;border:1px solid var(--idc-green);border-radius:5px; }
.idc-notification-settings button:hover:not(:disabled){background:var(--idc-deep);border-color:var(--idc-deep)}
.idc-notification-settings button:disabled{opacity:.5;cursor:not-allowed}.idc-notification-settings button:focus-visible{outline:2px solid var(--idc-green);outline-offset:3px}
.idc-v2-menu svg{color:currentColor!important;fill:currentColor}.dark .idc-v2-menu :is(a,button){color:var(--idc-brand-text)!important}.dark .idc-v2-menu [class~="bg-primary/5"]>a{color:var(--idc-green)!important}
</style>

<style>
.idc-toast { z-index:1000!important;max-width:min(560px,calc(100vw - 32px));white-space:normal;overflow-wrap:anywhere;padding:14px 20px!important;border-radius:7px;box-shadow:0 8px 28px #0003;line-height:1.6; }
.idc-ticket-detail>div { padding:0!important; }.idc-ticket-detail h1 { font-size:22px;line-height:1.6;margin-bottom:22px; }
.idc-ticket-layout { display:flex;flex-direction:column;gap:22px; }.idc-ticket-conversation { min-width:0;order:2; }.idc-ticket-metadata { order:1;border:1px solid var(--idc-border);border-radius:6px;background:color-mix(in srgb,var(--idc-green) 3%,var(--idc-brand-bg));padding:16px; }
.idc-ticket-metadata>div { display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:12px; }.idc-ticket-metadata h2 { grid-column:1/-1;font-size:16px;margin:0;padding:0; }.idc-ticket-metadata h4 { font-size:12px;opacity:.7;margin-bottom:4px; }.idc-ticket-metadata .font-semibold { display:block;padding:0;font-size:13px;font-weight:400;overflow-wrap:anywhere; }
.idc-ticket-conversation [wire\:poll\.10s] { max-height:50vh;padding:0; }.idc-ticket-conversation [class*="max-w-"] { max-width:92%;border-color:var(--idc-border); }
.idc-ticket-detail .editor-toolbar { display:flex;flex-wrap:wrap;gap:3px;opacity:1!important;background:color-mix(in srgb,var(--idc-green) 4%,var(--idc-brand-bg));border:1px solid var(--idc-border);border-radius:5px 5px 0 0;padding:8px; }
.idc-ticket-detail .editor-toolbar button { display:inline-flex;align-items:center;justify-content:center;width:34px;height:32px;min-height:32px;padding:0;background:transparent!important;color:var(--idc-brand-text)!important;border:1px solid transparent;font-family:Arial,sans-serif!important;font-size:16px;font-weight:600; }
.idc-ticket-detail .editor-toolbar button:hover,.idc-ticket-detail .editor-toolbar button.active { background:color-mix(in srgb,var(--idc-green) 12%,transparent)!important;border-color:var(--idc-border);color:var(--idc-green)!important; }.idc-ticket-detail .editor-toolbar button:focus-visible { outline:2px solid var(--idc-green);outline-offset:2px; }
.idc-ticket-detail .CodeMirror { min-height:200px;height:230px;border-color:var(--idc-border);background:var(--idc-brand-bg);color:var(--idc-brand-text); }.idc-ticket-detail .CodeMirror-scroll { min-height:200px; }.idc-ticket-detail .CodeMirror-cursor { border-color:var(--idc-brand-text); }.idc-ticket-detail .editor-preview { background:var(--idc-brand-bg);color:var(--idc-brand-text); }
.idc-ticket-detail form>label { display:block;color:var(--idc-brand-text);margin:12px 0 8px;font-weight:500; }
@media(max-width:767px){.idc-ticket-detail .CodeMirror{height:200px}.idc-ticket-detail h1{font-size:18px}.idc-ticket-conversation [class*="max-w-"]{max-width:100%}}
</style>

<style>
.idc-toast { opacity:1!important;border:1px solid #d5ded8;color:#24352b!important;background:#fff!important;box-shadow:0 10px 32px #10231730!important;border-inline-start:5px solid #238b4a; }
.idc-toast.idc-toast-success { background:#f2fff6!important;border-inline-start-color:#238b4a;color:#174329!important; }.idc-toast.idc-toast-error { background:#fff6f5!important;border-inline-start-color:#c13e3e;color:#7a2323!important; }
.dark .idc-toast { background:#24332b!important;color:#eaf7ee!important;border-color:#476052; }.dark .idc-toast.idc-toast-error { background:#402b2b!important;color:#ffe5e0!important; }
.idc-confirm-overlay { z-index:1100!important;background:rgba(12,24,17,.58)!important;backdrop-filter:blur(2px);padding:20px; }.idc-confirm-dialog { background:#fff!important;color:#24352b!important;border:1px solid #d9e2dc;border-radius:10px!important;box-shadow:0 22px 70px #0004;max-width:540px!important;padding:24px!important; }.dark .idc-confirm-dialog { background:#202f26!important;color:#edf6ef!important;border-color:#435b4b; }
.idc-confirm-dialog h2 { font-size:20px; }.idc-confirm-dialog :is(.idc-confirm-accept,.idc-confirm-cancel) { min-height:40px;padding:9px 22px;border-radius:6px;font-weight:600; }.idc-confirm-dialog .idc-confirm-accept { background:var(--idc-green,#25a75b)!important;color:#fff!important;border:1px solid var(--idc-green,#25a75b); }.idc-confirm-dialog .idc-confirm-cancel { background:transparent!important;color:inherit!important;border:1px solid #bfcfc4; }.idc-confirm-dialog .idc-confirm-cancel:hover { background:#788f7f12!important; }.idc-confirm-dialog .idc-confirm-accept:hover { filter:brightness(.93); }
.idc-ticket-detail { background:var(--idc-brand-bg); }.idc-ticket-metadata { background:color-mix(in srgb,var(--idc-green) 8%,var(--idc-brand-bg));border-color:color-mix(in srgb,var(--idc-green) 22%,var(--idc-border)); }
.idc-ticket-conversation>div[wire\:poll\.10s] { background:color-mix(in srgb,var(--idc-brand-text) 3%,var(--idc-brand-bg));padding:18px!important;border-radius:8px; }
.idc-ticket-conversation [class~="ml-auto"] { background:color-mix(in srgb,var(--idc-green) 7%,var(--idc-brand-bg))!important;border-color:color-mix(in srgb,var(--idc-green) 18%,var(--idc-border)); }.idc-ticket-conversation [class~="mr-auto"] { background:var(--idc-brand-bg)!important;box-shadow:0 2px 7px #17382408; }
.idc-ticket-detail .editor-toolbar { background:color-mix(in srgb,var(--idc-brand-text) 6%,var(--idc-brand-bg)); }.idc-ticket-detail .CodeMirror { background:var(--idc-brand-bg)!important;border:1px solid var(--idc-border);border-top:0; }.idc-ticket-detail .CodeMirror-scroll { background:var(--idc-brand-bg); }
.idc-ticket-detail [class~="border-dashed"] { margin-top:6px;border:1px dashed color-mix(in srgb,var(--idc-green) 40%,var(--idc-border));background:color-mix(in srgb,var(--idc-green) 4%,var(--idc-brand-bg));padding:18px; }
.idc-ticket-create form>.idc-ticket-submit { display:inline-flex;min-height:40px;padding:9px 22px;background:var(--idc-green)!important;color:#fff!important;border:1px solid var(--idc-green);border-radius:5px;margin-top:16px; }.idc-ticket-create { padding:24px!important; }.idc-ticket-create form::after { content:'';display:block;clear:both; }
</style>

<style>.idc-ticket-guidance{display:flex;align-items:center;gap:16px;justify-content:space-between;padding:16px;margin:16px 0 24px;background:color-mix(in srgb,var(--idc-green) 6%,var(--idc-brand-bg));border:1px solid var(--idc-border);border-radius:6px}.idc-ticket-guidance p{font-size:13px;line-height:1.7;margin:0;white-space:pre-line}.idc-ticket-guidance button{flex-shrink:0;border:1px solid var(--idc-green);color:var(--idc-green);border-radius:5px;padding:8px 14px;font-size:13px;background:var(--idc-brand-bg)}.idc-ticket-guidance button:disabled{opacity:.45;cursor:not-allowed}@media(max-width:767px){.idc-ticket-guidance{align-items:flex-start;flex-direction:column}}</style>

<style>
.idc-ticket-detail .editor-toolbar button { display:inline-grid!important;place-items:center!important;box-sizing:border-box!important;flex:0 0 34px!important;width:34px!important;height:32px!important;min-width:34px!important;min-height:32px!important;margin:0!important;padding:0!important;text-align:center!important;text-indent:0!important;line-height:1!important;vertical-align:middle!important;letter-spacing:0!important; }
.idc-ticket-detail .editor-toolbar button::before,.idc-ticket-detail .editor-toolbar button::after { content:none!important;display:none!important; }
.idc-ticket-detail .editor-toolbar { align-items:center; }
</style>

<style>
.idc-ticket-detail .idc-ticket-official { background:color-mix(in srgb,var(--idc-green) 7%,var(--idc-brand-bg))!important;border-inline-start:3px solid var(--idc-green)!important;max-width:92%; }
.idc-ticket-detail .idc-ticket-customer { background:var(--idc-brand-bg)!important;border-color:var(--idc-border)!important;max-width:88%; }
.idc-staff-badge { display:inline-flex;align-items:center;align-self:flex-start;font-size:11px;padding:3px 8px;border-radius:4px;background:color-mix(in srgb,var(--idc-brand-text) 7%,transparent);color:var(--idc-brand-text);margin:3px 0; }
.idc-ticket-official .idc-staff-badge { color:var(--idc-green);background:color-mix(in srgb,var(--idc-green) 13%,transparent);font-weight:600; }
.idc-staff-signature { margin-top:14px;padding-top:10px;border-top:1px solid var(--idc-border);font-size:12px;opacity:.7;white-space:pre-wrap;overflow-wrap:anywhere; }
@media(max-width:767px){.idc-ticket-detail .idc-ticket-message{max-width:100%}}
</style>

<style>
.idc-staff-badge { gap:5px;line-height:1.5; }.idc-staff-shield { width:16px;height:16px;flex:0 0 16px;fill:currentColor; }
.idc-ticket-official { transition:transform .2s ease,box-shadow .2s ease,border-color .2s ease,background-color .2s ease; }
.idc-ticket-official .idc-staff-badge { transition:background-color .2s ease,color .2s ease,box-shadow .2s ease; }
@media(hover:hover) and (pointer:fine) {
 .idc-ticket-detail .idc-ticket-official:hover { transform:translateY(-2px);background:color-mix(in srgb,var(--idc-green) 10%,var(--idc-brand-bg))!important;border-color:color-mix(in srgb,var(--idc-green) 45%,var(--idc-border))!important;box-shadow:0 7px 20px #153c2512; }
 .idc-ticket-official:hover .idc-staff-badge { background:var(--idc-green);color:#fff;box-shadow:0 2px 7px #153c2515; }
}
.idc-ticket-official:focus-within .idc-staff-badge { background:var(--idc-green);color:#fff; }
@media(prefers-reduced-motion:reduce) { .idc-ticket-official,.idc-ticket-official .idc-staff-badge { transition:none!important; }.idc-ticket-detail .idc-ticket-official:hover { transform:none!important; } }
</style>

<style>
.idc-ticket-detail .idc-ticket-official { border-inline-start-color:color-mix(in srgb,var(--idc-green) 35%,var(--idc-border))!important; }
@media(hover:hover) and (pointer:fine) {
 .idc-ticket-detail .idc-ticket-official:hover { border-inline-start-color:var(--idc-green)!important; }
}
.idc-ticket-detail .idc-ticket-official:focus-within { border-inline-start-color:var(--idc-green)!important; }
</style>

<style>
.idc-staff-signature { border-top:0!important;padding-top:0;margin-top:14px; }
.idc-ticket-customer { transition:background-color .2s ease,border-color .2s ease,box-shadow .2s ease,transform .2s ease; }
@media(hover:hover) and (pointer:fine) {
 .idc-ticket-detail .idc-ticket-customer:hover { transform:translateY(-2px);border-color:color-mix(in srgb,var(--idc-green) 40%,var(--idc-border))!important;box-shadow:0 6px 18px #153c2510;background:color-mix(in srgb,var(--idc-green) 3%,var(--idc-brand-bg))!important; }
}
.idc-ticket-message:focus-visible { outline:2px solid var(--idc-green);outline-offset:3px; }
@media(hover:none), (pointer:coarse) {
 .idc-ticket-detail .idc-ticket-message:active,.idc-ticket-detail .idc-ticket-message:focus { border-color:var(--idc-green)!important;box-shadow:0 3px 12px #153c251c;background:color-mix(in srgb,var(--idc-green) 9%,var(--idc-brand-bg))!important; }
 .idc-ticket-official .idc-staff-badge { background:color-mix(in srgb,var(--idc-green) 20%,transparent);font-weight:600; }
 .idc-ticket-official:active .idc-staff-badge,.idc-ticket-official:focus .idc-staff-badge { background:var(--idc-green);color:#fff; }
 .idc-ticket-detail .idc-ticket-official { border-inline-start-color:var(--idc-green)!important; }
}
@media(prefers-reduced-motion:reduce) { .idc-ticket-customer { transition:none!important; }.idc-ticket-detail .idc-ticket-customer:hover { transform:none!important; } }
</style>

<style>
@media(hover:none),(pointer:coarse) {
 .idc-ticket-detail .idc-ticket-message,.idc-ticket-detail .idc-ticket-message:is(:hover,:active,:focus,:focus-within) { transform:none!important;box-shadow:none!important;transition:none!important; }
 .idc-ticket-detail .idc-ticket-customer,.idc-ticket-detail .idc-ticket-customer:is(:hover,:active,:focus,:focus-within) { background:var(--idc-brand-bg)!important;border-color:var(--idc-border)!important; }
 .idc-ticket-detail .idc-ticket-official,.idc-ticket-detail .idc-ticket-official:is(:hover,:active,:focus,:focus-within) { background:color-mix(in srgb,var(--idc-green) 7%,var(--idc-brand-bg))!important;border-color:var(--idc-border)!important;border-inline-start-color:var(--idc-green)!important; }
 .idc-ticket-detail .idc-ticket-official .idc-staff-badge,.idc-ticket-detail .idc-ticket-official:is(:hover,:active,:focus,:focus-within) .idc-staff-badge { background:color-mix(in srgb,var(--idc-green) 13%,transparent)!important;color:var(--idc-green)!important;box-shadow:none!important;transition:none!important; }
 .idc-ticket-message:focus:not(:focus-visible) { outline:none; }
}
</style>

<style>
.idc-mobile-backdrop{display:none}
@media(max-width:767px){
 .idc-utility{display:none!important}.idc-main-nav{height:64px!important}.idc-main-nav-inner{gap:12px}.idc-shell-nav{height:64px}.idc-menu-button,.idc-mobile-cart{display:flex!important;align-items:center;justify-content:center;min-width:40px;min-height:40px}.idc-brand{margin-inline-end:auto}
 .idc-mobile-backdrop{display:block;position:fixed;inset:64px 0 0;background:#10201680;z-index:79;backdrop-filter:blur(2px)}
 .idc-mobile-drawer{position:fixed!important;top:64px!important;bottom:0;inset-inline-start:0;width:min(320px,88vw);max-height:calc(100dvh - 64px);z-index:80;overflow-y:auto;padding:0!important;background:var(--idc-brand-bg,#fff)!important;color:var(--idc-brand-text,#27332d)!important;box-shadow:8px 0 30px #0002}
 .idc-drawer-heading{display:flex;align-items:center;justify-content:space-between;padding:16px 18px;border-bottom:1px solid var(--idc-border)}.idc-drawer-heading button{display:grid;place-items:center;width:36px;height:36px;border-radius:5px}
 .idc-drawer-content{padding:12px 14px 24px}.idc-drawer-content>div{padding:0!important}.idc-drawer-content a,.idc-drawer-content summary{min-height:44px;display:flex;align-items:center;padding:10px;border-radius:5px}.idc-drawer-content details>a{padding-inline-start:24px}.idc-drawer-content .idc-mode{width:auto!important;display:inline-flex}.idc-drawer-logout{padding-top:16px!important;margin-top:16px;border-top:1px solid var(--idc-border)}.idc-drawer-logout button{width:100%;justify-content:center}
 .idc-client-layout{padding-top:64px!important}body:has(.idc-cart-page) main{padding-top:64px!important}.idc-dashboard-v2{min-height:calc(100vh - 64px)}
 .idc-v2-body{padding-top:16px;gap:16px}.idc-v2-hero{padding-block:22px}.idc-v2-hero h1{font-size:28px}.idc-v2-account{display:flex;flex-direction:column;gap:12px}.idc-v2-account>.idc-v2-side-heading,.idc-v2-account>.idc-v2-menu{display:none!important}
 .idc-v2-balance{padding:14px 16px;margin:0;display:grid;grid-template-columns:1fr auto;align-items:center;column-gap:12px}.idc-v2-balance>small{grid-column:1}.idc-v2-balance>strong{font-size:23px;margin:4px 0 0;grid-column:1}.idc-v2-balance>a{grid-column:2;grid-row:1/3;font-size:12px}
 .idc-v2-profile{display:flex;align-items:center;gap:12px;padding:12px 14px;margin:0}.idc-v2-profile-heading{margin:0;min-width:0;flex:1}.idc-v2-profile-heading strong{font-size:14px}.idc-v2-avatar,.idc-v2-avatar>img{width:40px!important;height:40px!important;flex-basis:40px}.idc-v2-profile-heading small{font-size:11px}.idc-v2-profile>.idc-v2-soft{width:auto;min-height:34px;font-size:12px;padding:6px 10px}.idc-v2-profile>.idc-v2-logout{display:none}
 .idc-v2-stats{gap:10px}.idc-v2-stat{min-height:104px;padding:14px 10px}.idc-v2-stat strong{font-size:35px;margin-bottom:5px}.idc-v2-stat span{font-size:12px}.idc-v2-stat>svg{width:18px;height:18px;top:12px;right:12px}.idc-v2-workspace{gap:16px}
 .idc-v2-bottom>section>.idc-v2-row:nth-of-type(n+4){display:none}.idc-footer p{font-size:12px;line-height:1.8;max-width:34em}
}
@media(min-width:768px){.idc-mobile-drawer,.idc-mobile-backdrop{display:none!important}}
</style>

<style>
@media(max-width:767px){.idc-v2-subpage .idc-v2-navigation-only{display:none!important}.idc-v2-subpage .idc-v2-body{display:block}.idc-v2-subpage .idc-v2-page-content{margin-top:0}.idc-v2-page-content>.container{padding-top:20px}}
</style>

<style>
.idc-drawer-group-label{display:none}
@media(max-width:767px){
 .idc-mobile-drawer{display:flex;flex-direction:column}.idc-drawer-heading{padding:14px 16px;min-height:62px}.idc-drawer-heading strong{font-size:16px}.idc-drawer-content{padding:12px 14px 18px;flex:1}.idc-drawer-content>div{gap:4px}
 .idc-mobile-drawer .idc-drawer-group-label{display:block;margin:12px 10px 6px;font-size:11px;font-weight:500;letter-spacing:.05em;color:var(--idc-brand-text);opacity:.55}
 .idc-mobile-drawer [class~="h-px"]{display:none!important}.idc-mobile-drawer .idc-drawer-client-links{margin-top:10px;padding-top:8px;border-top:1px solid var(--idc-border)}
 .idc-mobile-drawer a,.idc-mobile-drawer .idc-drawer-content button{min-height:44px;font-size:14px;line-height:1.4}.idc-mobile-drawer a{gap:12px}.idc-mobile-drawer a>svg{width:19px;height:19px;flex-shrink:0}.idc-mobile-drawer [class~="divide-y"]{border:0}.idc-mobile-drawer [class~="divide-y"]>*{border:0!important}
 .idc-mobile-drawer [class~="bg-primary/5"]{background:color-mix(in srgb,var(--idc-green) 9%,var(--idc-brand-bg));border-radius:7px}.idc-mobile-drawer [class~="hover:bg-primary/5"]{background:transparent}
 .idc-mobile-drawer .idc-drawer-settings{border-top:1px solid var(--idc-border);margin-top:14px;padding-top:8px}.idc-drawer-setting-row{display:flex;align-items:center;justify-content:space-between;gap:12px;min-height:44px;padding:0 10px;font-size:13px}.idc-drawer-setting-row>span{opacity:.7}.idc-drawer-setting-row button{padding:0 6px!important;width:auto;min-width:36px}
 .idc-mobile-drawer .idc-drawer-logout{margin-top:12px;padding-top:12px!important;border-top:1px solid var(--idc-border)}.idc-mobile-drawer .idc-drawer-logout button{background:transparent!important;border:0!important;color:#bd4a4a!important;min-height:40px;justify-content:flex-start;padding:8px 12px;border-radius:6px;font-size:13px}.idc-mobile-drawer .idc-drawer-logout button:hover{background:#bd4a4a0c!important}
}
</style>
