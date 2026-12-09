<!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($pageTitle) ?> | BookManager</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="<?= $root ?>assets/css/app.css">
</head><body>
<div class="shell"><aside class="sidebar"><a class="brand" href="<?= $root ?>index.php"><span class="brand-icon">B</span><span>BookManager<small>GESTIÓN DE LIBRERÍA</small></span></a>
<nav aria-label="Menú principal"><div class="nav-caption">ESPACIO DE TRABAJO</div>
<?php foreach (['inicio'=>['Inicio','⌂','index.php'],'tiendas'=>['Tiendas','▣','views/tiendas/index.php'],'titulos'=>['Títulos','▤','views/titulos/index.php']] as $key=>$nav): ?>
<a class="navitem <?= $module===$key?'active':'' ?>" href="<?= $root.e($nav[2]) ?>"><span><?= e($nav[1]) ?></span><?= e($nav[0]) ?></a>
<?php endforeach; ?></nav><div class="sidebar-footer">Proyecto académico · ITLA<br><small>PHP 8 / MySQL</small></div></aside>
<main class="main"><header class="topbar"><span>Administración / <?= e($pageTitle) ?></span><span class="status"><i></i> Base de datos conectada</span></header><div class="content">
<?php if ($message=flash()): ?><div class="alert alert-success" role="status"><?= e($message) ?></div><?php endif; ?>
