<style>
.idc-invoice-detail .idc-invoice-pay,.idc-product-summary button { display:flex;align-items:center;justify-content:center;gap:8px;width:100%;min-height:44px;padding:10px 20px;background:var(--idc-green);border:1px solid var(--idc-green);border-radius:5px;color:#fff;font-weight:600; }
.idc-invoice-detail .idc-invoice-pay:hover,.idc-product-summary button:hover { background:var(--idc-deep);border-color:var(--idc-deep); }
.idc-invoice-detail :is(.text-yellow-500,.text-yellow-600) { display:inline-flex;align-items:center;gap:6px;color:#935600;background:#fff0d8;border-radius:5px;padding:6px 10px;font-size:14px; }
.dark .idc-invoice-detail :is(.text-yellow-500,.text-yellow-600) { color:#ffd18a;background:#493418; }
.idc-invoice-detail [class~="border-neutral"],.idc-invoice-detail td { border-color:var(--idc-border); }
.idc-product-checkout { display:grid;grid-template-columns:minmax(0,1fr) 320px;gap:26px;padding-bottom:40px; }
.idc-product-config { display:flex;flex-direction:column;gap:22px;min-width:0; }.idc-product-config>h1 { font-size:28px; }
.idc-product-config,.idc-product-summary { background:var(--idc-brand-bg);border:1px solid var(--idc-border);border-radius:var(--idc-radius);padding:24px;box-shadow:0 4px 16px #172c2008; }
.idc-product-summary { display:flex;flex-direction:column;gap:18px;align-self:start;position:sticky;top:126px; }.idc-product-summary h2 { font-size:21px;margin:0; }.idc-product-summary .text-lg { padding-block:14px;border-top:1px solid var(--idc-border);font-size:17px;gap:12px; }
.idc-plan-fieldset legend { font-size:17px;font-weight:600;margin-bottom:14px; }.idc-plan-grid { display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:14px; }.idc-plan-option { position:relative;cursor:pointer;min-width:0; }.idc-plan-option input { position:absolute;opacity:0;inset:0;width:100%;height:100%;cursor:pointer; }
.idc-plan-content { display:flex;flex-direction:column;gap:10px;height:100%;padding:20px;border:1px solid var(--idc-border);border-radius:6px;background:var(--idc-brand-bg);transition:background .18s,border-color .18s; }.idc-plan-content strong { font-size:14px;line-height:1.7; }.idc-plan-price { font-size:23px;font-weight:600;color:var(--idc-green); }.idc-plan-content small { font-size:12px;opacity:.7; }.idc-plan-selected { visibility:hidden;color:var(--idc-green);font-size:12px; }
.idc-plan-option input:checked+.idc-plan-content { border:2px solid var(--idc-green);padding:19px;background:color-mix(in srgb,var(--idc-green) 7%,var(--idc-brand-bg)); }.idc-plan-option input:checked+.idc-plan-content .idc-plan-selected { visibility:visible; }.idc-plan-option input:focus-visible+.idc-plan-content { outline:2px solid var(--idc-green);outline-offset:3px; }.idc-plan-option:hover .idc-plan-content { border-color:var(--idc-green); }.idc-plan-loading { color:var(--idc-green);font-size:13px; }
.idc-product-checkout :is(select,textarea,input:not([type=radio]):not([type=checkbox])) { background:var(--idc-brand-bg);color:var(--idc-brand-text);border:1px solid var(--idc-border);border-radius:5px; }
.idc-product-summary button:disabled,.idc-invoice-pay:disabled { opacity:.5;cursor:not-allowed; }
@media(max-width:900px) { .idc-product-checkout { grid-template-columns:1fr; }.idc-product-summary { position:static; } }
@media(prefers-reduced-motion:reduce) { .idc-plan-content { transition:none; } }
</style>