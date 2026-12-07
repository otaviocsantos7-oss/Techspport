<?php

require_once __DIR__ . "/bootstrap.php";

if (!isset($_SESSION["usuario"])) {
    db_commit();
    header("Location: login.php");
    exit;
}

/* Usuário comum não pode editar chamados */
if ($_SESSION["tipo"] == "Usuário") {
    db_commit();
    header("Location: painel.php");
    exit;
}

/* ==========================
   PEGAR ID DO CHAMADO
========================== */

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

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
   ENCONTRAR CHAMADO
========================== */

$indice = -1;
$chamado = null;

foreach ($chamados as $i => $item) {

    if (
        isset($item["id"]) &&
        $item["id"] == $id
    ) {

        $indice = $i;
        $chamado = $item;

        break;
    }
}

/* Chamado não encontrado */

if ($indice == -1) {

    echo "Chamado não encontrado.";
    exit;
}

/* ==========================
   VERIFICAR PERMISSÃO
========================== */

/*
    Administrador:
    Pode editar qualquer chamado.

    Técnico:
    Pode editar chamados que estejam:
    - atribuídos a ele
    - ou sem técnico atribuído
*/

if ($_SESSION["tipo"] == "Técnico") {

    $tecnicoChamado = "";

    if (isset($chamado["tecnico"])) {
        $tecnicoChamado = $chamado["tecnico"];
    }

    /*
        Se já existe outro técnico,
        não permite editar.
    */

    if (
        $tecnicoChamado != "" &&
        $tecnicoChamado != $_SESSION["usuario"]
    ) {

        echo "Você não pode editar este chamado porque ele está atribuído a outro técnico.";
        exit;
    }
}

/* ==========================
   CARREGAR USUÁRIOS
========================== */

$usuarios = [];

if (db_tabela_existe("usuarios")) {

    $usuarios = db_ler("usuarios");

    if (!is_array($usuarios)) {
        $usuarios = [];
    }
}

/* ==========================
   LISTA DE TÉCNICOS
========================== */

$listaTecnicos = [];

foreach ($usuarios as $usuario) {

    if (
        isset($usuario["tipo"]) &&
        $usuario["tipo"] == "Técnico" &&
        isset($usuario["status"]) &&
        $usuario["status"] == "Ativo"
    ) {

        $listaTecnicos[] = $usuario;
    }
}

/* ==========================
   DADOS ATUAIS
========================== */

$tecnicoAtual = "";

if (isset($chamado["tecnico"])) {
    $tecnicoAtual = $chamado["tecnico"];
}

$statusAtual = "Aberto";

if (isset($chamado["status"])) {
    $statusAtual = $chamado["status"];
}

/* ==========================
   SALVAR ALTERAÇÕES
========================== */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $novoStatus = $_POST["status"] ?? "Aberto";
    if (!in_array($novoStatus, ["Aberto", "Em andamento", "Encerrado"], true)) { http_response_code(400); exit("Status inválido."); }

    $tecnicoAnterior = $tecnicoAtual;

    /*
        Se for Técnico:
        ele assume automaticamente o chamado.

        Se for Administrador:
        pode escolher o técnico.
    */

    if ($_SESSION["tipo"] == "Técnico") {

        $novoTecnico = $_SESSION["usuario"];

    } else {

        $novoTecnico = $_POST["tecnico"] ?? "";
        if ($novoTecnico !== "" && !db_usuario_valido($novoTecnico, "Técnico")) { http_response_code(400); exit("Técnico inválido."); }
    }

    /* ==========================
       HISTÓRICO
    ========================== */

    $historico = [];

    if (db_tabela_existe("historico")) {

        $historico = db_ler("historico");

        if (!is_array($historico)) {
            $historico = [];
        }
    }

    /* ==========================
       ALTERAÇÃO DO STATUS
    ========================== */

    $statusAnterior = $chamados[$indice]["status"] ?? "Aberto";

    if ($statusAnterior != $novoStatus) {

        $historico[] = [

            "id" => db_proximo_id($historico),

            "chamado_id" => $id,

            "usuario" => $_SESSION["usuario"],

            "acao" =>
                "Status alterado de "
                . $statusAnterior
                . " para "
                . $novoStatus,

            "status" => $novoStatus,

            "data" => date("d/m/Y H:i:s")
        ];
    }

    /* ==========================
       ALTERAÇÃO DO TÉCNICO
    ========================== */

    if ($tecnicoAnterior != $novoTecnico) {

        if (
            $tecnicoAnterior == "" &&
            $novoTecnico != ""
        ) {

            $acao =
                "Chamado atribuído ao técnico "
                . $novoTecnico;

        } elseif (
            $tecnicoAnterior != "" &&
            $novoTecnico == ""
        ) {

            $acao =
                "Técnico "
                . $tecnicoAnterior
                . " removido do chamado";

        } else {

            $acao =
                "Técnico alterado de "
                . $tecnicoAnterior
                . " para "
                . $novoTecnico;
        }

        $historico[] = [

            "id" => db_proximo_id($historico),

            "chamado_id" => $id,

            "usuario" => $_SESSION["usuario"],

            "acao" => $acao,

            "status" => $novoStatus,

            "data" => date("d/m/Y H:i:s")
        ];
    }

    /* ==========================
       SALVAR CHAMADO
    ========================== */

    $chamados[$indice]["status"] = $novoStatus;

    $chamados[$indice]["tecnico"] = $novoTecnico;

    db_salvar("chamados", $chamados);

    /* ==========================
       SALVAR HISTÓRICO
    ========================== */

    db_salvar("historico", $historico);

    /* ==========================
       VOLTAR PARA O CHAMADO
    ========================== */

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

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Editar Chamado - TechSupport</title>

    <link
        rel="stylesheet"
        href="css/style.css"
    >

