<?php

require_once __DIR__ . "/bootstrap.php";

$erro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = strtolower(trim($_POST["email"] ?? ""));
    $senha = $_POST["senha"] ?? "";

    $usuarios = [];

    if (db_tabela_existe("usuarios")) {

        $usuarios = db_ler("usuarios");
    }

    if (!is_array($usuarios)) {

        $usuarios = [];
    }

    $loginCorreto = false;

    foreach ($usuarios as $usuario) {

        if ($usuario["email"] == $email) {

            if (password_verify($senha, $usuario["senha"])) {

                if ($usuario["status"] != "Ativo") {

                    $erro = "Este usuário está inativo.";

                    break;
                }

                session_regenerate_id(true);
                $_SESSION["id"] = $usuario["id"];
                $_SESSION["usuario"] = $usuario["nome"];

                $_SESSION["email"] = $usuario["email"];

                $_SESSION["tipo"] = $usuario["tipo"];

                $loginCorreto = true;

                break;
            }
        }
    }

    if ($loginCorreto) {

        db_commit();

        header("Location: painel.php");

        exit;
    }

    if ($erro == "") {

        $erro = "E-mail ou senha incorretos!";
    }
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TechSupport - Login</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body class="login-page">

    <div class="login-container">

        <div class="login-box">

            <h1>
                TechSupport
            </h1>

            <p class="subtitulo">
                Gestão de Chamados de TI
            </p>

            <?php if ($erro != "") { ?>

                <p class="erro-login">
                    <?php echo $erro; ?>
                </p>

            <?php } ?>

            <form method="POST">
                <?php csrf_campo(); ?>

                <label for="email">
                    E-mail
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Digite seu e-mail"
                    required
                >

                <label for="senha">
                    Senha
                </label>

                <input
                    type="password"
                    id="senha"
                    name="senha"
                    placeholder="Digite sua senha"
                    required
                >

                <button type="submit">
                    Entrar
                </button>

            </form>

            <p class="rodape">
                TechSupport - Sistema de suporte técnico
            </p>

        </div>

    </div>

</body>

</html>