<?php
declare(strict_types=1);
if (PHP_SAPI!=='cli') { http_response_code(404); exit; }
require __DIR__.'/../config/database.php';
require __DIR__.'/../models/Tienda.php';
require __DIR__.'/../models/Titulo.php';
$db=(new Database())->connect(); $db->beginTransaction();
try {
    $store=new Tienda($db); $title=new Titulo($db);
    $assert=static function(bool $ok,string $msg):void { if(!$ok) throw new RuntimeException($msg); echo "PASS: $msg\n"; };
    $d=['nombre_tienda'=>'Prueba tienda','ciudad'=>'SD','direccion'=>'Prueba','telefono'=>'123'];
    $assert($store->create($d),'crear tienda'); $i=(int)$db->lastInsertId(); $assert($store->getById($i)['nombre_tienda']==='Prueba tienda','leer tienda');
    $d['nombre_tienda']='Tienda actualizada'; $assert($store->update($i,$d)&&$store->getById($i)['nombre_tienda']==='Tienda actualizada','editar tienda'); $assert($store->delete($i)&&$store->getById($i)===null,'eliminar tienda');
    $pub=$title->getPublicadores()[0]; $t=['titulo'=>'Prueba libro','tipo'=>'Prueba','id_pub'=>$pub['id_pub'],'precio'=>'123.45','fecha_pub'=>'2026-01-01'];
    $assert($title->create($t),'crear título'); $i=(int)$db->lastInsertId(); $assert($title->getById($i)['nombre_pub']===$pub['nombre_pub'],'leer título con editorial');
    $t['precio']='250.00'; $assert($title->update($i,$t)&&$title->getById($i)['precio']==='250.00','editar título'); $assert($title->delete($i)&&$title->getById($i)===null,'eliminar título');
    try {$t['precio']='-1'; $title->create($t); throw new RuntimeException('precio negativo aceptado');}catch(InvalidArgumentException){echo "PASS: rechaza precio negativo\n";}
    try {$d['nombre_tienda']=''; $store->create($d); throw new RuntimeException('nombre vacío aceptado');}catch(InvalidArgumentException){echo "PASS: rechaza tienda sin nombre\n";}
} finally { $db->rollBack(); }
