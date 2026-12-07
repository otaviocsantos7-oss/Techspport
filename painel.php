<?php

require_once __DIR__ . "/bootstrap.php";

if (!isset($_SESSION["usuario"])) {
    db_commit();
    header("Location: login.php");
    exit;
}

/* ==========================
   CARREGAR ARQUIVOS
========================== */

$chamados = [];
$equipamentos = [];
$usuarios = [];

if (db_tabela_existe("chamados")) {

    $chamados = db_ler("chamados");

    if (!is_array($chamados)) {
        $chamados = [];
    }
}

if (db_tabela_existe("equipamentos")) {

    $equipamentos = db_ler("equipamentos");

    if (!is_array($equipamentos)) {
        $equipamentos = [];
    }
}

if (db_tabela_existe("usuarios")) {

    $usuarios = db_ler("usuarios");

    if (!is_array($usuarios)) {
        $usuarios = [];
    }
}

/* ==========================
   DEFINIR CHAMADOS EXIBIDOS
========================== */

$chamadosExibidos = $chamados;

/*
    Usuário comum:
    mostra apenas seus próprios chamados.
*/

if ($_SESSION["tipo"] == "Usuário") {

    $chamadosExibidos = array_filter(
        $chamados,
        function ($chamado) {

            return isset($chamado["usuario"]) &&
                   $chamado["usuario"] ==
                   $_SESSION["usuario"];
        }
    );
}


/*
    Técnico:
    mostra apenas chamados atribuídos
    ao técnico que está logado.
*/

if ($_SESSION["tipo"] == "Técnico") {

    $chamadosExibidos = array_filter(
        $chamados,
        function ($chamado) {

            return isset($chamado["tecnico"]) &&
                   $chamado["tecnico"] ==
                   $_SESSION["usuario"];
        }
    );
}


/* ==========================
   CONTADORES
========================== */

$totalChamados = count(
    $chamadosExibidos
);

$abertos = 0;

$andamento = 0;

$encerrados = 0;

$criticos = 0;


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
   PERCORRER CHAMADOS
========================== */

foreach (
    $chamadosExibidos as $chamado
) {

    /* STATUS */

    if (isset($chamado["status"])) {

        if (
            $chamado["status"] ==
            "Aberto"
        ) {

            $abertos++;
        }

        if (
            $chamado["status"] ==
            "Em andamento"
        ) {

            $andamento++;
        }

        if (
            $chamado["status"] ==
            "Encerrado"
        ) {

            $encerrados++;
        }
    }


    /* PRIORIDADE */

    if (isset($chamado["prioridade"])) {

        if (
            isset(
                $prioridades[
                    $chamado["prioridade"]
                ]
            )
        ) {

            $prioridades[
                $chamado["prioridade"]
            ]++;
        }


        if (
            $chamado["prioridade"] ==
            "Crítica"
        ) {

            $criticos++;
        }
    }


    /* CATEGORIA */

    if (isset($chamado["categoria"])) {

        if (
            isset(
                $categorias[
                    $chamado["categoria"]
                ]
            )
        ) {

            $categorias[
                $chamado["categoria"]
            ]++;
        }
    }
}


/* ==========================
   CHAMADOS RECENTES
========================== */

$chamadosRecentes =
    array_reverse(
        $chamadosExibidos
    );

$chamadosRecentes =
    array_slice(
        $chamadosRecentes,
        0,
        5
    );

