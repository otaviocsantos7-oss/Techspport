<?php

require_once __DIR__ . "/bootstrap.php";

if (!isset($_SESSION["usuario"])) {

    db_commit();

    header("Location: login.php");

    exit;
}


/* ==========================================
   CARREGAR EQUIPAMENTOS
========================================== */

$equipamentos = [];

if (db_tabela_existe("equipamentos")) {

    $equipamentos = db_ler("equipamentos");
}

if (!is_array($equipamentos)) {

    $equipamentos = [];
}


/* ==========================================
   CONTADORES
========================================== */

$total = count($equipamentos);

$ativos = 0;

$manutencao = 0;

$inativos = 0;


foreach ($equipamentos as $equipamento) {

    $status = isset($equipamento["status"])
        ? $equipamento["status"]
        : "";

    if ($status == "Ativo") {

        $ativos++;

    } elseif (
        $status == "Em manutenção" ||
        $status == "Manutenção"
    ) {

        $manutencao++;

    } elseif ($status == "Inativo") {

        $inativos++;
    }
}

?>

<!DOCTYPE html>

<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>TechSupport - Equipamentos</title>

    <link
        rel="stylesheet"
        href="css/style.css"
    >

    <style>

        /* ==========================================
           CORREÇÃO DA PÁGINA DE EQUIPAMENTOS
        ========================================== */

        .cabecalho-equipamentos {

            width: 100%;

            margin-bottom: 28px;

        }

        .cabecalho-equipamentos h1 {

            margin-bottom: 6px;

        }

        .cabecalho-equipamentos .descricao {

            margin-bottom: 20px;

        }

        .botao-novo-equipamento {

            display: inline-block;

            background: #2563eb;

            color: white;

            padding: 12px 20px;

            border-radius: 8px;

            font-size: 14px;

            font-weight: bold;

            text-decoration: none;

            margin-top: 5px;

            margin-bottom: 0;

            position: relative;

            z-index: 5;

        }

        .botao-novo-equipamento:hover {

            background: #1d4ed8;

            color: white;

            transform: translateY(-2px);

        }


        /* ==========================================
           CARDS
        ========================================== */

        .cards-equipamentos {

            width: 100%;

            display: grid;

            grid-template-columns:
                repeat(4, minmax(0, 1fr));

            gap: 18px;

            margin-bottom: 28px;

        }

        .cards-equipamentos .card {

            min-width: 0;

        }


        /* ==========================================
           TABELA
        ========================================== */

        .tabela-equipamentos {

            width: 100%;

            overflow-x: auto;

        }

        .tabela-equipamentos table {

            width: 100%;

        }


        /* ==========================================
           AÇÕES
        ========================================== */

        .acoes-equipamento {

            white-space: nowrap;

        }

        .acoes-equipamento a {

            display: inline-block;

            margin: 2px;

        }


        /* ==========================================
           RESPONSIVO
        ========================================== */

        @media (max-width: 1000px) {

            .cards-equipamentos {

                grid-template-columns:
                    repeat(2, minmax(0, 1fr));

            }

        }


        @media (max-width: 600px) {

            .cards-equipamentos {

                grid-template-columns: 1fr;

            }

        }

    </style>

</head>


<body>


<!-- ==========================================
     TOPO
========================================== -->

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


<!-- ==========================================
     SISTEMA
========================================== -->

