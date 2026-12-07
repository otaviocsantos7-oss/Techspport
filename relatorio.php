<?php

require_once __DIR__ . "/bootstrap.php";

if (!isset($_SESSION["usuario"])) {
    db_commit();
    header("Location: login.php");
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
   FILTRAR CHAMADOS
========================== */

$chamadosExibidos = array_filter($chamados, fn($c) => pode_ver_chamado($c, $_SESSION));

if ($_SESSION["tipo"] == "Usuário") {

    $chamadosExibidos = array_filter(
        $chamados,
        function ($chamado) {

            return isset($chamado["usuario"]) &&
                   $chamado["usuario"] == $_SESSION["usuario"];

        }
    );
}


/* ==========================
   CONTADORES
========================== */

$totalChamados = count($chamadosExibidos);

$abertos = 0;
$andamento = 0;
$encerrados = 0;
$criticos = 0;
$semTecnico = 0;


/* ==========================
   PRIORIDADES
========================== */

$prioridades = [

    "Baixa" => 0,
    "Média" => 0,
    "Alta" => 0,
    "Crítica" => 0

];


/* ==========================
   CATEGORIAS
========================== */

$categorias = [

    "Hardware" => 0,
    "Software" => 0,
    "Rede/Internet" => 0,
    "Acesso" => 0,
    "Impressora" => 0,
    "E-mail" => 0,
    "Outros" => 0

];


/* ==========================
   TÉCNICOS
========================== */

$tecnicos = [];


/* ==========================
   PERCORRER CHAMADOS
========================== */

foreach ($chamadosExibidos as $chamado) {


    /* ==========================
       STATUS
    ========================== */

    $status = "Aberto";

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


    /* ==========================
       PRIORIDADE
    ========================== */

    $prioridade = "Baixa";

    if (isset($chamado["prioridade"])) {
        $prioridade = $chamado["prioridade"];
    }


    if (isset($prioridades[$prioridade])) {

        $prioridades[$prioridade]++;

    }


    if ($prioridade == "Crítica") {
        $criticos++;
    }


    /* ==========================
       CATEGORIA
    ========================== */

    $categoria = "Outros";

    if (
        isset($chamado["categoria"]) &&
        $chamado["categoria"] != ""
    ) {

        $categoria = $chamado["categoria"];

    }


    if (isset($categorias[$categoria])) {

        $categorias[$categoria]++;

    } else {

        $categorias["Outros"]++;

    }


    /* ==========================
       TÉCNICO
    ========================== */

    $nomeTecnico = "Sem técnico";

    if (
        isset($chamado["tecnico"]) &&
        $chamado["tecnico"] != ""
    ) {

        $nomeTecnico = $chamado["tecnico"];

    } else {

        $semTecnico++;

    }


    if (!isset($tecnicos[$nomeTecnico])) {

        $tecnicos[$nomeTecnico] = 0;

    }


    $tecnicos[$nomeTecnico]++;

}


/* ==========================
   EQUIPAMENTOS
========================== */

$equipamentos = [];

if (db_tabela_existe("equipamentos")) {

    $equipamentos = db_ler("equipamentos");

    if (!is_array($equipamentos)) {
        $equipamentos = [];
    }
}


/* ==========================
   USUÁRIOS
========================== */

$usuarios = [];

if (db_tabela_existe("usuarios")) {

    $usuarios = db_ler("usuarios");

    if (!is_array($usuarios)) {
        $usuarios = [];
    }
}


/* ==========================
   CONTAR TÉCNICOS
========================== */

$totalTecnicos = 0;

foreach ($usuarios as $usuario) {

    if (
        isset($usuario["tipo"]) &&
        $usuario["tipo"] == "Técnico"
    ) {

        $totalTecnicos++;

    }

}

?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Relatório - TechSupport
    </title>

    <link
        rel="stylesheet"
        href="css/style.css"
    >


    <style>

        /* ==========================
           CABEÇALHO DO RELATÓRIO
        ========================== */

        .cabecalho-relatorio {

            display: flex;

            justify-content: space-between;

            align-items: center;

            gap: 20px;

            margin-bottom: 25px;

        }


        /* ==========================
           TABELAS DO RELATÓRIO
        ========================== */

        .tabela-relatorio {

            width: 100%;

            border-collapse: collapse;

        }


        .tabela-relatorio th,
        .tabela-relatorio td {

            padding: 14px;

            text-align: left;

        }


        .tabela-relatorio th:last-child,
        .tabela-relatorio td:last-child {

            text-align: center;

        }


        /* ==========================
           DESTAQUE DE NÚMEROS
        ========================== */

        .numero-relatorio {

            font-size: 22px;

            font-weight: bold;

        }


        /* ==========================
           IMPRESSÃO
        ========================== */

        @media print {

            .menu,
            .topo,
            .botao-imprimir {

                display: none !important;

            }


            .sistema {

                display: block;

            }


            .conteudo {

                width: 100%;

                padding: 0;

            }


            .area {

                box-shadow: none;

                border: 1px solid #ddd;

                page-break-inside: avoid;

            }


            body {

                background: white;

            }

        }


        /* ==========================
           RESPONSIVO
        ========================== */

        @media (max-width: 700px) {

            .cabecalho-relatorio {

                flex-direction: column;

                align-items: flex-start;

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

        echo htmlspecialchars(
            $_SESSION["usuario"]
        );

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

        <h2>
            Menu
        </h2>


        <a href="painel.php">
            Painel
        </a>


        <a href="chamados.php">
            Chamados
        </a>


        <?php if ($_SESSION["tipo"] == "Técnico"): ?>

            <a href="meus_chamados.php">
                Meus Chamados
            </a>

        <?php endif; ?>


        <a href="graficos.php">
            Gráficos
        </a>


        <a href="relatorio.php">
            Relatório
        </a>


        <a href="equipamentos.php">
            Equipamentos
        </a>


        <?php if ($_SESSION["tipo"] == "Administrador"): ?>

            <a href="usuarios.php">
                Usuários
            </a>

        <?php endif; ?>


        <a href="sair.php">
            Sair
        </a>

    </div>



    <!-- ==========================
         CONTEÚDO
    ========================== -->

    <div class="conteudo">


        <!-- CABEÇALHO -->

        <div class="cabecalho-relatorio">

            <div>

                <h1>
                    Relatório do Sistema
                </h1>


                <p class="descricao">

                    Relatório geral dos chamados
                    e recursos do sistema TechSupport.

                </p>

            </div>


            <button
                onclick="window.print()"
                class="botao botao-imprimir"
            >

                Imprimir Relatório

            </button>

        </div>



        <!-- ==========================
             CARDS
        ========================== -->

        <div class="cards">


            <div class="card">

                <h3>
                    Total de Chamados
                </h3>

                <div class="numero">

                    <?php
                    echo $totalChamados;
                    ?>

                </div>

            </div>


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


            <div class="card">

                <h3>
                    Críticos
                </h3>

                <div class="numero">

                    <?php
                    echo $criticos;
                    ?>

                </div>

            </div>


            <div class="card">

                <h3>
                    Sem Técnico
                </h3>

                <div class="numero">

                    <?php
                    echo $semTecnico;
                    ?>

                </div>

            </div>


        </div>



        <br>



        <!-- ==========================
             INFORMAÇÕES GERAIS
        ========================== -->

        <div class="area">

            <h2>
                Informações Gerais
            </h2>


            <table class="tabela-relatorio">

                <tr>

                    <th>
                        Data do relatório
                    </th>

                    <td>

                        <?php
                        echo date("d/m/Y");
                        ?>

                    </td>

                </tr>


                <tr>

                    <th>
                        Usuário
                    </th>

                    <td>

                        <?php

                        echo htmlspecialchars(
                            $_SESSION["usuario"]
                        );

                        ?>

                    </td>

                </tr>


                <tr>

                    <th>
                        Tipo de usuário
                    </th>

                    <td>

                        <?php

                        echo htmlspecialchars(
                            $_SESSION["tipo"]
                        );

                        ?>

                    </td>

                </tr>

            </table>

        </div>



        <br>



        <!-- ==========================
             RESUMO
        ========================== -->

        <div class="area">

            <h2>
                Resumo dos Chamados
            </h2>


            <table class="tabela-relatorio">

                <tr>

                    <th>
                        Informação
                    </th>

                    <th>
                        Quantidade
                    </th>

                </tr>


                <tr>

                    <td>
                        Total de Chamados
                    </td>

                    <td class="numero-relatorio">

                        <?php
                        echo $totalChamados;
                        ?>

                    </td>

                </tr>


                <tr>

                    <td>
                        Chamados Abertos
                    </td>

                    <td class="numero-relatorio">

                        <?php
                        echo $abertos;
                        ?>

                    </td>

                </tr>


                <tr>

                    <td>
                        Chamados Em Andamento
                    </td>

                    <td class="numero-relatorio">

                        <?php
                        echo $andamento;
                        ?>

                    </td>

                </tr>


                <tr>

                    <td>
                        Chamados Encerrados
                    </td>

                    <td class="numero-relatorio">

                        <?php
                        echo $encerrados;
                        ?>

                    </td>

                </tr>


                <tr>

                    <td>
                        Chamados Críticos
                    </td>

                    <td class="numero-relatorio">

                        <?php
                        echo $criticos;
                        ?>

                    </td>

                </tr>


                <tr>

                    <td>
                        Chamados Sem Técnico
                    </td>

                    <td class="numero-relatorio">

                        <?php
                        echo $semTecnico;
                        ?>

                    </td>

                </tr>

            </table>

        </div>



        <br>



        <!-- ==========================
             PRIORIDADES
        ========================== -->

        <div class="area">

            <h2>
                Chamados por Prioridade
            </h2>


            <table class="tabela-relatorio">

                <tr>

                    <th>
                        Prioridade
                    </th>

                    <th>
                        Quantidade
                    </th>

                </tr>


                <?php foreach (
                    $prioridades as $prioridade => $quantidade
                ): ?>

                    <tr>

                        <td>

                            <?php

                            echo htmlspecialchars(
                                $prioridade
                            );

                            ?>

                        </td>

                        <td class="numero-relatorio">

                            <?php
                            echo $quantidade;
                            ?>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </table>

        </div>



        <br>



        <!-- ==========================
             CATEGORIAS
        ========================== -->

        <div class="area">

            <h2>
                Chamados por Categoria
            </h2>


            <table class="tabela-relatorio">

                <tr>

                    <th>
                        Categoria
                    </th>

                    <th>
                        Quantidade
                    </th>

                </tr>


                <?php foreach (
                    $categorias as $categoria => $quantidade
                ): ?>

                    <tr>

                        <td>

                            <?php

                            echo htmlspecialchars(
                                $categoria
                            );

                            ?>

                        </td>

                        <td class="numero-relatorio">

                            <?php
                            echo $quantidade;
                            ?>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </table>

        </div>



        <br>



        <!-- ==========================
             TÉCNICOS
        ========================== -->

        <div class="area">

            <h2>
                Chamados por Técnico
            </h2>


            <table class="tabela-relatorio">

                <tr>

                    <th>
                        Técnico
                    </th>

                    <th>
                        Chamados
                    </th>

                </tr>


                <?php if (count($tecnicos) > 0): ?>


                    <?php foreach (
                        $tecnicos as $tecnico => $quantidade
                    ): ?>

                        <tr>

                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $tecnico
                                );

                                ?>

                            </td>

                            <td class="numero-relatorio">

                                <?php
                                echo $quantidade;
                                ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>


                <?php else: ?>


                    <tr>

                        <td colspan="2">

                            Nenhum chamado foi atribuído
                            a um técnico.

                        </td>

                    </tr>


                <?php endif; ?>

            </table>

        </div>



        <br>



        <!-- ==========================
             RECURSOS DO SISTEMA
        ========================== -->

        <div class="area">

            <h2>
                Recursos do Sistema
            </h2>


            <table class="tabela-relatorio">

                <tr>

                    <th>
                        Recurso
                    </th>

                    <th>
                        Quantidade
                    </th>

                </tr>


                <tr>

                    <td>
                        Equipamentos cadastrados
                    </td>

                    <td class="numero-relatorio">

                        <?php
                        echo count($equipamentos);
                        ?>

                    </td>

                </tr>


                <tr>

                    <td>
                        Usuários cadastrados
                    </td>

                    <td class="numero-relatorio">

                        <?php
                        echo count($usuarios);
                        ?>

                    </td>

                </tr>


                <tr>

                    <td>
                        Técnicos cadastrados
                    </td>

                    <td class="numero-relatorio">

                        <?php
                        echo $totalTecnicos;
                        ?>

                    </td>

                </tr>

            </table>

        </div>



        <br>



        <!-- ==========================
             OBSERVAÇÃO
        ========================== -->

        <div class="area">

            <h2>
                Observação
            </h2>


            <p>

                Este relatório apresenta informações
                registradas no sistema TechSupport,
                permitindo acompanhar os chamados,
                prioridades, categorias e técnicos
                responsáveis pelo atendimento.

            </p>

        </div>


    </div>

</div>


</body>

</html>