</head>

<body>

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

        <a href="testes.php">
            Testes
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
                    Editar Chamado
                </h1>

                <p class="descricao">
                    Atualize o status e o técnico responsável.
                </p>

            </div>

        </div>

        <div class="area">

            <form method="POST">
                <?php csrf_campo(); ?>

                <!-- TÍTULO -->

                <label>
                    Título
                </label>

                <input
                    type="text"
                    value="<?php
                    echo htmlspecialchars(
                        $chamado["titulo"]
                    );
                    ?>"
                    disabled
                >

                <!-- USUÁRIO -->

                <label>
                    Usuário
                </label>

                <input
                    type="text"
                    value="<?php
                    echo htmlspecialchars(
                        $chamado["usuario"]
                    );
                    ?>"
                    disabled
                >

                <!-- CATEGORIA -->

                <label>
                    Categoria
                </label>

                <input
                    type="text"
                    value="<?php

                    echo htmlspecialchars(
                        $chamado["categoria"] ?? "Não informada"
                    );

                    ?>"
                    disabled
                >

                <!-- PRIORIDADE -->

                <label>
                    Prioridade
                </label>

                <input
                    type="text"
                    value="<?php
                    echo htmlspecialchars(
                        $chamado["prioridade"] ?? "Baixa"
                    );
                    ?>"
                    disabled
                >

                <!-- TÉCNICO -->

                <label>
                    Técnico responsável
                </label>

                <?php if ($_SESSION["tipo"] == "Administrador"): ?>

                    <select name="tecnico">

                        <option value="">
                            Nenhum técnico
                        </option>

                        <?php foreach ($listaTecnicos as $tecnico): ?>

                            <option
                                value="<?php
                                echo htmlspecialchars(
                                    $tecnico["nome"]
                                );
                                ?>"
                                <?php

                                if (
                                    $tecnicoAtual ==
                                    $tecnico["nome"]
                                ) {

                                    echo "selected";
                                }

                                ?>
                            >

                                <?php

                                echo htmlspecialchars(
                                    $tecnico["nome"]
                                );

                                ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                <?php else: ?>

                    <input
                        type="text"
                        value="<?php
                        echo htmlspecialchars(
                            $_SESSION["usuario"]
                        );
                        ?>"
                        disabled
                    >

                    <p class="descricao">
                        Ao salvar, este chamado será atribuído automaticamente a você.
                    </p>

                <?php endif; ?>

                <!-- STATUS -->

                <label>
                    Status
                </label>

                <select name="status" required>

                    <option
                        value="Aberto"
                        <?php

                        if ($statusAtual == "Aberto") {
                            echo "selected";
                        }

                        ?>
                    >
                        Aberto
                    </option>

                    <option
                        value="Em andamento"
                        <?php

                        if ($statusAtual == "Em andamento") {
                            echo "selected";
                        }

                        ?>
                    >
                        Em andamento
                    </option>

                    <option
                        value="Encerrado"
                        <?php

                        if ($statusAtual == "Encerrado") {
                            echo "selected";
                        }

                        ?>
                    >
                        Encerrado
                    </option>

                </select>

                <!-- BOTÕES -->

                <div class="botoes-formulario">

                    <a
                        href="chamado.php?id=<?php echo $id; ?>"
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