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

$posicao = -1;

foreach ($usuarios as $chave => $usuario) {

    if ($usuario["id"] == $id) {

        $usuarioEncontrado = $usuario;

        $posicao = $chave;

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


/* =========================
   SALVAR ALTERAÇÕES
========================= */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = trim($_POST["nome"] ?? "");

    $email = strtolower(trim($_POST["email"] ?? ""));

    $tipo = $_POST["tipo"] ?? "";

    $status = $_POST["status"] ?? "";
    if (!$nome || !filter_var($email, FILTER_VALIDATE_EMAIL) || !in_array($tipo, ["Administrador", "Técnico", "Usuário"], true) || !in_array($status, ["Ativo", "Inativo"], true) || (!empty($_POST["senha"]) && strlen($_POST["senha"]) < 8)) { http_response_code(400); exit("Dados de usuário inválidos."); }
    foreach ($usuarios as $u) { if ($u["id"] != $id && (strcasecmp($u["email"], $email) === 0 || strcasecmp($u["nome"], $nome) === 0)) { http_response_code(400); exit("Nome ou e-mail já cadastrado."); } }
    if ($usuarioEncontrado["email"] === $_SESSION["email"] && ($tipo !== "Administrador" || $status !== "Ativo")) { http_response_code(400); exit("Não é possível desativar ou rebaixar a própria conta de administrador."); }


    /* ALTERAR SENHA */

    if (
        isset($_POST["senha"]) &&
        $_POST["senha"] != ""
    ) {

        $senha = password_hash(
            $_POST["senha"],
            PASSWORD_DEFAULT
        );

        $usuarios[$posicao]["senha"] = $senha;
    }


    $usuarios[$posicao]["nome"] = $nome;

    $usuarios[$posicao]["email"] = $email;

    $usuarios[$posicao]["tipo"] = $tipo;

    $usuarios[$posicao]["status"] = $status;


    db_salvar("usuarios", $usuarios);
    db_renomear_usuario($usuarioEncontrado["nome"], $nome);


    /*
       Se o administrador estiver
       editando a própria conta,
       atualiza o nome e o e-mail
       da sessão.
    */

    if (
        $_SESSION["email"] ==
        $usuarioEncontrado["email"]
    ) {

        $_SESSION["usuario"] = $nome;

        $_SESSION["email"] = $email;

        $_SESSION["tipo"] = $tipo;
    }


    db_commit();


    header("Location: usuario.php?id=" . $id
    );

    exit;
}

?>

<!DOCTYPE html>

<html lang="pt-br">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>TechSupport - Editar Usuário</title>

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


        <div class="cabecalho-pagina">

            <div>

                <h1>
                    Editar Usuário
                </h1>

                <p class="descricao">

                    Altere as informações do usuário.

                </p>

            </div>

        </div>


        <!-- FORMULÁRIO -->

        <div class="area">

            <form method="POST">
                <?php csrf_campo(); ?>


                <label>
                    Nome
                </label>

                <input
                    type="text"
                    name="nome"
                    value="<?php echo htmlspecialchars($usuarioEncontrado["nome"]); ?>"
                    required
                >


                <label>
                    E-mail
                </label>

                <input
                    type="email"
                    name="email"
                    value="<?php echo htmlspecialchars($usuarioEncontrado["email"]); ?>"
                    required
                >


                <label>
                    Nova senha
                </label>

                <input
                    type="password"
                    name="senha"
                    placeholder="Deixe vazio para manter a senha atual"
                >


                <label>
                    Tipo de usuário
                </label>

                <select name="tipo" required>

                    <option
                        value="Administrador"
                        <?php

                        if (
                            $usuarioEncontrado["tipo"]
                            == "Administrador"
                        ) {

                            echo "selected";
                        }

                        ?>
                    >
                        Administrador
                    </option>


                    <option
                        value="Técnico"
                        <?php

                        if (
                            $usuarioEncontrado["tipo"]
                            == "Técnico"
                        ) {

                            echo "selected";
                        }

                        ?>
                    >
                        Técnico
                    </option>


                    <option
                        value="Usuário"
                        <?php

                        if (
                            $usuarioEncontrado["tipo"]
                            == "Usuário"
                        ) {

                            echo "selected";
                        }

                        ?>
                    >
                        Usuário
                    </option>

                </select>


                <label>
                    Status
                </label>

                <select name="status" required>

                    <option
                        value="Ativo"
                        <?php

                        if (
                            $usuarioEncontrado["status"]
                            == "Ativo"
                        ) {

                            echo "selected";
                        }

                        ?>
                    >
                        Ativo
                    </option>


                    <option
                        value="Inativo"
                        <?php

                        if (
                            $usuarioEncontrado["status"]
                            == "Inativo"
                        ) {

                            echo "selected";
                        }

                        ?>
                    >
                        Inativo
                    </option>

                </select>


                <div class="botoes-formulario">

                    <a
                        href="usuario.php?id=<?php echo $id; ?>"
                        class="botao-cancelar"
                    >
                        Cancelar
                    </a>


                    <button type="submit">
                        Salvar Alterações
                    </button>

                </div>


            </form>

        </div>


    </div>

</div>

</body>

</html>