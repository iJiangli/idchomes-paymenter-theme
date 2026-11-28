<style>
body:has(.idc-auth) { background:linear-gradient(180deg,#105637,#11934e); }
body:has(.idc-auth) :is(.idc-shell-nav,.idc-footer,.idc-footer-bottom) { display:none !important; }
body:has(.idc-auth) main { margin:0 !important; padding:0 !important; }
.idc-auth { color-scheme:light; min-height:100vh; display:flex; flex-direction:column; align-items:center; justify-content:center; padding:48px 16px; color:#18202b; }
.idc-auth--register { justify-content:flex-start; }
.idc-auth-logo { display:block; margin-bottom:56px; }
.idc-auth-logo img { width:190px; height:auto; }
.idc-auth-card { --auth-padding:32px; width:min(100%,380px); padding:32px var(--auth-padding) 0; border-radius:6px; background:#fff; color:#18202b; display:flex; flex-direction:column; gap:14px; overflow:hidden; }
.idc-auth--register .idc-auth-card { width:min(100%,768px); }
.idc-auth-card h1 { color:#131923; font-size:36px; font-weight:700; line-height:1.2; margin:4px 0 22px; text-align:center; }
.idc-auth-card label { font-size:14px; color:#465365; }
.idc-auth-card :is(input:not([type=checkbox]):not([type=radio]):not([type=hidden]),select,textarea) { min-height:56px; border:1px solid #d7dce3; border-radius:4px; background:#fff; color:#18202b; padding-inline:16px; }
.idc-auth--register .idc-auth-card :is(input:not([type=checkbox]):not([type=radio]):not([type=hidden]),select) { min-height:44px; }
.idc-auth-card :is(input,select,textarea):focus-visible { outline:2px solid #19864b; outline-offset:-1px; }
.idc-auth-card button[type=submit] { min-height:56px; border:0; border-radius:4px; background:#19864b; color:#fff; font-size:16px; font-weight:700; transition:background-color .16s; }
.idc-auth-card button[type=submit]:hover { background:#116d3b; }
.idc-auth-card a { color:#157944; }
.idc-auth-card a:is(:hover,:focus-visible) { text-decoration:underline; }
.idc-auth-intro { margin:-10px 0 12px; color:#617082; font-size:14px; line-height:1.65; text-align:center; }
.idc-auth-card-footer { margin:18px calc(-1 * var(--auth-padding)) 0; padding:24px 16px; border-top:1px solid #eaedf0; color:#465365; text-align:center; font-size:14px; }
.idc-auth-card-footer a { margin-inline-start:6px; }
.idc-auth-card:not(:has(.idc-auth-card-footer)) { padding-bottom:32px; }
.idc-auth-locale { margin-top:20px; color:white; }
.idc-auth-locale > div > button { color:white; }
.idc-auth-locale [x-ref="dropdown"] { background:#202e28 !important; border-color:#3b5147 !important; color:#e6f1eb !important; }
.idc-auth-locale [x-ref="dropdown"] strong { color:#baccc2 !important; }
.idc-auth-locale [x-ref="dropdown"] .relative.w-full button,
.idc-auth-locale [x-ref="dropdown"] .relative.w-full ul { background:#202e28 !important; border-color:#3b5147 !important; color:#e6f1eb !important; }
.idc-auth-locale [x-ref="dropdown"] .relative.w-full ul li:hover,
.idc-auth-locale [x-ref="dropdown"] .relative.w-full ul li.bg-neutral-700 { background:#2a3c34 !important; }
.idc-auth-locale [x-ref="dropdown"] svg { color:#e6f1eb !important; }
@media(max-width:600px) {
    .idc-auth { padding-block:32px; }
    .idc-auth-logo { margin-bottom:32px; }
    .idc-auth-card { --auth-padding:22px; }
    .idc-auth-card h1 { font-size:30px; }
}
</style>

@include('brand.styles')
