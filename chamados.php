<?php

require_once __DIR__ . "/bootstrap.php";

if (!isset($_SESSION["usuario"])) {

    db_commit();

    header("Location: login.php");

    exit;
}


/* =====================================================
   CARREGAR CHAMADOS
===================================================== */

$chamados = [];

if (db_tabela_existe("chamados")) {

    $chamados = db_ler("chamados");

    if (!is_array($chamados)) {

        $chamados = [];
    }
}


/* =====================================================
   FILTROS
===================================================== */

$busca = isset($_GET["busca"])
    ? $_GET["busca"]
    : "";

$statusFiltro = isset($_GET["status"])
    ? $_GET["status"]
    : "";

$prioridadeFiltro = isset($_GET["prioridade"])
    ? $_GET["prioridade"]
    : "";

$categoriaFiltro = isset($_GET["categoria"])
    ? $_GET["categoria"]
    : "";


/* =====================================================
   FILTRAR CHAMADOS
===================================================== */

$chamadosFiltrados = [];

foreach ($chamados as $chamado) {


    /* =================================================
       USUÁRIO
    ================================================= */

    if ($_SESSION["tipo"] == "Usuário") {

        if (
            !isset($chamado["usuario"]) ||
            $chamado["usuario"] != $_SESSION["usuario"]
        ) {

            continue;
        }
    }


    /* =================================================
       TÉCNICO
    ================================================= */

    if ($_SESSION["tipo"] == "Técnico") {

        $tecnico = "";

        if (isset($chamado["tecnico"])) {

            $tecnico = $chamado["tecnico"];
        }

        if ($tecnico !== "" && $tecnico != $_SESSION["usuario"]) {

            continue;
        }
    }


    /* =================================================
       BUSCA
    ================================================= */

    if ($busca != "") {

        $titulo = isset($chamado["titulo"])
            ? $chamado["titulo"]
            : "";

        $descricao = isset($chamado["descricao"])
            ? $chamado["descricao"]
            : "";

        $usuario = isset($chamado["usuario"])
            ? $chamado["usuario"]
            : "";


        if (
            stripos($titulo, $busca) === false &&
            stripos($descricao, $busca) === false &&
            stripos($usuario, $busca) === false
        ) {

            continue;
        }
    }


    /* =================================================
       FILTRO DE STATUS
    ================================================= */

    if ($statusFiltro != "") {

        $status = isset($chamado["status"])
            ? $chamado["status"]
            : "Aberto";


        if ($status != $statusFiltro) {

            continue;
        }
    }


    /* =================================================
       FILTRO DE PRIORIDADE
    ================================================= */

    if ($prioridadeFiltro != "") {

        $prioridade = isset($chamado["prioridade"])
            ? $chamado["prioridade"]
            : "";


        if ($prioridade != $prioridadeFiltro) {

            continue;
        }
    }


    /* =================================================
       FILTRO DE CATEGORIA
    ================================================= */

    if ($categoriaFiltro != "") {

        $categoria = isset($chamado["categoria"])
            ? $chamado["categoria"]
            : "Não informada";


        if ($categoria != $categoriaFiltro) {

            continue;
        }
    }


    $chamadosFiltrados[] = $chamado;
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
        Chamados - TechSupport
    </title>

    <link
        rel="stylesheet"
        href="css/style.css"
    >


    <!-- =================================================
         CORREÇÃO DO CABEÇALHO
    ================================================= -->

    <style>

        .cabecalho-chamados {

            width: 100%;

            margin-bottom: 28px;

        }


        .cabecalho-chamados h1 {

            color: #0f172a;

            font-size: 30px;

            font-weight: 700;

            margin: 0 0 6px 0;

        }


        .cabecalho-chamados .descricao {

            color: #64748b;

            font-size: 14px;

            margin: 0 0 20px 0;

        }


        .botao-novo-chamado {

            display: inline-block;

            width: auto;

            background: #2563eb;

            color: white;

            border: none;

            border-radius: 8px;

            padding: 12px 20px;

            font-size: 14px;

            font-weight: bold;

            text-decoration: none;

            cursor: pointer;

            margin: 0;

            position: relative;

            z-index: 10;

            box-sizing: border-box;

            box-shadow:
                0 2px 5px
                rgba(37, 99, 235, 0.20);

        }


        .botao-novo-chamado:hover {

            background: #1d4ed8;

            color: white;

            transform: translateY(-2px);

            box-shadow:
                0 5px 12px
                rgba(37, 99, 235, 0.25);

        }

    </style>

</head>


<body>


<!-- =====================================================
     TOPO
===================================================== -->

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


<!-- =====================================================
     SISTEMA
===================================================== -->

<div class="sistema">


    <!-- =================================================
         MENU
    ================================================= -->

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


        <?php

        if ($_SESSION["tipo"] == "Técnico") {

        ?>

            <a href="meus_chamados.php">

                Meus Chamados

            </a>

        <?php

        }

        ?>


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


    <!-- =================================================
         CONTEÚDO
    ================================================= -->

    <div class="conteudo">


        <!-- =================================================
             CABEÇALHO
        ================================================= -->

        <div class="cabecalho-chamados">


            <h1>

                Chamados

            </h1>


            <p class="descricao">

                <?php

                if (
                    $_SESSION["tipo"] == "Técnico"
                ) {

                    echo "Chamados atribuídos a você.";

                }

                elseif (
                    $_SESSION["tipo"] == "Usuário"
                ) {

                    echo "Seus chamados registrados no sistema.";

                }

                else {

                    echo "Todos os chamados registrados no sistema.";

                }

                ?>

            </p>


            <!-- BOTÃO -->

            <a
                href="novo_chamado.php"
                class="botao-novo-chamado"
            >

                + Novo Chamado

            </a>


        </div>


        <!-- =================================================
             FILTROS
        ================================================= -->

        <div class="area">


            <form method="GET">


                <div class="filtros">


                    <!-- BUSCA -->

                    <input
                        type="text"
                        name="busca"
                        placeholder="Pesquisar chamado..."
                        value="<?php

                        echo htmlspecialchars(
                            $busca
                        );

                        ?>"
                    >


                    <!-- STATUS -->

                    <select name="status">


                        <option value="">

                            Todos os status

                        </option>


                        <option
                            value="Aberto"

                            <?php

                            if (
                                $statusFiltro ==
                                "Aberto"
                            ) {

                                echo "selected";
                            }

                            ?>
                        >

                            Aberto

                        </option>


                        <option
                            value="Em andamento"

                            <?php

                            if (
                                $statusFiltro ==
                                "Em andamento"
                            ) {

                                echo "selected";
                            }

                            ?>
                        >

                            Em andamento

                        </option>


                        <option
                            value="Encerrado"

                            <?php

                            if (
                                $statusFiltro ==
                                "Encerrado"
                            ) {

                                echo "selected";
                            }

                            ?>
                        >

                            Encerrado

                        </option>


                    </select>


                    <!-- PRIORIDADE -->

                    <select name="prioridade">


                        <option value="">

                            Todas as prioridades

                        </option>


                        <option
                            value="Baixa"

                            <?php

                            if (
                                $prioridadeFiltro ==
                                "Baixa"
                            ) {

                                echo "selected";
                            }

                            ?>
                        >

                            Baixa

                        </option>


                        <option
                            value="Média"

                            <?php

                            if (
                                $prioridadeFiltro ==
                                "Média"
                            ) {

                                echo "selected";
                            }

                            ?>
                        >

                            Média

                        </option>


                        <option
                            value="Alta"

                            <?php

                            if (
                                $prioridadeFiltro ==
                                "Alta"
                            ) {

                                echo "selected";
                            }

                            ?>
                        >

                            Alta

                        </option>


                        <option
                            value="Crítica"

                            <?php

                            if (
                                $prioridadeFiltro ==
                                "Crítica"
                            ) {

                                echo "selected";
                            }

                            ?>
                        >

                            Crítica

                        </option>


                    </select>


                    <!-- CATEGORIA -->

                    <select name="categoria">


                        <option value="">

                            Todas as categorias

                        </option>


                        <option
                            value="Hardware"

                            <?php

                            if (
                                $categoriaFiltro ==
                                "Hardware"
                            ) {

                                echo "selected";
                            }

                            ?>
                        >

                            Hardware

                        </option>


                        <option
                            value="Software"

                            <?php

                            if (
                                $categoriaFiltro ==
                                "Software"
                            ) {

                                echo "selected";
                            }

                            ?>
                        >

                            Software

                        </option>


                        <option
                            value="Rede/Internet"

                            <?php

                            if (
                                $categoriaFiltro ==
                                "Rede/Internet"
                            ) {

                                echo "selected";
                            }

                            ?>
                        >

                            Rede/Internet

                        </option>


                        <option
                            value="Acesso"

                            <?php

                            if (
                                $categoriaFiltro ==
                                "Acesso"
                            ) {

                                echo "selected";
                            }

                            ?>
                        >

                            Acesso

                        </option>


                        <option
                            value="Impressora"

                            <?php

                            if (
                                $categoriaFiltro ==
                                "Impressora"
                            ) {

                                echo "selected";
                            }

                            ?>
                        >

                            Impressora

                        </option>


                        <option
                            value="E-mail"

                            <?php

                            if (
                                $categoriaFiltro ==
                                "E-mail"
                            ) {

                                echo "selected";
                            }

                            ?>
                        >

                            E-mail

                        </option>


                        <option
                            value="Outros"

                            <?php

                            if (
                                $categoriaFiltro ==
                                "Outros"
                            ) {

                                echo "selected";
                            }

                            ?>
                        >

                            Outros

                        </option>


                    </select>


                    <!-- FILTRAR -->

                    <button
                        type="submit"
                    >

                        Filtrar

                    </button>


                </div>


            </form>


        </div>


        <br>


        <!-- =================================================
             TABELA
        ================================================= -->

        <div class="area">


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

                        Categoria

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


                <?php

                if (
                    count($chamadosFiltrados)
                    > 0
                ) {

                ?>


                    <?php

                    foreach (
                        $chamadosFiltrados
                        as $chamado
                    ) {

                    ?>


                        <?php


                        /* CATEGORIA */

                        $categoria =
                            "Não informada";


                        if (
                            isset(
                                $chamado["categoria"]
                            ) &&
                            $chamado["categoria"]
                            != ""
                        ) {

                            $categoria =
                                $chamado["categoria"];
                        }


                        /* TÉCNICO */

                        $tecnico =
                            "Não atribuído";


                        if (
                            isset(
                                $chamado["tecnico"]
                            ) &&
                            $chamado["tecnico"]
                            != ""
                        ) {

                            $tecnico =
                                $chamado["tecnico"];
                        }


                        /* STATUS */

                        $status =
                            "Aberto";


                        if (
                            isset(
                                $chamado["status"]
                            )
                        ) {

                            $status =
                                $chamado["status"];
                        }


                        /* PRIORIDADE */

                        $classePrioridade =
                            strtolower(
                                $chamado["prioridade"]
                            );


                        $classePrioridade =
                            str_replace(
                                "í",
                                "i",
                                $classePrioridade
                            );


                        $classePrioridade =
                            str_replace(
                                "é",
                                "e",
                                $classePrioridade
                            );


                        /* STATUS */

                        $classeStatus = "";


                        if (
                            $status ==
                            "Aberto"
                        ) {

                            $classeStatus =
                                "status-aberto";

                        }

                        elseif (
                            $status ==
                            "Em andamento"
                        ) {

                            $classeStatus =
                                "status-andamento";

                        }

                        elseif (
                            $status ==
                            "Encerrado"
                        ) {

                            $classeStatus =
                                "status-encerrado";
                        }

                        ?>


                        <tr>


                            <!-- ID -->

                            <td>

                                <?php

                                echo $chamado["id"];

                                ?>

                            </td>


                            <!-- TÍTULO -->

                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $chamado["titulo"]
                                );

                                ?>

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


                            <!-- TÉCNICO -->

                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $tecnico
                                );

                                ?>

                            </td>


                            <!-- PRIORIDADE -->

                            <td>


                                <span
                                    class="
                                        prioridade
                                        prioridade-<?php

                                        echo $classePrioridade;

                                        ?>
                                    "
                                >

                                    <?php

                                    echo htmlspecialchars(
                                        $chamado["prioridade"]
                                    );

                                    ?>

                                </span>


                            </td>


                            <!-- STATUS -->

                            <td>


                                <span
                                    class="
                                        status
                                        <?php

                                        echo $classeStatus;

                                        ?>
                                    "
                                >

                                    <?php

                                    echo htmlspecialchars(
                                        $status
                                    );

                                    ?>

                                </span>


                            </td>


                            <!-- AÇÕES -->

                            <td>


                                <a
                                    href="chamado.php?id=<?php

                                    echo $chamado["id"];

                                    ?>"
                                >

                                    Visualizar

                                </a>


                                <?php

                                if (
                                    $_SESSION["tipo"]
                                    ==
                                    "Administrador"
                                ) {

                                ?>

                                    |

                                    <a
                                        href="editar_chamado.php?id=<?php

                                        echo $chamado["id"];

                                        ?>"
                                    >

                                        Editar

                                    </a>

                                <?php

                                }

                                elseif (
                                    $_SESSION["tipo"]
                                    ==
                                    "Técnico"
                                ) {

                                ?>

                                    |

                                    <a
                                        href="editar_chamado.php?id=<?php

                                        echo $chamado["id"];

                                        ?>"
                                    >

                                        Atualizar

                                    </a>

                                <?php

                                }


                                if (
                                    $_SESSION["tipo"]
                                    ==
                                    "Administrador"
                                ) {

                                ?>

                                    |

                                    <form method="POST" action="excluir_chamado.php" style="display:inline" onsubmit="return confirm('Confirma a exclusão?');">
                                        <?php csrf_campo(); ?>
                                        <input type="hidden" name="id" value="<?php echo (int) $chamado["id"]; ?>">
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


                <?php

                }

                else {

                ?>


                    <tr>

                        <td
                            colspan="8"
                        >

                            Nenhum chamado
                            encontrado.

                        </td>

                    </tr>


                <?php

                }

                ?>


            </table>


        </div>


    </div>

</div>


</body>

</html>