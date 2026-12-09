<?php
declare(strict_types=1);
session_start();
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../models/Tienda.php';
require_once __DIR__.'/../models/Titulo.php';
function e(mixed $value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE,'UTF-8'); }
function csrf(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function verifyCsrf(): void {
    if (!is_string($_POST['csrf']??null) || !hash_equals(csrf(),$_POST['csrf'])) { http_response_code(403); exit('Solicitud inválida.'); }
}
function redirect(string $message): never {
    $_SESSION['flash']=$message; header('Location: index.php'); exit;
}
function flash(): ?string { $m=$_SESSION['flash']??null; unset($_SESSION['flash']); return $m; }
try { $db=(new Database())->connect(); } catch (PDOException $ex) { error_log($ex->getMessage()); http_response_code(503); exit('No se pudo conectar a la base de datos. Revise la configuración de BookManager.'); }
