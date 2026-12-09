<?php
require __DIR__.'/includes/bootstrap.php';
$root=''; $module='inicio'; $pageTitle='Inicio';
$stores=new Tienda($db); $books=new Titulo($db); $recent=array_slice($books->getAll(),0,5);
require __DIR__.'/includes/header.php'; ?>
<div class="page-head"><div><span class="eyebrow">PANEL ADMINISTRATIVO</span><h1>Resumen de librería</h1><p>Inventario de títulos y red de distribución.</p></div><a class="btn btn-primary" href="views/titulos/crear.php">+ Nuevo título</a></div>
<div class="hero"><div><span class="eyebrow">BOOKMANAGER</span><h2>Tu librería, en orden.</h2><p>Gestiona libros, editoriales asociadas y tiendas desde una sola plataforma.</p></div><div class="hero-art" aria-hidden="true">▤</div></div>
<div class="row g-3 my-2"><?php foreach([['Títulos registrados',$books->count(),'titulos'],['Tiendas activas',$stores->count(),'tiendas'],['Editoriales',count($books->getPublicadores()),'titulos']] as [$label,$count,$url]): ?><div class="col-md-4"><div class="metric"><span><?= e($label) ?></span><strong><?= e($count) ?></strong><a href="views/<?= e($url) ?>/index.php">Ver catálogo →</a></div></div><?php endforeach; ?></div>
<section class="panel mt-4"><div class="panel-head"><div><h2>Últimos títulos registrados</h2><p>Actividad del inventario</p></div><a href="views/titulos/index.php">Ver todos →</a></div><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Título</th><th>Editorial</th><th>Categoría</th><th>Precio</th></tr></thead><tbody><?php foreach($recent as $r): ?><tr><td><?= e($r['titulo']) ?></td><td><?= e($r['nombre_pub']) ?></td><td><?= e($r['tipo']) ?></td><td><?= $r['precio']===null?'—':'$ '.number_format((float)$r['precio'],2) ?></td></tr><?php endforeach; ?><?php if(!$recent): ?><tr><td colspan="4">No hay títulos registrados.</td></tr><?php endif; ?></tbody></table></div></section>
<?php require __DIR__.'/includes/footer.php'; ?>
