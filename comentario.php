<?php

require_once __DIR__ . "/bootstrap.php";

if (!isset($_SESSION["usuario"])) {
    db_commit();
    header("Location: login.php");
    exit;
}


/* =========================
   PEGAR ID DO CHAMADO
========================= */

$id = (int) ($_GET["id"] ?? 0);

if (!$id) {
    db_commit();
    header("Location: chamados.php");
    exit;
}


/* =========================
   CARREGAR CHAMADOS
========================= */

$chamados = [];

if (db_tabela_existe("chamados")) {

    $chamados = db_ler("chamados");
}

if (!is_array($chamados)) {
    $chamados = [];
}


/* =========================
   ENCONTRAR CHAMADO
========================= */

$chamado = null;

foreach ($chamados as $item) {

    if ($item["id"] == $id) {

        $chamado = $item;

        break;
    }
}


if (!$chamado) {

    echo "Chamado não encontrado.";

    exit;
}


/* =========================
   USUÁRIO SÓ PODE COMENTAR
   NO PRÓPRIO CHAMADO
========================= */

if (
    $_SESSION["tipo"] == "Usuário" &&
    $chamado["usuario"] != $_SESSION["usuario"]
) {

    echo "Você não tem permissão para comentar neste chamado.";

    exit;
}


if ($_SESSION["tipo"] === "Técnico" && !empty($chamado["tecnico"]) && $chamado["tecnico"] !== $_SESSION["usuario"]) { http_response_code(403); exit("Sem permissão para comentar neste chamado."); }

/* =========================
   SALVAR COMENTÁRIO
========================= */

if ($_SERVER["REQUEST_METHOD"] == "POST") {


    $texto = trim($_POST["comentario"]);


    if ($texto != "") {


        $comentarios = [];


        if (db_tabela_existe("comentarios")) {

            $comentarios = db_ler("comentarios");
        }


        if (!is_array($comentarios)) {
            $comentarios = [];
        }


        /* =========================
           GERAR ID
        ========================= */

        $comentarioId = 1;


        if (count($comentarios) > 0) {

            $ultimo = end($comentarios);

            $comentarioId = $ultimo["id"] + 1;
        }


        /* =========================
           CRIAR COMENTÁRIO
        ========================= */

        $novoComentario = [

            "id" => $comentarioId,

            "chamado_id" => $id,

            "usuario" => $_SESSION["usuario"],

            "comentario" => $texto,

            "data" => date("d/m/Y H:i:s")

        ];


        $comentarios[] = $novoComentario;


        /* =========================
           SALVAR
        ========================= */

        db_salvar("comentarios", $comentarios);


        /* =========================
           HISTÓRICO
        ========================= */

        $historico = [];


        if (db_tabela_existe("historico")) {

            $historico = db_ler("historico");
        }


        if (!is_array($historico)) {
            $historico = [];
        }


        $historico[] = [

            "id" => db_proximo_id($historico),

            "chamado_id" => $id,

            "usuario" => $_SESSION["usuario"],

            "acao" => "Comentário adicionado",

            "status" =>
                $chamado["status"] ?? "Aberto",

            "data" => date("d/m/Y H:i:s")

        ];


        db_salvar("historico", $historico);

    }


    /* =========================
       VOLTAR AO CHAMADO
    ========================= */

    db_commit();

    header("Location: chamado.php?id=" . $id
    );

    exit;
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
    TechSupport - Comentário
</title>

<link
    rel="stylesheet"
    href="css/style.css"
>

</head>

<body>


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


        <a href="equipamentos.php">

            Equipamentos

        </a>


        <?php

        if (
            $_SESSION["tipo"] ==
            "Administrador"
        ) {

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


    <!-- CONTEÚDO -->

    <div class="conteudo">


        <div class="cabecalho-pagina">


            <div>


                <h1>

                    Adicionar Comentário

                </h1>


                <p class="descricao">

                    Chamado #<?php

                    echo $chamado["id"];

                    ?>

                </p>


            </div>


        </div>


        <div class="area">


            <h2>

                <?php

                echo htmlspecialchars(
                    $chamado["titulo"]
                );

                ?>

            </h2>


            <br>


            <form method="POST">
                <?php csrf_campo(); ?>


                <label>

                    Comentário

                </label>


                <textarea

                    name="comentario"

                    placeholder="Digite seu comentário..."

                    required

                ></textarea>


                <div
                    class="botoes-formulario"
                >


                    <a

                        href="chamado.php?id=<?php echo $id; ?>"

                        class="botao-cancelar"

                    >

                        Cancelar

                    </a>


                    <button
                        type="submit"
                    >

                        Adicionar Comentário

                    </button>


                </div>


            </form>


        </div>


    </div>


</div>

</body>

</html>