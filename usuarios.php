<?php

require_once __DIR__ . "/bootstrap.php";

if (!isset($_SESSION["usuario"])) {

    db_commit();

    header("Location: login.php");

    exit;
}


/* ==========================================
   SOMENTE ADMINISTRADOR
========================================== */

if ($_SESSION["tipo"] != "Administrador") {

    db_commit();

    header("Location: painel.php");

    exit;
}


/* ==========================================
   CARREGAR USUÁRIOS
========================================== */

$usuarios = [];

if (db_tabela_existe("usuarios")) {

    $usuarios = db_ler("usuarios");
}

if (!is_array($usuarios)) {

    $usuarios = [];
}


/* ==========================================
   CONTADORES
========================================== */

$totalUsuarios = count($usuarios);

$administradores = 0;

$tecnicos = 0;

$usuariosComuns = 0;

$ativos = 0;


foreach ($usuarios as $usuario) {

    $tipo = isset($usuario["tipo"])
        ? $usuario["tipo"]
        : "";

    $status = isset($usuario["status"])
        ? $usuario["status"]
        : "";


    if ($tipo == "Administrador") {

        $administradores++;

    } elseif ($tipo == "Técnico") {

        $tecnicos++;

    } elseif ($tipo == "Usuário") {

        $usuariosComuns++;
    }


    if ($status == "Ativo") {

        $ativos++;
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

    <title>
        TechSupport - Usuários
    </title>

    <link
        rel="stylesheet"
        href="css/style.css"
    >


    <!-- ==========================================
         CORREÇÃO DOS BOTÕES E CABEÇALHO
    ========================================== -->

    <style>

        .cabecalho-usuarios {

            width: 100%;

            margin-bottom: 28px;

        }


        .cabecalho-usuarios h1 {

            color: #0f172a;

            font-size: 30px;

            font-weight: 700;

            margin: 0 0 6px 0;

        }


        .cabecalho-usuarios .descricao {

            color: #64748b;

            font-size: 14px;

            margin: 0 0 20px 0;

        }


        .botao-novo-usuario {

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


        .botao-novo-usuario:hover {

            background: #1d4ed8;

            color: white;

            transform: translateY(-2px);

            box-shadow:
                0 5px 12px
                rgba(37, 99, 235, 0.25);

        }


        /* ==========================================
           CARDS
        ========================================== */

        .cards-usuarios {

            width: 100%;

            display: grid;

            grid-template-columns:
                repeat(4, minmax(0, 1fr));

            gap: 18px;

            margin-bottom: 28px;

        }


        .cards-usuarios .card {

            min-width: 0;

        }


        /* ==========================================
           TABELA
        ========================================== */

        .tabela-usuarios {

            width: 100%;

            overflow-x: auto;

        }


        .tabela-usuarios table {

            width: 100%;

        }


        .acoes-usuario {

            white-space: nowrap;

        }


        .acoes-usuario a {

            display: inline-block;

            margin: 2px;

        }


        /* ==========================================
           RESPONSIVO
        ========================================== */

        @media (max-width: 1000px) {

            .cards-usuarios {

                grid-template-columns:
                    repeat(2, minmax(0, 1fr));

            }

        }


        @media (max-width: 600px) {

            .cards-usuarios {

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


        <a href="usuarios.php">

            Usuários

        </a>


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

        <div class="cabecalho-usuarios">


            <h1>

                Usuários

            </h1>


            <p class="descricao">

                Gerencie os usuários cadastrados
                no sistema TechSupport.

            </p>


            <!-- BOTÃO NOVO USUÁRIO -->

            <a
                href="novo_usuario.php"
                class="botao-novo-usuario"
            >

                + Novo Usuário

            </a>


        </div>


        <!-- ==========================================
             CARDS
        ========================================== -->

        <div class="cards-usuarios">


            <!-- TOTAL -->

            <div class="card">

                <h3>

                    Total

                </h3>

                <div class="numero">

                    <?php

                    echo $totalUsuarios;

                    ?>

                </div>

            </div>


            <!-- ADMINISTRADORES -->

            <div class="card">

                <h3>

                    Administradores

                </h3>

                <div class="numero">

                    <?php

                    echo $administradores;

                    ?>

                </div>

            </div>


            <!-- TÉCNICOS -->

            <div class="card">

                <h3>

                    Técnicos

                </h3>

                <div class="numero">

                    <?php

                    echo $tecnicos;

                    ?>

                </div>

            </div>


            <!-- USUÁRIOS -->

            <div class="card">

                <h3>

                    Usuários

                </h3>

                <div class="numero">

                    <?php

                    echo $usuariosComuns;

                    ?>

                </div>

            </div>


        </div>


        <!-- ==========================================
             TABELA
        ========================================== -->

        <div class="area">


            <h2>

                Usuários Cadastrados

            </h2>


            <div class="tabela-usuarios">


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

                                E-mail

                            </th>


                            <th>

                                Tipo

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

                    if (
                        count($usuarios) == 0
                    ) {

                    ?>

                        <tr>

                            <td colspan="6">

                                Nenhum usuário
                                cadastrado.

                            </td>

                        </tr>

                    <?php

                    }


                    foreach (
                        $usuarios
                        as $usuario
                    ) {

                    ?>

                        <tr>


                            <!-- ID -->

                            <td>

                                <?php

                                echo $usuario["id"];

                                ?>

                            </td>


                            <!-- NOME -->

                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $usuario["nome"]
                                );

                                ?>

                            </td>


                            <!-- E-MAIL -->

                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $usuario["email"]
                                );

                                ?>

                            </td>


                            <!-- TIPO -->

                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $usuario["tipo"]
                                );

                                ?>

                            </td>


                            <!-- STATUS -->

                            <td>


                                <?php

                                $status =
                                    isset(
                                        $usuario["status"]
                                    )
                                    ?
                                    $usuario["status"]
                                    :
                                    "Ativo";


                                if (
                                    $status == "Ativo"
                                ) {

                                ?>

                                    <span
                                        class="
                                            status
                                            status-encerrado
                                        "
                                    >

                                        Ativo

                                    </span>

                                <?php

                                } else {

                                ?>

                                    <span
                                        class="status"
                                        style="
                                            background:#fee2e2;
                                            color:#b91c1c;
                                        "
                                    >

                                        Inativo

                                    </span>

                                <?php

                                }

                                ?>

                            </td>


                            <!-- AÇÕES -->

                            <td
                                class="acoes-usuario"
                            >


                                <a
                                    href="usuario.php?id=<?php

                                    echo $usuario["id"];

                                    ?>"
                                    class="botao"
                                >

                                    Ver

                                </a>


                                <a
                                    href="editar_usuario.php?id=<?php

                                    echo $usuario["id"];

                                    ?>"
                                    class="botao"
                                >

                                    Editar

                                </a>


                                <?php

                                /*
                                 * Não permite excluir
                                 * a própria conta.
                                 */

                                if (
                                    $usuario["email"]
                                    !=
                                    $_SESSION["email"]
                                ) {

                                ?>

                                    <form method="POST" action="excluir_usuario.php" style="display:inline" onsubmit="return confirm('Confirma a exclusão?');">
                                        <?php csrf_campo(); ?>
                                        <input type="hidden" name="id" value="<?php echo (int) $usuario["id"]; ?>">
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