<?php

require_once __DIR__ . "/bootstrap.php";

if (!isset($_SESSION["usuario"])) {
    db_commit();
    header("Location: login.php");
    exit;
}


/* =========================
   VERIFICAR PERMISSÃO
========================= */

if (
    $_SESSION["tipo"] != "Administrador" &&
    $_SESSION["tipo"] != "Técnico"
) {

    db_commit();

    header("Location: equipamentos.php");
    exit;
}


/* =========================
   VERIFICAR ID
========================= */

if (!isset($_GET["id"])) {

    db_commit();

    header("Location: equipamentos.php");
    exit;
}

$id = (int) $_GET["id"];


/* =========================
   CARREGAR EQUIPAMENTOS
========================= */

$equipamentos = [];

if (db_tabela_existe("equipamentos")) {

    $equipamentos = db_ler("equipamentos");
}

if (!is_array($equipamentos)) {
    $equipamentos = [];
}


/* =========================
   ENCONTRAR EQUIPAMENTO
========================= */

$equipamentoEncontrado = null;

$posicao = -1;

foreach ($equipamentos as $chave => $equipamento) {

    if ($equipamento["id"] == $id) {

        $equipamentoEncontrado = $equipamento;

        $posicao = $chave;

        break;
    }
}


/* =========================
   VERIFICAR EQUIPAMENTO
========================= */

if ($equipamentoEncontrado == null) {

    echo "Equipamento não encontrado.";

    exit;
}


/* =========================
   SALVAR ALTERAÇÕES
========================= */

if ($_SERVER["REQUEST_METHOD"] == "POST") {


    $nome = $_POST["nome"];

    $tipo = $_POST["tipo"];

    $patrimonio = $_POST["patrimonio"];

    $setor = $_POST["setor"];

    $status = $_POST["status"];


    $equipamentos[$posicao]["nome"] = $nome;

    $equipamentos[$posicao]["tipo"] = $tipo;

    $equipamentos[$posicao]["patrimonio"] = $patrimonio;

    $equipamentos[$posicao]["setor"] = $setor;

    $equipamentos[$posicao]["status"] = $status;


    db_salvar("equipamentos", $equipamentos);


    db_commit();


    header("Location: equipamento.php?id=" . $id
    );

    exit;
}

?>

<!DOCTYPE html>

<html lang="pt-br">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>TechSupport - Editar Equipamento</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>


<!-- TOPO -->

<div class="topo">

    <div class="logo">
        TechSupport
    </div>

    <div class="usuario">

        Olá, <?php echo htmlspecialchars($_SESSION["usuario"], ENT_QUOTES, "UTF-8"); ?>

    </div>

</div>


<div class="sistema">


    <!-- MENU -->

    <div class="menu">

        <h2>Menu</h2>

        <a href="painel.php">
            Painel
        </a>

        <a href="chamados.php">
            Chamados
        </a>

        <a href="graficos.php">
            Gráficos
        </a>

        <a href="equipamentos.php">
            Equipamentos
        </a>


        <?php if ($_SESSION["tipo"] == "Administrador") { ?>

            <a href="usuarios.php">
                Usuários
            </a>

        <?php } ?>


        <a href="sair.php">
            Sair
        </a>

    </div>


    <!-- CONTEÚDO -->

    <div class="conteudo">


        <div class="cabecalho-pagina">

            <div>

                <h1>
                    Editar Equipamento
                </h1>

                <p class="descricao">

                    Altere as informações do equipamento.

                </p>

            </div>

        </div>


        <!-- FORMULÁRIO -->

        <div class="area">

            <form method="POST">
                <?php csrf_campo(); ?>


                <label>
                    Nome do equipamento
                </label>

                <input
                    type="text"
                    name="nome"
                    value="<?php echo htmlspecialchars($equipamentoEncontrado["nome"]); ?>"
                    required
                >


                <label>
                    Tipo
                </label>

                <input
                    type="text"
                    name="tipo"
                    value="<?php echo htmlspecialchars($equipamentoEncontrado["tipo"]); ?>"
                    required
                >


                <label>
                    Patrimônio
                </label>

                <input
                    type="text"
                    name="patrimonio"
                    value="<?php echo htmlspecialchars($equipamentoEncontrado["patrimonio"]); ?>"
                    required
                >


                <label>
                    Setor
                </label>

                <input
                    type="text"
                    name="setor"
                    value="<?php echo htmlspecialchars($equipamentoEncontrado["setor"]); ?>"
                    required
                >


                <label>
                    Status
                </label>

                <select name="status" required>

                    <option
                        value="Ativo"
                        <?php
                        if ($equipamentoEncontrado["status"] == "Ativo") {
                            echo "selected";
                        }
                        ?>
                    >
                        Ativo
                    </option>

                    <option
                        value="Em manutenção"
                        <?php
                        if ($equipamentoEncontrado["status"] == "Em manutenção") {
                            echo "selected";
                        }
                        ?>
                    >
                        Em manutenção
                    </option>

                    <option
                        value="Inativo"
                        <?php
                        if ($equipamentoEncontrado["status"] == "Inativo") {
                            echo "selected";
                        }
                        ?>
                    >
                        Inativo
                    </option>

                </select>


                <div class="botoes-formulario">

                    <a
                        href="equipamento.php?id=<?php echo $id; ?>"
                        class="botao-cancelar"
                    >
                        Cancelar
                    </a>


                    <button type="submit">
                        Salvar Alterações
                    </button>

                </div>


            </form>

        </div>


    </div>

</div>

</body>

</html>