<?php
require_once __DIR__.'/banco.php';
date_default_timezone_set('America/Sao_Paulo');
ini_set('display_errors','0');
set_exception_handler(function (Throwable $e) {
    error_log($e->__toString());
    http_response_code(500);
    echo 'Não foi possível concluir a operação. Verifique a configuração do MySQL e o log do PHP.';
});
ini_set('session.use_strict_mode','1');
session_set_cookie_params(['httponly'=>true,'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off','samesite'=>'Lax']);
session_start();
if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
function csrf_campo(): void { echo '<input type="hidden" name="csrf" value="'.htmlspecialchars($_SESSION['csrf'],ENT_QUOTES,'UTF-8').'">'; }
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && (!is_string($_POST['csrf'] ?? null) || !hash_equals($_SESSION['csrf'],$_POST['csrf']))) {
    http_response_code(403); exit('Sessão ou formulário inválido. Recarregue a página.');
}
// Atualiza o perfil da sessão para respeitar exclusões, inativações e mudanças de permissão.
if (isset($_SESSION['id'])) {
    $stmt = db()->prepare('SELECT id,nome,email,tipo,status FROM usuarios WHERE id=?'); $stmt->execute([$_SESSION['id']]); $u=$stmt->fetch();
    if (!$u || $u['status'] !== 'Ativo') { $_SESSION=[]; session_destroy(); header('Location: login.php'); exit; }
    $_SESSION['usuario']=$u['nome']; $_SESSION['email']=$u['email']; $_SESSION['tipo']=$u['tipo'];
} elseif (isset($_SESSION['usuario'])) { $_SESSION=['csrf'=>$_SESSION['csrf']]; }
