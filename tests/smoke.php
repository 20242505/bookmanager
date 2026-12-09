<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require __DIR__.'/../config/database.php';
require __DIR__.'/../models/Tienda.php';
require __DIR__.'/../models/Titulo.php';
$db=(new Database())->connect();$db->beginTransaction();
try{
 $s=new Tienda($db);$t=new Titulo($db);
 $check=static function(bool $ok,string $msg):void{if(!$ok)throw new RuntimeException($msg);echo "PASS: $msg\n";};
 $sid='T999';$tid='T99999';
 $d=['id_tienda'=>$sid,'nombre_tienda'=>'Prueba tienda','direcc_tienda'=>'Calle Prueba','ciudad'=>'SD','estado'=>'SD','pais'=>'DOM','cod_postal'=>'00001','terminos'=>'Net 30'];
 $check($s->create($d),'crear tienda');$check($s->getById($sid)['nombre_tienda']==='Prueba tienda','leer tienda');$d['nombre_tienda']='Tienda actualizada';$check($s->update($sid,$d)&&$s->getById($sid)['nombre_tienda']==='Tienda actualizada','editar tienda');$check($s->delete($sid)&&$s->getById($sid)===null,'eliminar tienda');
 $pub=$t->getPublicadores()[0];$b=['id_titulo'=>$tid,'titulo'=>'Prueba libro','tipo'=>'business','id_pub'=>$pub['id_pub'],'precio'=>'123.45','avance'=>'0','total_ventas'=>'0','notas'=>'','fecha_pub'=>'2026-01-01T12:00','contrato'=>'1'];
 $check($t->create($b),'crear título');$check($t->getById($tid)['nombre_pub']===$pub['nombre_pub'],'leer título con editorial');$b['precio']='250.00';$check($t->update($tid,$b)&&(float)$t->getById($tid)['precio']===250.0,'editar título');$check($t->delete($tid)&&$t->getById($tid)===null,'eliminar título');
 try{$b['precio']='-1';$t->create($b);throw new RuntimeException('precio negativo aceptado');}catch(InvalidArgumentException){echo "PASS: rechaza precio negativo\n";}
 try{$d['nombre_tienda']='';$s->create($d);throw new RuntimeException('nombre vacío aceptado');}catch(InvalidArgumentException){echo "PASS: rechaza tienda sin nombre\n";}
}finally{$db->rollBack();}
