<?php

require_once __DIR__ . "/bootstrap.php";

if (!isset($_SESSION["usuario"])) {
    db_commit();
    header("Location: login.php");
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
   PROCURAR EQUIPAMENTO
========================= */

$equipamentoEncontrado = null;

foreach ($equipamentos as $equipamento) {

    if ($equipamento["id"] == $id) {

        $equipamentoEncontrado = $equipamento;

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

?>

<!DOCTYPE html>

<html lang="pt-br">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>TechSupport - Equipamento</title>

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


        <!-- CABEÇALHO -->

        <div class="cabecalho-pagina">

            <div>

                <h1>
                    Detalhes do Equipamento
                </h1>

                <p class="descricao">

                    Informações do equipamento cadastrado.

                </p>

            </div>


            <a
                href="equipamentos.php"
                class="botao-cancelar"
            >

                Voltar

            </a>

        </div>


        <!-- INFORMAÇÕES -->

        <div class="area">

            <table>

                <tr>

                    <th>
                        ID
                    </th>

                    <td>

                        <?php
                        echo $equipamentoEncontrado["id"];
                        ?>

                    </td>

                </tr>


                <tr>

                    <th>
                        Nome
                    </th>

                    <td>

                        <?php
                        echo htmlspecialchars(
                            $equipamentoEncontrado["nome"]
                        );
                        ?>

                    </td>

                </tr>


                <tr>

                    <th>
                        Tipo
                    </th>

                    <td>

                        <?php
                        echo htmlspecialchars(
                            $equipamentoEncontrado["tipo"]
                        );
                        ?>

                    </td>

                </tr>


                <tr>

                    <th>
                        Patrimônio
                    </th>

                    <td>

                        <?php
                        echo htmlspecialchars(
                            $equipamentoEncontrado["patrimonio"]
                        );
                        ?>

                    </td>

                </tr>


                <tr>

                    <th>
                        Setor
                    </th>

                    <td>

                        <?php
                        echo htmlspecialchars(
                            $equipamentoEncontrado["setor"]
                        );
                        ?>

                    </td>

                </tr>


                <tr>

                    <th>
                        Status
                    </th>

                    <td>

                        <?php
                        echo htmlspecialchars(
                            $equipamentoEncontrado["status"]
                        );
                        ?>

                    </td>

                </tr>

            </table>


            <!-- BOTÃO EDITAR -->

            <?php

            if (
                $_SESSION["tipo"] == "Administrador" ||
                $_SESSION["tipo"] == "Técnico"
            ) {

            ?>

                <br>

                <a
                    href="editar_equipamento.php?id=<?php echo $equipamentoEncontrado["id"]; ?>"
                    class="botao"
                >

                    Editar Equipamento

                </a>

            <?php

            }

            ?>

        </div>


    </div>

</div>

</body>

</html>