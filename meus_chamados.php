<?php

require_once __DIR__ . "/bootstrap.php";

if (!isset($_SESSION["usuario"])) {
    db_commit();
    header("Location: login.php");
    exit;
}

/* Somente técnicos podem acessar */
if ($_SESSION["tipo"] != "Técnico") {
    db_commit();
    header("Location: painel.php");
    exit;
}


/* ==========================
   CARREGAR CHAMADOS
========================== */

$chamados = [];

if (db_tabela_existe("chamados")) {

    $chamados = db_ler("chamados");

    if (!is_array($chamados)) {
        $chamados = [];
    }
}


/* ==========================
   PEGAR CHAMADOS DO TÉCNICO
========================== */

$meusChamados = [];

foreach ($chamados as $chamado) {

    $tecnico = "";

    if (isset($chamado["tecnico"])) {
        $tecnico = $chamado["tecnico"];
    }

    if ($tecnico == $_SESSION["usuario"]) {
        $meusChamados[] = $chamado;
    }
}


/* ==========================
   CONTADORES
========================== */

$total = count($meusChamados);

$abertos = 0;
$andamento = 0;
$encerrados = 0;

foreach ($meusChamados as $chamado) {

    $status = "";

    if (isset($chamado["status"])) {
        $status = $chamado["status"];
    }

    if ($status == "Aberto") {
        $abertos++;
    }

    if ($status == "Em andamento") {
        $andamento++;
    }

    if ($status == "Encerrado") {
        $encerrados++;
    }
}

?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Meus Chamados - TechSupport</title>

    <link rel="stylesheet" href="css/style.css">

    <style>

        /* ==========================
           BOTÕES DA TABELA
        ========================== */

        .acoes-tabela {
            text-align: center;
            white-space: nowrap;
            min-width: 220px;
        }

        .acoes-tabela .botao {
            display: inline-block;
            width: auto !important;
            min-width: 90px;
            padding: 9px 12px !important;
            margin: 3px;
            font-size: 14px !important;
            text-align: center;
            box-sizing: border-box;
        }

        /* ==========================
           TABELA
        ========================== */

        .tabela-chamados {
            width: 100%;
            border-collapse: collapse;
        }

        .tabela-chamados th,
        .tabela-chamados td {
            padding: 14px 12px;
            vertical-align: middle;
        }

        .tabela-chamados th {
            text-align: left;
        }

        /* ==========================
           RESPONSIVO
        ========================== */

        @media (max-width: 900px) {

            .area {
                overflow-x: auto;
            }

            .tabela-chamados {
                min-width: 900px;
            }

        }

    </style>

</head>


<body>


<!-- ==========================
     TOPO
========================== -->

<div class="topo">

    <div class="logo">
        TechSupport
    </div>

    <div class="usuario">

        Olá,
        <?php
        echo htmlspecialchars($_SESSION["usuario"]);
        ?>

    </div>

</div>


<!-- ==========================
     SISTEMA
========================== -->

