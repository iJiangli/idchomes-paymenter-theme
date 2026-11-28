<?php
$settings = [];
foreach (['light','dark','mobile','favicon'] as $kind) {
    $settings[] = [
        'name' => 'brand_'.$kind, 'label' => 'idcbrand.brand_'.$kind,
        'description' => 'idcbrand.upload_help', 'type' => 'file', 'disk' => 'public',
        'visibility' => 'public', 'preserve_filenames' => false,
        'accept' => ['image/svg+xml','image/png','image/jpeg','image/webp'],
        'validation' => ['nullable','file','max:2048','mimetypes:image/svg+xml,image/png,image/jpeg,image/webp',
            function ($attribute, $value, $fail) {
                if (!is_object($value) || !method_exists($value, 'getRealPath')) return;
                $bytes = file_get_contents($value->getRealPath());
                if (str_contains(strtolower($bytes), '<svg')) {
                    $doc = new \DOMDocument();
                    if (preg_match('/<!DOCTYPE|<!ENTITY/i', $bytes) || !@$doc->loadXML($bytes, LIBXML_NONET) || $doc->documentElement?->localName !== 'svg') {
                        $fail(__('idcbrand.unsafe_svg')); return;
                    }
                    $allowed = ['svg','g','path','rect','circle','ellipse','line','polyline','polygon','defs','linearGradient','radialGradient','stop','clipPath','mask','title','desc','use','symbol'];
                    foreach ($doc->getElementsByTagName('*') as $node) {
                        if (!in_array($node->localName, $allowed, true) || ($node->namespaceURI && $node->namespaceURI !== 'http://www.w3.org/2000/svg')) { $fail(__('idcbrand.unsafe_svg')); return; }
                        foreach ($node->attributes as $attr) {
                            $v = trim($attr->value);
                            if (str_starts_with(strtolower($attr->localName), 'on') || strtolower($attr->localName) === 'style' || (strtolower($attr->localName) === 'href' && !str_starts_with($v, '#')) || preg_match('/javascript:|data:|https?:|\/\//i', $v) && !str_starts_with($attr->nodeName, 'xmlns') || preg_match('/url\s*\(\s*[\'" ]*(?!#)[^\s]/i', $v)) { $fail(__('idcbrand.unsafe_svg')); return; }
                        }
                    }
                }
            },
        ],
    ];
}
foreach (['logo_width'=>156,'mobile_width'=>120,'footer_width'=>156,'auth_width'=>190] as $name=>$default) {
    $settings[]=['name'=>$name,'label'=>'idcbrand.'.$name,'type'=>'number','default'=>$default,'min_value'=>40,'max_value'=>400,'validation'=>['nullable','integer','min:40','max:400']];
}
$settings[]=['name'=>'color_preset','label'=>'idcbrand.preset','description'=>'idcbrand.preset_help','type'=>'select','default'=>'custom','options'=>['custom'=>'idcbrand.custom','classic'=>'idcbrand.classic','business'=>'idcbrand.business','tech'=>'idcbrand.tech'],'validation'=>['required','in:custom,classic,business,tech']];
$settings[]=['name'=>'corner_radius','label'=>'idcbrand.radius','type'=>'number','default'=>6,'min_value'=>0,'max_value'=>32,'validation'=>['nullable','integer','min:0','max:32']];
return $settings;
