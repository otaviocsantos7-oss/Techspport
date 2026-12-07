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

if ($_SESSION["tipo"] != "Administrador") {

    db_commit();

    header("Location: painel.php");
    exit;
}


/* =========================
   VERIFICAR ID
========================= */

if (!isset($_GET["id"])) {

    db_commit();

    header("Location: usuarios.php");
    exit;
}

$id = (int) $_GET["id"];


/* =========================
   CARREGAR USUÁRIOS
========================= */

$usuarios = [];

if (db_tabela_existe("usuarios")) {

    $usuarios = db_ler("usuarios");
}

if (!is_array($usuarios)) {
    $usuarios = [];
}


/* =========================
   PROCURAR USUÁRIO
========================= */

$usuarioEncontrado = null;

foreach ($usuarios as $usuario) {

    if ($usuario["id"] == $id) {

        $usuarioEncontrado = $usuario;

        break;
    }
}


/* =========================
   VERIFICAR USUÁRIO
========================= */

if ($usuarioEncontrado == null) {

    echo "Usuário não encontrado.";

    exit;
}

?>

<!DOCTYPE html>

<html lang="pt-br">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>TechSupport - Usuário</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>


<!-- TOPO -->

<div class="topo">

    <div class="logo">
        TechSupport
    </div>

    <div class="usuario">

        Olá, <?php echo htmlspecialchars($_SESSION["usuario"]); ?>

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

        <a href="usuarios.php">
            Usuários
        </a>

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
                    Detalhes do Usuário
                </h1>

                <p class="descricao">

                    Informações do usuário cadastrado.

                </p>

            </div>


            <a
                href="usuarios.php"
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
                        echo $usuarioEncontrado["id"];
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
                            $usuarioEncontrado["nome"]
                        );
                        ?>

                    </td>

                </tr>


                <tr>

                    <th>
                        E-mail
                    </th>

                    <td>

                        <?php
                        echo htmlspecialchars(
                            $usuarioEncontrado["email"]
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
                            $usuarioEncontrado["tipo"]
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
                            $usuarioEncontrado["status"]
                        );
                        ?>

                    </td>

                </tr>


            </table>


            <br>


            <!-- BOTÃO EDITAR -->

            <a
                href="editar_usuario.php?id=<?php echo $usuarioEncontrado["id"]; ?>"
                class="botao"
            >

                Editar Usuário

            </a>


        </div>


    </div>

</div>

</body>

</html>