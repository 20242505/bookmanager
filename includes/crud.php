<?php
require_once __DIR__.'/bootstrap.php';
$root='../../';
$isBook=$module==='titulos';
$model=$isBook?new Titulo($db):new Tienda($db);
$plural=$isBook?'Títulos':'Tiendas'; $noun=$isBook?'título':'tienda';
$idKey=$isBook?'id_titulo':'id_tienda'; $nameKey=$isBook?'titulo':'nombre_tienda';
$fields=$isBook?[['id_titulo','Código de título','text',6,true],
 ['titulo','Título del libro','text',60,true],
 ['tipo','Categoría','text',15,true],
 ['id_pub','Editorial','select',4,true],
 ['precio','Precio ($)','decimal',0,false],
 ['avance','Avance ($)','decimal',0,false],
 ['total_ventas','Total de ventas','integer',0,false],
 ['notas','Notas','textarea',255,false],
 ['fecha_pub','Fecha de publicación','datetime-local',0,true],
 ['contrato','Contrato (0/1)','contract',1,true]]:[['id_tienda','Código de tienda','text',4,true],
 ['nombre_tienda','Nombre de la tienda','text',40,true],
 ['direcc_tienda','Dirección','text',40,true],
 ['ciudad','Ciudad','text',15,true],
 ['estado','Estado','text',2,true],
 ['pais','País','text',3,true],
 ['cod_postal','Código postal','text',5,true],
 ['terminos','Términos','text',6,true]];
