<?php

require_once __DIR__ . "/bootstrap.php";
if ($_SERVER["REQUEST_METHOD"] !== "POST") { http_response_code(405); exit("Use o formulário de exclusão."); }


// Verifica se está logado

if (!isset($_SESSION["usuario"])) {

    db_commit();

    header("Location: login.php");

    exit;

}


// Somente Administrador pode excluir usuários

if ($_SESSION["tipo"] != "Administrador") {

    echo "<script>";

    echo "alert('Acesso permitido somente para administradores!');";

    echo "window.location.href='painel.php';";

    echo "</script>";

    exit;

}


// Pega o ID do usuário

$id = isset($_POST["id"]) ? $_POST["id"] : "";


$arquivo = "usuarios";

$usuarios = [];


// Abre o arquivo

if (db_tabela_existe($arquivo)) {

    $usuarios = db_ler($arquivo);

}


if (!is_array($usuarios)) {

    $usuarios = [];

}


// Verifica se o usuário que será excluído
// é o próprio usuário logado

foreach ($usuarios as $usuario) {

    if ($usuario["id"] == $id) {

        if ($usuario["email"] == $_SESSION["email"]) {

            echo "<script>";

            echo "alert('Você não pode excluir o usuário que está logado!');";

            echo "window.location.href='usuarios.php';";

            echo "</script>";

            exit;

        }

    }

}


foreach ($usuarios as $u) { if ($u["id"] == $id && db_usuario_tem_chamados($u["nome"])) { http_response_code(409); exit("Usuário vinculado a chamados. Desative a conta em vez de excluir."); } }
// Cria uma nova lista sem o usuário excluído

$novosUsuarios = [];


foreach ($usuarios as $usuario) {

    if ($usuario["id"] != $id) {

        $novosUsuarios[] = $usuario;

    }

}


// Salva novamente o arquivo

db_salvar($arquivo, $novosUsuarios);


// Volta para a lista de usuários

db_commit();

header("Location: usuarios.php");

exit;

?>