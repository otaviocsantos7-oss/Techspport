<?php

require_once __DIR__ . "/bootstrap.php";
if ($_SERVER["REQUEST_METHOD"] !== "POST") { http_response_code(405); exit("Use o formulário de exclusão."); }

if (!isset($_SESSION["usuario"])) {
    db_commit();
    header("Location: login.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| SOMENTE ADMINISTRADOR PODE EXCLUIR
|--------------------------------------------------------------------------
*/

if ($_SESSION["tipo"] != "Administrador") {
    echo "Você não tem permissão para excluir chamados.";
    exit;
}


/*
|--------------------------------------------------------------------------
| PEGAR ID
|--------------------------------------------------------------------------
*/

$id = isset($_POST["id"]) ? (int) $_POST["id"] : 0;


/*
|--------------------------------------------------------------------------
| CARREGAR CHAMADOS
|--------------------------------------------------------------------------
*/

$chamados = [];

if (db_tabela_existe("chamados")) {

    $chamados = db_ler("chamados");

    if (!is_array($chamados)) {
        $chamados = [];
    }
}


/*
|--------------------------------------------------------------------------
| PROCURAR O CHAMADO
|--------------------------------------------------------------------------
*/

$chamadoEncontrado = false;

foreach ($chamados as $chamado) {

    if (
        isset($chamado["id"]) &&
        $chamado["id"] == $id
    ) {

        $chamadoEncontrado = true;

        break;
    }
}


/*
|--------------------------------------------------------------------------
| VERIFICAR SE EXISTE
|--------------------------------------------------------------------------
*/

if (!$chamadoEncontrado) {

    echo "Chamado não encontrado.";
    exit;
}


/*
|--------------------------------------------------------------------------
| EXCLUIR CHAMADO
|--------------------------------------------------------------------------
*/

$novosChamados = [];

foreach ($chamados as $chamado) {

    if (
        isset($chamado["id"]) &&
        $chamado["id"] == $id
    ) {

        continue;
    }

    $novosChamados[] = $chamado;
}


/*
|--------------------------------------------------------------------------
| SALVAR CHAMADOS NO MYSQL
|--------------------------------------------------------------------------
*/

db_salvar("chamados", $novosChamados);


/*
|--------------------------------------------------------------------------
| EXCLUIR COMENTÁRIOS DO CHAMADO
|--------------------------------------------------------------------------
*/

if (db_tabela_existe("comentarios")) {

    $comentarios = db_ler("comentarios");

    if (is_array($comentarios)) {

        $novosComentarios = [];

        foreach ($comentarios as $comentario) {

            if (
                isset($comentario["chamado_id"]) &&
                $comentario["chamado_id"] == $id
            ) {

                continue;
            }

            $novosComentarios[] = $comentario;
        }

        db_salvar("comentarios", $novosComentarios);
    }
}


/*
|--------------------------------------------------------------------------
| EXCLUIR HISTÓRICO DO CHAMADO
|--------------------------------------------------------------------------
*/

if (db_tabela_existe("historico")) {

    $historico = db_ler("historico");

    if (is_array($historico)) {

        $novoHistorico = [];

        foreach ($historico as $item) {

            if (
                isset($item["chamado_id"]) &&
                $item["chamado_id"] == $id
            ) {

                continue;
            }

            $novoHistorico[] = $item;
        }

        db_salvar("historico", $novoHistorico);
    }
}



db_commit();



header("Location: chamados.php");
exit;

?>