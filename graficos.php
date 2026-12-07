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

$chamadosVisualizados = [];

foreach ($chamados as $chamado) {

    /*
       Usuário vê somente os próprios chamados
    */

    if ($_SESSION["tipo"] == "Usuário") {

        if (
            isset($chamado["usuario"]) &&
            $chamado["usuario"] == $_SESSION["usuario"]
        ) {

            $chamadosVisualizados[] = $chamado;

        }

    } else {

        /*
           Administrador e Técnico
           podem visualizar todos os chamados
        */

        if (pode_ver_chamado($chamado, $_SESSION)) $chamadosVisualizados[] = $chamado;

    }
}


/* ==========================
   INDICADORES
========================== */

$totalChamados = count($chamadosVisualizados);

$abertos = 0;
$andamento = 0;
$encerrados = 0;
$criticos = 0;
$semTecnico = 0;


/* ==========================
   STATUS
========================== */

$statusAberto = 0;
$statusAndamento = 0;
$statusEncerrado = 0;


/* ==========================
   PRIORIDADE
========================== */

$prioridadeBaixa = 0;
$prioridadeMedia = 0;
$prioridadeAlta = 0;
$prioridadeCritica = 0;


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
   CONTAGEM
========================== */

foreach ($chamadosVisualizados as $chamado) {


    /* ==========================
       STATUS
    ========================== */

    $status = "Aberto";

    if (isset($chamado["status"])) {
        $status = $chamado["status"];
    }


    if ($status == "Aberto") {

        $abertos++;
        $statusAberto++;

    }


    if ($status == "Em andamento") {

        $andamento++;
        $statusAndamento++;

    }


    if ($status == "Encerrado") {

        $encerrados++;
        $statusEncerrado++;

    }


    /* ==========================
       PRIORIDADE
    ========================== */

    $prioridade = "";

    if (isset($chamado["prioridade"])) {
        $prioridade = $chamado["prioridade"];
    }


    if ($prioridade == "Baixa") {
        $prioridadeBaixa++;
    }


    if ($prioridade == "Média") {
        $prioridadeMedia++;
    }


    if ($prioridade == "Alta") {
        $prioridadeAlta++;
    }


    if ($prioridade == "Crítica") {

        $prioridadeCritica++;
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

    $tecnico = "Sem técnico";

    if (
        isset($chamado["tecnico"]) &&
        $chamado["tecnico"] != ""
    ) {

        $tecnico = $chamado["tecnico"];

    } else {

        $semTecnico++;

    }


    if (isset($tecnicos[$tecnico])) {

        $tecnicos[$tecnico]++;

    } else {

        $tecnicos[$tecnico] = 1;

    }

}


/* ==========================
   DADOS DOS GRÁFICOS
========================== */

$nomesTecnicos = array_keys($tecnicos);

$quantidadeTecnicos = array_values($tecnicos);


$nomesCategorias = array_keys($categorias);

$quantidadeCategorias = array_values($categorias);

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
        Gráficos - TechSupport
    </title>

    <link
        rel="stylesheet"
        href="css/style.css"
    >


    <!-- Chart.js -->

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


    <style>

        /* ==========================
           ÁREA DOS GRÁFICOS
        ========================== */

        .graficos-grid {

            display: grid;

            grid-template-columns:
                repeat(2, minmax(0, 1fr));

            gap: 24px;

            margin-top: 20px;

        }


        .grafico-area {

            background: white;

            border-radius: 12px;

            padding: 24px;

            box-shadow:
                0 4px 15px rgba(0, 0, 0, 0.08);

            min-width: 0;

        }


        .grafico-area h2 {

            margin-top: 0;

            margin-bottom: 20px;

        }


        .grafico-container {

            position: relative;

            width: 100%;

            height: 320px;

        }


        /* ==========================
           RESPONSIVO
        ========================== */

        @media (max-width: 900px) {

            .graficos-grid {

                grid-template-columns: 1fr;

            }

        }


        @media (max-width: 600px) {

            .grafico-area {

                padding: 15px;

            }

            .grafico-container {

                height: 280px;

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

        <div class="cabecalho-pagina">

            <div>

                <h1>
                    Gráficos e Indicadores
                </h1>


                <p class="descricao">

                    Visualização dos chamados
                    do sistema.

                </p>

            </div>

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



        <!-- ==========================
             GRÁFICOS
        ========================== -->

        <div class="graficos-grid">


            <!-- STATUS -->

            <div class="grafico-area">

                <h2>
                    Chamados por Status
                </h2>

                <div class="grafico-container">

                    <canvas
                        id="graficoStatus"
                    ></canvas>

                </div>

            </div>



            <!-- PRIORIDADE -->

            <div class="grafico-area">

                <h2>
                    Chamados por Prioridade
                </h2>

                <div class="grafico-container">

                    <canvas
                        id="graficoPrioridade"
                    ></canvas>

                </div>

            </div>



            <!-- CATEGORIA -->

            <div class="grafico-area">

                <h2>
                    Chamados por Categoria
                </h2>

                <div class="grafico-container">

                    <canvas
                        id="graficoCategoria"
                    ></canvas>

                </div>

            </div>



            <!-- TÉCNICOS -->

            <div class="grafico-area">

                <h2>
                    Chamados por Técnico
                </h2>

                <div class="grafico-container">

                    <canvas
                        id="graficoTecnico"
                    ></canvas>

                </div>

            </div>


        </div>


    </div>

</div>



<script>

/* ==========================
   DADOS DO PHP
========================== */

const statusDados = [

    <?php echo $statusAberto; ?>,
    <?php echo $statusAndamento; ?>,
    <?php echo $statusEncerrado; ?>

];


const prioridadeDados = [

    <?php echo $prioridadeBaixa; ?>,
    <?php echo $prioridadeMedia; ?>,
    <?php echo $prioridadeAlta; ?>,
    <?php echo $prioridadeCritica; ?>

];


const categoriasNomes =
    <?php echo json_encode($nomesCategorias, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;


const categoriasDados =
    <?php echo json_encode($quantidadeCategorias, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;


const tecnicosNomes =
    <?php echo json_encode($nomesTecnicos, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;


const tecnicosDados =
    <?php echo json_encode($quantidadeTecnicos, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;



/* ==========================
   GRÁFICO DE STATUS
========================== */

new Chart(

    document.getElementById(
        "graficoStatus"
    ),

    {

        type: "bar",

        data: {

            labels: [

                "Abertos",
                "Em andamento",
                "Encerrados"

            ],

            datasets: [

                {

                    label:
                        "Quantidade de chamados",

                    data:
                        statusDados

                }

            ]

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            scales: {

                y: {

                    beginAtZero: true,

                    ticks: {

                        stepSize: 1

                    }

                }

            }

        }

    }

);



/* ==========================
   GRÁFICO DE PRIORIDADE
========================== */

new Chart(

    document.getElementById(
        "graficoPrioridade"
    ),

    {

        type: "bar",

        data: {

            labels: [

                "Baixa",
                "Média",
                "Alta",
                "Crítica"

            ],

            datasets: [

                {

                    label:
                        "Quantidade de chamados",

                    data:
                        prioridadeDados

                }

            ]

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            scales: {

                y: {

                    beginAtZero: true,

                    ticks: {

                        stepSize: 1

                    }

                }

            }

        }

    }

);



/* ==========================
   GRÁFICO DE CATEGORIA
========================== */

new Chart(

    document.getElementById(
        "graficoCategoria"
    ),

    {

        type: "bar",

        data: {

            labels:
                categoriasNomes,

            datasets: [

                {

                    label:
                        "Quantidade de chamados",

                    data:
                        categoriasDados

                }

            ]

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            scales: {

                y: {

                    beginAtZero: true,

                    ticks: {

                        stepSize: 1

                    }

                }

            }

        }

    }

);



/* ==========================
   GRÁFICO DE TÉCNICOS
========================== */

new Chart(

    document.getElementById(
        "graficoTecnico"
    ),

    {

        type: "bar",

        data: {

            labels:
                tecnicosNomes,

            datasets: [

                {

                    label:
                        "Chamados atribuídos",

                    data:
                        tecnicosDados

                }

            ]

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            scales: {

                y: {

                    beginAtZero: true,

                    ticks: {

                        stepSize: 1

                    }

                }

            }

        }

    }

);

</script>


</body>

</html>