<?php

require_once __DIR__ . "/bootstrap.php";
if ($_SERVER["REQUEST_METHOD"] !== "POST") { http_response_code(405); exit("Use o formulário de exclusão."); }

if (!isset($_SESSION["usuario"])) {

    db_commit();

    header("Location: login.php");
    exit;

}


// Somente Administrador pode excluir equipamentos

if ($_SESSION["tipo"] != "Administrador") {

    echo "<script>";

    echo "alert('Acesso permitido somente para administradores!');";

    echo "window.location.href='equipamentos.php';";

    echo "</script>";

    exit;

}


$id = isset($_POST["id"]) ? $_POST["id"] : "";

$arquivo = "equipamentos";

$equipamentos = [];


if (db_tabela_existe($arquivo)) {

    $equipamentos = db_ler($arquivo);

}


if (!is_array($equipamentos)) {

    $equipamentos = [];

}


// Cria uma nova lista sem o equipamento excluído

$novosEquipamentos = [];


foreach ($equipamentos as $equipamento) {

    if ($equipamento["id"] != $id) {

        $novosEquipamentos[] = $equipamento;

    }

}


// Salva novamente o arquivo

db_salvar($arquivo, $novosEquipamentos);


// Volta para equipamentos

db_commit();

header("Location: equipamentos.php");

exit;

?>