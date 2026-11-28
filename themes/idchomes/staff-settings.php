<?php
$roles = \App\Models\Role::query()->pluck('name', 'id')->all();
$roleOptions = array_map(fn($id, $name) => ['value'=>(string) $id, 'label'=>$name], array_keys($roles), array_values($roles));
$findRole = fn($name) => array_search($name, $roles, true) ?: '';
$positions = ['ceo'=>'idcstaff.position_ceo','cto'=>'idcstaff.position_cto','support'=>'idcstaff.position_support'];
return [
 ['name'=>'staff_badges_enabled','label'=>'idcstaff.enabled','type'=>'checkbox','default'=>true,'database_type'=>'boolean'],
 ['name'=>'staff_management_role','label'=>'idcstaff.management_role','type'=>'select','options'=>$roleOptions,'default'=>$findRole('admin')],
 ['name'=>'staff_management_position','label'=>'idcstaff.management_position','type'=>'select','options'=>$positions,'default'=>'ceo','validation'=>['in:ceo,cto,support']],
 ['name'=>'staff_management_signature','label'=>'idcstaff.management_signature','type'=>'text','default'=>'JiangLi - CEO, IDC.Homes','validation'=>['nullable','string','max:160']],
 ['name'=>'staff_technical_role','label'=>'idcstaff.technical_role','type'=>'select','options'=>$roleOptions,'default'=>$findRole('adminpro')],
 ['name'=>'staff_technical_position','label'=>'idcstaff.technical_position','type'=>'select','options'=>$positions,'default'=>'cto','validation'=>['in:ceo,cto,support']],
 ['name'=>'staff_technical_signature','label'=>'idcstaff.technical_signature','type'=>'text','default'=>'技术总监 / CTO, www.idc.homes','validation'=>['nullable','string','max:160']],
];
