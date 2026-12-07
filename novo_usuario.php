<?php

require_once __DIR__ . "/bootstrap.php";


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
   PRIMEIRO USUÁRIO
========================= */

$primeiroUsuario = false;


/* =========================
   VERIFICAR LOGIN
========================= */

if (!$primeiroUsuario) {

    if (!isset($_SESSION["usuario"])) {

        db_commit();

        header("Location: login.php");

        exit;
    }


    /* =========================
       VERIFICAR ADMINISTRADOR
    ========================= */

    if ($_SESSION["tipo"] != "Administrador") {

        db_commit();

        header("Location: painel.php");

        exit;
    }
}


/* =========================
   SALVAR USUÁRIO
========================= */

if ($_SERVER["REQUEST_METHOD"] == "POST") {


    $nome = trim($_POST["nome"] ?? "");

    $email = strtolower(trim($_POST["email"] ?? ""));

    $senha = $_POST["senha"] ?? "";

    $tipo = $_POST["tipo"] ?? "";


    /* =========================
       VERIFICAR E-MAIL
    ========================= */

    $emailExiste = false;

    foreach ($usuarios as $usuario) {

        if ($usuario["email"] == $email) {

            $emailExiste = true;

            break;
        }
    }


    if (!$nome || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($senha) < 8 || !in_array($tipo, ["Administrador", "Técnico", "Usuário"], true)) {
        $erro = "Informe nome, e-mail válido, senha de no mínimo 8 caracteres e perfil válido.";
    } elseif ($emailExiste || in_array($nome, array_column($usuarios, "nome"), true)) {

        $erro = "Este e-mail ou nome já está cadastrado.";

    } else {


        /* =========================
           GERAR ID
        ========================= */

        $id = 1;

        if (count($usuarios) > 0) {

            $ultimoUsuario =
                end($usuarios);

            $id =
                $ultimoUsuario["id"] + 1;
        }


        /* =========================
           CRIAR USUÁRIO
        ========================= */

        $novoUsuario = [

            "id" => $id,

            "nome" => $nome,

            "email" => $email,

            "senha" => password_hash(
                $senha,
                PASSWORD_DEFAULT
            ),

            "tipo" => $tipo,

            "status" => "Ativo"

        ];


        $usuarios[] = $novoUsuario;


        /* =========================
           SALVAR NO MYSQL
        ========================= */

        db_salvar("usuarios", $usuarios);


        /* =========================
           REDIRECIONAR
        ========================= */

        if ($primeiroUsuario) {

            db_commit();

            header("Location: login.php");

        } else {

            db_commit();

            header("Location: usuarios.php");
        }

        exit;
    }
}

?>

<!DOCTYPE html>

<html lang="pt-br">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>TechSupport - Novo Usuário</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>


<?php if (!$primeiroUsuario) { ?>


<!-- TOPO -->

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

<?php } else { ?>


<div class="login-container">


<?php } ?>


        <div
            class="<?php echo $primeiroUsuario ? 'login-box' : 'area'; ?>"
        >


            <h1>
                Novo Usuário
            </h1>


            <p class="descricao">

                Cadastre um novo usuário no sistema.

            </p>


            <?php if (isset($erro)) { ?>

                <p
                    style="
                    color:red;
                    margin-bottom:20px;
                    "
                >

                    <?php echo $erro; ?>

                </p>

            <?php } ?>


            <form method="POST">
                <?php csrf_campo(); ?>


                <label>
                    Nome
                </label>

                <input
                    type="text"
                    name="nome"
                    placeholder="Digite o nome"
                    required
                >


                <label>
                    E-mail
                </label>

                <input
                    type="email"
                    name="email"
                    placeholder="Digite o e-mail"
                    required
                >


                <label>
                    Senha
                </label>

                <input
                    type="password"
                    name="senha"
                    placeholder="Digite a senha"
                    required
                >


                <label>
                    Tipo de usuário
                </label>

                <select
                    name="tipo"
                    required
                >

                    <option value="Usuário">
                        Usuário
                    </option>

                    <option value="Técnico">
                        Técnico
                    </option>

                    <option value="Administrador">
                        Administrador
                    </option>

                </select>


                <div
                    class="botoes-formulario"
                >


                    <?php if (!$primeiroUsuario) { ?>

                        <a
                            href="usuarios.php"
                            class="botao-cancelar"
                        >
                            Cancelar
                        </a>

                    <?php } ?>


                    <button type="submit">

                        Cadastrar Usuário

                    </button>


                </div>


            </form>


        </div>


<?php if (!$primeiroUsuario) { ?>

    </div>

</div>

<?php } else { ?>

</div>

<?php } ?>


</body>

</html>