<div class="sistema">


    <!-- ==========================================
         MENU
    ========================================== -->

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


        <a href="graficos.php">

            Gráficos

        </a>


        <a href="relatorio.php">

            Relatório

        </a>


        <a href="equipamentos.php">

            Equipamentos

        </a>


        <?php

        if ($_SESSION["tipo"] == "Administrador") {

        ?>

            <a href="usuarios.php">

                Usuários

            </a>

        <?php

        }

        ?>


        <a href="sair.php">

            Sair

        </a>

    </div>


    <!-- ==========================================
         CONTEÚDO
    ========================================== -->

    <div class="conteudo">


        <!-- ==========================================
             CABEÇALHO
        ========================================== -->

        <div class="cabecalho-equipamentos">

            <h1>

                Equipamentos

            </h1>


            <p class="descricao">

                Gerencie os equipamentos cadastrados
                no sistema TechSupport.

            </p>


            <?php

            if (
                $_SESSION["tipo"] == "Administrador" ||
                $_SESSION["tipo"] == "Técnico"
            ) {

            ?>

                <a
                    href="novo_equipamento.php"
                    class="botao-novo-equipamento"
                >

                    + Novo Equipamento

                </a>

            <?php

            }

            ?>

        </div>


        <!-- ==========================================
             CARDS
        ========================================== -->

        <div class="cards-equipamentos">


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


            <!-- ATIVOS -->

            <div class="card">

                <h3>

                    Ativos

                </h3>

                <div class="numero">

                    <?php

                    echo $ativos;

                    ?>

                </div>

            </div>


            <!-- MANUTENÇÃO -->

            <div class="card">

                <h3>

                    Em Manutenção

                </h3>

                <div class="numero">

                    <?php

                    echo $manutencao;

                    ?>

                </div>

            </div>


            <!-- INATIVOS -->

            <div class="card">

                <h3>

                    Inativos

                </h3>

                <div class="numero">

                    <?php

                    echo $inativos;

                    ?>

                </div>

            </div>

        </div>


        <!-- ==========================================
             TABELA
        ========================================== -->

        <div class="area">

            <h2>

                Equipamentos Cadastrados

            </h2>


            <div class="tabela-equipamentos">

                <table>

                    <thead>

                        <tr>

                            <th>

                                ID

                            </th>


                            <th>

                                Nome

                            </th>


                            <th>

                                Tipo

                            </th>


                            <th>

                                Patrimônio

                            </th>


                            <th>

                                Setor

                            </th>


                            <th>

                                Status

                            </th>


                            <th>

                                Ação

                            </th>

                        </tr>

                    </thead>


                    <tbody>


                    <?php

                    if (count($equipamentos) == 0) {

                    ?>

                        <tr>

                            <td colspan="7">

                                Nenhum equipamento
                                cadastrado.

                            </td>

                        </tr>

                    <?php

                    }


                    foreach (
                        $equipamentos
                        as $equipamento
                    ) {

                    ?>

                        <tr>


                            <!-- ID -->

                            <td>

                                <?php

                                echo $equipamento["id"];

                                ?>

                            </td>


                            <!-- NOME -->

                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $equipamento["nome"]
                                );

                                ?>

                            </td>


                            <!-- TIPO -->

                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $equipamento["tipo"]
                                );

                                ?>

                            </td>


                            <!-- PATRIMÔNIO -->

                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $equipamento["patrimonio"]
                                );

                                ?>

                            </td>


                            <!-- SETOR -->

                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $equipamento["setor"]
                                );

                                ?>

                            </td>


                            <!-- STATUS -->

                            <td>

                                <?php

                                $status =
                                    isset(
                                        $equipamento["status"]
                                    )
                                    ?
                                    $equipamento["status"]
                                    :
                                    "";

                                if (
                                    $status ==
                                    "Ativo"
                                ) {

                                ?>

                                    <span
                                        class="status status-encerrado"
                                    >

                                        Ativo

                                    </span>

                                <?php

                                } elseif (
                                    $status ==
                                    "Em manutenção" ||
                                    $status ==
                                    "Manutenção"
                                ) {

                                ?>

                                    <span
                                        class="status"
                                        style="
                                            background:#fee2e2;
                                            color:#b91c1c;
                                        "
                                    >

                                        Manutenção

                                    </span>

                                <?php

                                } elseif (
                                    $status ==
                                    "Inativo"
                                ) {

                                ?>

                                    <span
                                        class="status"
                                        style="
                                            background:#e2e8f0;
                                            color:#475569;
                                        "
                                    >

                                        Inativo

                                    </span>

                                <?php

                                } else {

                                ?>

                                    <span
                                        class="status"
                                    >

                                        <?php

                                        echo htmlspecialchars(
                                            $status
                                        );

                                        ?>

                                    </span>

                                <?php

                                }

                                ?>

                            </td>


                            <!-- AÇÕES -->

                            <td
                                class="acoes-equipamento"
                            >

                                <a
                                    href="equipamento.php?id=<?php echo $equipamento["id"]; ?>"
                                    class="botao"
                                >

                                    Ver

                                </a>


                                <?php

                                if (
                                    $_SESSION["tipo"]
                                    ==
                                    "Administrador"
                                    ||
                                    $_SESSION["tipo"]
                                    ==
                                    "Técnico"
                                ) {

                                ?>

                                    <a
                                        href="editar_equipamento.php?id=<?php echo $equipamento["id"]; ?>"
                                        class="botao"
                                    >

                                        Editar

                                    </a>

                                <?php

                                }


                                if (
                                    $_SESSION["tipo"]
                                    ==
                                    "Administrador"
                                ) {

                                ?>

                                    <form method="POST" action="excluir_equipamento.php" style="display:inline" onsubmit="return confirm('Confirma a exclusão?');">
                                        <?php csrf_campo(); ?>
                                        <input type="hidden" name="id" value="<?php echo (int) $equipamento["id"]; ?>">
                                        <button type="submit" class="botao-cancelar">Excluir</button>
                                    </form>

                                <?php

                                }

                                ?>

                            </td>

                        </tr>

                    <?php

                    }

                    ?>

                    </tbody>

                </table>

            </div>

        </div>


    </div>

</div>


</body>

</html>