?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <title>
        Painel - TechSupport
    </title>

    <link
        rel="stylesheet"
        href="css/style.css"
    >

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


        <?php if (
            $_SESSION["tipo"] ==
            "Técnico"
        ): ?>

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


        <?php if (
            $_SESSION["tipo"] ==
            "Administrador"
        ): ?>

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

        <h1>
            Painel
        </h1>


        <p class="descricao">

            <?php

            if (
                $_SESSION["tipo"] ==
                "Administrador"
            ) {

                echo
                "Visão geral do sistema TechSupport.";

            } elseif (
                $_SESSION["tipo"] ==
                "Técnico"
            ) {

                echo
                "Visão geral dos chamados atribuídos a você.";

            } else {

                echo
                "Visão geral dos seus chamados.";

            }

            ?>

        </p>


        <!-- ==========================
             CARDS
        ========================== -->

        <div class="cards">


            <div class="card">

                <h3>

                    <?php

                    if (
                        $_SESSION["tipo"] ==
                        "Administrador"
                    ) {

                        echo
                        "Total de Chamados";

                    } elseif (
                        $_SESSION["tipo"] ==
                        "Técnico"
                    ) {

                        echo
                        "Meus Chamados";

                    } else {

                        echo
                        "Meus Chamados";

                    }

                    ?>

                </h3>


                <div class="numero">

                    <?php
                    echo $totalChamados;
                    ?>

                </div>

            </div>


            <div class="card">

                <h3>
                    Chamados Abertos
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
                    Chamados Críticos
                </h3>

                <div class="numero">

                    <?php
                    echo $criticos;
                    ?>

                </div>

            </div>


            <?php if (
                $_SESSION["tipo"] !=
                "Técnico"
            ): ?>

                <div class="card">

                    <h3>
                        Equipamentos
                    </h3>

                    <div class="numero">

                        <?php
                        echo count(
                            $equipamentos
                        );
                        ?>

                    </div>

                </div>

            <?php endif; ?>


            <?php if (
                $_SESSION["tipo"] ==
                "Administrador"
            ): ?>

                <div class="card">

                    <h3>
                        Usuários
                    </h3>

                    <div class="numero">

                        <?php
                        echo count(
                            $usuarios
                        );
                        ?>

                    </div>

                </div>

            <?php endif; ?>


        </div>


        <!-- ==========================
             PRIORIDADES
        ========================== -->

        <div class="area">

            <h2>
                Chamados por Prioridade
            </h2>


            <table>

                <tr>

                    <th>
                        Prioridade
                    </th>

                    <th>
                        Quantidade
                    </th>

                </tr>


                <?php foreach (
                    $prioridades
                    as $prioridade =>
                    $quantidade
                ): ?>

                    <tr>

                        <td>

                            <?php

                            echo htmlspecialchars(
                                $prioridade
                            );

                            ?>

                        </td>


                        <td>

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


            <table>

                <tr>

                    <th>
                        Categoria
                    </th>

                    <th>
                        Quantidade
                    </th>

                </tr>


                <?php foreach (
                    $categorias
                    as $categoria =>
                    $quantidade
                ): ?>

                    <tr>

                        <td>

                            <?php

                            echo htmlspecialchars(
                                $categoria
                            );

                            ?>

                        </td>


                        <td>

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
             CHAMADOS RECENTES
        ========================== -->

        <div class="area">

            <h2>
                Chamados Recentes
            </h2>


            <table>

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
                        Técnico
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


                <?php if (
                    count(
                        $chamadosRecentes
                    ) > 0
                ): ?>


                    <?php foreach (
                        $chamadosRecentes
                        as $chamado
                    ): ?>

                        <tr>


                            <td>

                                <?php

                                echo
                                $chamado["id"];

                                ?>

                            </td>


                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $chamado["titulo"]
                                );

                                ?>

                            </td>


                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $chamado["usuario"]
                                );

                                ?>

                            </td>


                            <td>

                                <?php

                                if (
                                    isset(
                                        $chamado[
                                            "tecnico"
                                        ]
                                    ) &&
                                    $chamado[
                                        "tecnico"
                                    ] != ""
                                ) {

                                    echo htmlspecialchars(
                                        $chamado[
                                            "tecnico"
                                        ]
                                    );

                                } else {

                                    echo
                                    "Não atribuído";

                                }

                                ?>

                            </td>


                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $chamado[
                                        "prioridade"
                                    ]
                                );

                                ?>

                            </td>


                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $chamado[
                                        "status"
                                    ]
                                );

                                ?>

                            </td>


                            <td>

                                <a
                                    href="chamado.php?id=<?php echo $chamado["id"]; ?>"
                                >

                                    Visualizar

                                </a>

                            </td>


                        </tr>

                    <?php endforeach; ?>


                <?php else: ?>


                    <tr>

                        <td colspan="7">

                            Nenhum chamado
                            encontrado.

                        </td>

                    </tr>


                <?php endif; ?>


            </table>

        </div>

    </div>

</div>

</body>

</html>