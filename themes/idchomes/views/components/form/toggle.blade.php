@props(['label'=>null,'id'=>'toggle-'.\Illuminate\Support\Str::random(8),'disabled'=>false])
<label for="{{ $id }}" class="idc-theme-toggle {{ $disabled ? 'idc-switch-disabled' : '' }}">
 <input id="{{ $id }}" type="checkbox" {{ $attributes->except('disabled')->merge(['class'=>'idc-switch-input']) }} @disabled($disabled)>
 <span class="idc-switch-track" aria-hidden="true"></span>
 @if($label)<span class="idc-switch-label">{{ $label }}</span>@endif
</label>
@once
<style>
.idc-theme-toggle{position:relative;display:inline-flex;align-items:center;gap:10px;cursor:pointer;min-height:28px;vertical-align:middle}
.idc-switch-input{position:absolute!important;opacity:0!important;width:44px;height:26px;inset-inline-start:0;top:1px;margin:0!important;z-index:1;cursor:inherit}
.idc-switch-track{position:relative;display:block;width:44px;height:26px;flex:0 0 44px;border:1px solid #9ca9a2;border-radius:999px;background:#b7c1bb;transition:background-color .18s,border-color .18s}
.idc-switch-track::after{content:'';position:absolute;left:3px;top:3px;width:18px;height:18px;border-radius:50%;background:white;box-shadow:0 1px 3px #0003;transition:transform .18s}
.idc-switch-input:checked+.idc-switch-track{background:var(--idc-green,#25a75b);border-color:var(--idc-green,#25a75b)}
.idc-switch-input:checked+.idc-switch-track::after{transform:translateX(18px)}
.idc-switch-input:focus-visible+.idc-switch-track{outline:2px solid var(--idc-green,#25a75b);outline-offset:3px}
.idc-switch-disabled{opacity:.5;cursor:not-allowed}.dark .idc-switch-track{background:#45544b;border-color:#63756a}.dark .idc-switch-input:checked+.idc-switch-track{background:var(--idc-green,#25a75b);border-color:var(--idc-green,#25a75b)}
@media(prefers-reduced-motion:reduce){.idc-switch-track,.idc-switch-track::after{transition:none}}
</style>
@endonce