$pageTitle=match($action){'list'=>$plural,'create'=>'Registrar '.$noun,'edit'=>'Editar '.$noun,'delete'=>'Eliminar '.$noun};
$data=[]; $error=null; $id=0;
if (in_array($action,['edit','delete'],true)){
    $id=is_string($_GET['id']??null)?trim($_GET['id']):'';
    if ($id==='' || !preg_match('/^[A-Za-z0-9_-]{1,6}$/D',$id) || !($data=$model->getById($id))) { http_response_code(404); $pageTitle='Registro no encontrado'; require __DIR__.'/header.php'; echo '<div class="alert alert-warning">Registro no encontrado. <a href="index.php">Volver al listado</a></div>'; require __DIR__.'/footer.php'; exit; }
}
if ($_SERVER['REQUEST_METHOD']==='POST' && $action!=='list'){
    verifyCsrf();
    try{
        if ($action==='delete') { $model->delete($id); redirect('Registro eliminado correctamente.'); }
        $data=$_POST;
        if ($action==='create') $model->create($data); else $model->update($id,$data);
        redirect('Registro guardado correctamente.');
    }catch(InvalidArgumentException $ex){ $error=$ex->getMessage(); }
    catch(PDOException $ex){ error_log($ex->getMessage()); $error='No se pudo completar la operación. Verifique los datos o las relaciones existentes.'; }
}
require __DIR__.'/header.php';
?>
<div class="page-head"><div><span class="eyebrow">CATÁLOGO Y DISTRIBUCIÓN</span><h1><?= e($pageTitle) ?></h1><p><?= $action==='list'?'Administra los registros de '.$noun.' en un solo lugar.':'Completa la información del registro.' ?></p></div>
<?php if($action==='list'): ?><a class="btn btn-primary" href="crear.php">+ Nuevo <?= e($noun) ?></a><?php else: ?><a class="btn btn-outline-secondary" href="index.php">← Volver</a><?php endif; ?></div>
<?php if($error): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endif; ?>
<?php if($action==='list'): $rows=$model->getAll(); ?>
<section class="panel"><div class="panel-head"><div><h2>Listado de <?= e(mb_strtolower($plural)) ?></h2><p><?= count($rows) ?> registros</p></div><input id="tableSearch" class="form-control search" placeholder="Buscar registros…" aria-label="Buscar registros"></div>
<div class="table-responsive"><table class="table align-middle mb-0" id="records"><thead><tr><th>ID</th><?php foreach($fields as [$field,$label]): if($field===$idKey) continue; ?><th><?= e($label) ?></th><?php endforeach; ?><th>Acciones</th></tr></thead><tbody>
<?php foreach($rows as $row): ?><tr><td><span class="idtag">#<?= e($row[$idKey]) ?></span></td><?php foreach($fields as [$field]): if($field===$idKey) continue; ?><td><?= e(in_array($field,['precio','avance'],true)?($row[$field]===null?'—':'$ '.number_format((float)$row[$field],2)):($field==='id_pub'?($row['nombre_pub']??$row[$field]):($row[$field]??'—'))) ?></td><?php endforeach; ?><td class="actions"><a class="btn btn-sm btn-outline-primary" href="editar.php?id=<?= e(rawurlencode($row[$idKey])) ?>">Editar</a> <a class="btn btn-sm btn-outline-danger" href="eliminar.php?id=<?= e(rawurlencode($row[$idKey])) ?>">Eliminar</a></td></tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="<?= count($fields)+1 ?>" class="text-center py-4">No hay registros todavía.</td></tr><?php endif; ?></tbody></table></div></section>
<?php elseif($action==='delete'): ?>
<section class="panel p-4"><h2>Confirmar eliminación</h2><p>¿Deseas eliminar <strong><?= e($data[$nameKey]) ?></strong>? Esta acción no se puede deshacer.</p><form method="post"><input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><button class="btn btn-danger">Eliminar definitivamente</button> <a class="btn btn-outline-secondary" href="index.php">Cancelar</a></form></section>
<?php else: ?>
<section class="panel p-4"><h2>Información del registro</h2><p class="text-secondary">Los campos marcados con * son obligatorios.</p>
<form method="post"><input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><div class="row g-3">
<?php foreach($fields as [$field,$label,$type,$max,$required]): ?><div class="col-md-6"><label class="form-label" for="<?= e($field) ?>"><?= e($label) ?><?= $required?' *':'' ?></label>
<?php if($type==='select'): ?><select class="form-select" id="<?= e($field) ?>" name="<?= e($field) ?>" required><option value="">Seleccionar editorial</option><?php foreach($model->getPublicadores() as $pub): ?><option value="<?= e($pub['id_pub']) ?>" <?= (string)($data[$field]??'')===(string)$pub['id_pub']?'selected':'' ?>><?= e($pub['nombre_pub']) ?></option><?php endforeach; ?></select>
<?php elseif($type==='textarea'): ?><textarea class="form-control" id="<?= e($field) ?>" name="<?= e($field) ?>" maxlength="<?= e($max) ?>"><?= e($data[$field]??'') ?></textarea><?php elseif($type==='contract'): ?><select class="form-select" id="contrato" name="contrato" required><option value="0" <?= (string)($data[$field]??'0')==='0'?'selected':'' ?>>No</option><option value="1" <?= (string)($data[$field]??'')==='1'?'selected':'' ?>>Sí</option></select><?php else: ?><input class="form-control" id="<?= e($field) ?>" name="<?= e($field) ?>" type="<?= e(in_array($type,['decimal','integer'],true)?'number':$type) ?>" value="<?= e($type==='datetime-local'?str_replace(' ','T',(string)($data[$field]??'')):($data[$field]??'')) ?>" <?= $field===$idKey&&$action==='edit'?'readonly':'' ?> <?= $max?'maxlength="'.e($max).'"':'' ?> <?= $type==='decimal'?'min="0" step="0.01"':($type==='integer'?'min="0" step="1"':'') ?> <?= $required?'required':'' ?>><?php endif; ?></div><?php endforeach; ?></div>
<div class="mt-4 d-flex gap-2"><button class="btn btn-primary">Guardar registro</button><a href="index.php" class="btn btn-outline-secondary">Cancelar</a></div></form></section>
<?php endif; require __DIR__.'/footer.php'; ?>