<div class="sistema">


    <!-- ==========================
         MENU
    ========================== -->

    <div class="menu">

        <h2>Menu</h2>

        <a href="painel.php">
            Painel
        </a>

        <a href="chamados.php">
            Chamados
        </a>

        <a href="meus_chamados.php">
            Meus Chamados
        </a>

        <a href="graficos.php">
            Gráficos
        </a>

        <a href="relatorio.php">
            Relatório
        </a>

        <a href="equipamentos.php">
            Equipamentos
        </a>

        <a href="sair.php">
            Sair
        </a>

    </div>


    <!-- ==========================
         CONTEÚDO
    ========================== -->

    <div class="conteudo">


        <!-- CABEÇALHO -->

        <div class="cabecalho-pagina">

            <div>

                <h1>
                    Meus Chamados
                </h1>

                <p class="descricao">
                    Chamados atribuídos a você.
                </p>

            </div>

        </div>


        <!-- ==========================
             CARDS
        ========================== -->

        <div class="cards">


            <!-- TOTAL -->

            <div class="card">

                <h3>
                    Total
                </h3>

                <div class="numero">
                    <?php
                    echo $total;
                    ?>
                </div>

            </div>


            <!-- ABERTOS -->

            <div class="card">

                <h3>
                    Abertos
                </h3>

                <div class="numero">
                    <?php
                    echo $abertos;
                    ?>
                </div>

            </div>


            <!-- EM ANDAMENTO -->

            <div class="card">

                <h3>
                    Em Andamento
                </h3>

                <div class="numero">
                    <?php
                    echo $andamento;
                    ?>
                </div>

            </div>


            <!-- ENCERRADOS -->

            <div class="card">

                <h3>
                    Encerrados
                </h3>

                <div class="numero">
                    <?php
                    echo $encerrados;
                    ?>
                </div>

            </div>


        </div>


        <!-- ==========================
             ÁREA DOS CHAMADOS
        ========================== -->

        <div class="area">


            <h2>
                Chamados atribuídos
            </h2>


            <p class="descricao">

                Aqui aparecem somente os chamados
                que estão atribuídos ao seu usuário.

            </p>


            <br>


            <?php if (count($meusChamados) > 0): ?>


                <table class="tabela-chamados">


                    <tr>

                        <th>
                            ID
                        </th>

                        <th>
                            Título
                        </th>

                        <th>
                            Usuário
                        </th>

                        <th>
                            Categoria
                        </th>

                        <th>
                            Prioridade
                        </th>

                        <th>
                            Status
                        </th>

                        <th>
                            Ação
                        </th>

                    </tr>


                    <?php foreach ($meusChamados as $chamado): ?>


                        <?php

                        /* Categoria */

                        $categoria = "Não informada";

                        if (
                            isset($chamado["categoria"]) &&
                            $chamado["categoria"] != ""
                        ) {

                            $categoria = $chamado["categoria"];

                        }


                        /* Prioridade */

                        $prioridade = "Baixa";

                        if (isset($chamado["prioridade"])) {

                            $prioridade = $chamado["prioridade"];

                        }


                        /* Status */

                        $status = "Aberto";

                        if (isset($chamado["status"])) {

                            $status = $chamado["status"];

                        }


                        /* Classe da prioridade */

                        $classePrioridade = "prioridade-baixa";

                        if ($prioridade == "Média") {

                            $classePrioridade = "prioridade-media";

                        }

                        if ($prioridade == "Alta") {

                            $classePrioridade = "prioridade-alta";

                        }

                        if ($prioridade == "Crítica") {

                            $classePrioridade = "prioridade-critica";

                        }


                        /* Classe do status */

                        $classeStatus = "status-aberto";

                        if ($status == "Em andamento") {

                            $classeStatus = "status-andamento";

                        }

                        if ($status == "Encerrado") {

                            $classeStatus = "status-encerrado";

                        }

                        ?>


                        <tr>


                            <!-- ID -->

                            <td>

                                <?php
                                echo htmlspecialchars(
                                    $chamado["id"]
                                );
                                ?>

                            </td>


                            <!-- TÍTULO -->

                            <td>

                                <strong>

                                    <?php
                                    echo htmlspecialchars(
                                        $chamado["titulo"]
                                    );
                                    ?>

                                </strong>

                            </td>


                            <!-- USUÁRIO -->

                            <td>

                                <?php
                                echo htmlspecialchars(
                                    $chamado["usuario"]
                                );
                                ?>

                            </td>


                            <!-- CATEGORIA -->

                            <td>

                                <?php
                                echo htmlspecialchars(
                                    $categoria
                                );
                                ?>

                            </td>


                            <!-- PRIORIDADE -->

                            <td>

                                <span
                                    class="prioridade <?php echo $classePrioridade; ?>"
                                >

                                    <?php
                                    echo htmlspecialchars(
                                        $prioridade
                                    );
                                    ?>

                                </span>

                            </td>


                            <!-- STATUS -->

                            <td>

                                <span
                                    class="status <?php echo $classeStatus; ?>"
                                >

                                    <?php
                                    echo htmlspecialchars(
                                        $status
                                    );
                                    ?>

                                </span>

                            </td>


                            <!-- AÇÕES -->

                            <td class="acoes-tabela">


                                <a
                                    class="botao"
                                    href="chamado.php?id=<?php echo $chamado["id"]; ?>"
                                >
                                    Visualizar
                                </a>


                                <a
                                    class="botao"
                                    href="editar_chamado.php?id=<?php echo $chamado["id"]; ?>"
                                >
                                    Atualizar
                                </a>


                            </td>


                        </tr>


                    <?php endforeach; ?>


                </table>


            <?php else: ?>


                <!-- NENHUM CHAMADO -->

                <div class="mensagem">

                    <strong>
                        Nenhum chamado atribuído.
                    </strong>

                    <p>
                        No momento, não existem chamados
                        atribuídos ao seu usuário.
                    </p>

                </div>


            <?php endif; ?>


        </div>


    </div>


</div>


</body>

</html>