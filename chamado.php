<?php

require_once __DIR__ . "/bootstrap.php";

if (!isset($_SESSION["usuario"])) {
    db_commit();
    header("Location: login.php");
    exit;
}


/* =====================================================
   PEGAR ID
===================================================== */

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;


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
   ENCONTRAR CHAMADO
===================================================== */

$chamado = null;

foreach ($chamados as $item) {

    if (
        isset($item["id"]) &&
        $item["id"] == $id
    ) {

        $chamado = $item;

        break;
    }
}


/* =====================================================
   VERIFICAR SE EXISTE
===================================================== */

if ($chamado == null) {

    echo "Chamado não encontrado.";
    exit;
}


/* =====================================================
   VERIFICAR PERMISSÃO
===================================================== */

/*
    Usuário comum:
    somente os próprios chamados.
*/

if ($_SESSION["tipo"] == "Usuário") {

    if (
        !isset($chamado["usuario"]) ||
        $chamado["usuario"] != $_SESSION["usuario"]
    ) {

        echo "Você não tem permissão para visualizar este chamado.";
        exit;
    }
}


/*
    Técnico:

    Pode visualizar:
    - chamados atribuídos a ele
    - chamados sem técnico

    Não pode visualizar chamados
    atribuídos a outro técnico.
*/

if ($_SESSION["tipo"] == "Técnico") {

    $tecnicoChamado = "";

    if (isset($chamado["tecnico"])) {
        $tecnicoChamado = $chamado["tecnico"];
    }

    if (
        $tecnicoChamado != "" &&
        $tecnicoChamado != $_SESSION["usuario"]
    ) {

        echo "Este chamado está atribuído a outro técnico.";
        exit;
    }
}


/* =====================================================
   DADOS DO CHAMADO
===================================================== */

$categoria = "Não informada";

if (
    isset($chamado["categoria"]) &&
    $chamado["categoria"] != ""
) {

    $categoria =
        $chamado["categoria"];
}


$tecnico = "Nenhum técnico atribuído";

if (
    isset($chamado["tecnico"]) &&
    $chamado["tecnico"] != ""
) {

    $tecnico =
        $chamado["tecnico"];
}


$equipamento = "Nenhum equipamento";

if (
    isset($chamado["equipamento"]) &&
    $chamado["equipamento"] != ""
) {

    $equipamento =
        $chamado["equipamento"];
}


$status = "Aberto";

if (isset($chamado["status"])) {

    $status =
        $chamado["status"];
}


$prioridade = "Baixa";

if (isset($chamado["prioridade"])) {

    $prioridade =
        $chamado["prioridade"];
}


/* =====================================================
   CLASSE DO STATUS
===================================================== */

$classeStatus = "";

if ($status == "Aberto") {

    $classeStatus = "status-aberto";
}

elseif ($status == "Em andamento") {

    $classeStatus = "status-andamento";
}

elseif ($status == "Encerrado") {

    $classeStatus = "status-encerrado";
}


/* =====================================================
   CLASSE DA PRIORIDADE
===================================================== */

$classePrioridade = "";

if ($prioridade == "Baixa") {

    $classePrioridade = "prioridade-baixa";
}

elseif ($prioridade == "Média") {

    $classePrioridade = "prioridade-media";
}

elseif ($prioridade == "Alta") {

    $classePrioridade = "prioridade-alta";
}

elseif ($prioridade == "Crítica") {

    $classePrioridade = "prioridade-critica";
}


/* =====================================================
   CARREGAR COMENTÁRIOS
===================================================== */

$comentarios = [];

if (db_tabela_existe("comentarios")) {

    $comentarios = db_ler("comentarios");

    if (!is_array($comentarios)) {
        $comentarios = [];
    }
}


/* =====================================================
   FILTRAR COMENTÁRIOS
===================================================== */

$comentariosChamado = [];

foreach ($comentarios as $comentario) {

    if (
        isset($comentario["chamado_id"]) &&
        $comentario["chamado_id"] == $id
    ) {

        $comentariosChamado[] =
            $comentario;
    }
}


/* =====================================================
   CARREGAR HISTÓRICO
===================================================== */

$historico = [];

if (db_tabela_existe("historico")) {

    $historico = db_ler("historico");

    if (!is_array($historico)) {
        $historico = [];
    }
}


/* =====================================================
   FILTRAR HISTÓRICO
===================================================== */

$historicoChamado = [];

foreach ($historico as $item) {

    if (
        isset($item["chamado_id"]) &&
        $item["chamado_id"] == $id
    ) {

        $historicoChamado[] =
            $item;
    }
}


/* =====================================================
   INVERTER HISTÓRICO
===================================================== */

$historicoChamado =
    array_reverse(
        $historicoChamado
    );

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
        Chamado #<?php echo $id; ?> - TechSupport
    </title>

    <link
        rel="stylesheet"
        href="css/style.css"
    >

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
    ================================================== -->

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


        <a href="sair.php">
            Sair
        </a>

    </div>


    <!-- =================================================
         CONTEÚDO
    ================================================== -->

    <div class="conteudo">


        <!-- =================================================
             CABEÇALHO
        ================================================== -->

        <div class="cabecalho-pagina">

            <div>

                <h1>

                    Chamado
                    #<?php echo $id; ?>

                </h1>

                <p class="descricao">

                    Detalhes e acompanhamento do chamado.

                </p>

            </div>


            <!-- BOTÃO DE EDIÇÃO -->

            <?php

            /*
                Administrador:
                pode editar qualquer chamado.

                Técnico:
                pode editar o chamado atribuído
                a ele ou um chamado sem técnico.
            */

            if (
                $_SESSION["tipo"] ==
                "Administrador"
            ):

            ?>

                <a
                    href="editar_chamado.php?id=<?php echo $id; ?>"
                    class="botao"
                >
                    Editar Chamado
                </a>


            <?php

            elseif (
                $_SESSION["tipo"] ==
                "Técnico" &&
                (
                    $tecnico ==
                    $_SESSION["usuario"] ||
                    $tecnico ==
                    "Nenhum técnico atribuído"
                )
            ):

            ?>

                <a
                    href="editar_chamado.php?id=<?php echo $id; ?>"
                    class="botao"
                >
                    Atualizar Chamado
                </a>

            <?php endif; ?>


        </div>


        <!-- =================================================
             RESUMO DO CHAMADO
        ================================================== -->

        <div class="cards">


            <div class="card">

                <h3>
                    Status
                </h3>

                <span
                    class="status <?php
                    echo $classeStatus;
                    ?>"
                >

                    <?php
                    echo htmlspecialchars(
                        $status
                    );
                    ?>

                </span>

            </div>


            <div class="card">

                <h3>
                    Prioridade
                </h3>

                <span
                    class="prioridade <?php
                    echo $classePrioridade;
                    ?>"
                >

                    <?php
                    echo htmlspecialchars(
                        $prioridade
                    );
                    ?>

                </span>

            </div>


            <div class="card">

                <h3>
                    Técnico
                </h3>

                <div class="numero"
                     style="
                        font-size:18px;
                        line-height:1.3;
                     "
                >

                    <?php

                    echo htmlspecialchars(
                        $tecnico
                    );

                    ?>

                </div>

            </div>


            <div class="card">

                <h3>
                    Categoria
                </h3>

                <div class="numero"
                     style="
                        font-size:18px;
                        line-height:1.3;
                     "
                >

                    <?php

                    echo htmlspecialchars(
                        $categoria
                    );

                    ?>

                </div>

            </div>


        </div>


        <!-- =================================================
             INFORMAÇÕES
        ================================================== -->

        <div class="area">

            <h2>
                Informações do Chamado
            </h2>


            <div class="detalhes-chamado">


                <div class="detalhe">

                    <strong>
                        ID
                    </strong>

                    <span>
                        #<?php echo $id; ?>
                    </span>

                </div>


                <div class="detalhe">

                    <strong>
                        Título
                    </strong>

                    <span>

                        <?php

                        echo htmlspecialchars(
                            $chamado["titulo"]
                        );

                        ?>

                    </span>

                </div>


                <div class="detalhe">

                    <strong>
                        Usuário
                    </strong>

                    <span>

                        <?php

                        echo htmlspecialchars(
                            $chamado["usuario"]
                        );

                        ?>

                    </span>

                </div>


                <div class="detalhe">

                    <strong>
                        Equipamento
                    </strong>

                    <span>

                        <?php

                        echo htmlspecialchars(
                            $equipamento
                        );

                        ?>

                    </span>

                </div>


                <div class="detalhe">

                    <strong>
                        Categoria
                    </strong>

                    <span>

                        <?php

                        echo htmlspecialchars(
                            $categoria
                        );

                        ?>

                    </span>

                </div>


                <div class="detalhe">

                    <strong>
                        Técnico responsável
                    </strong>

                    <span>

                        <?php

                        echo htmlspecialchars(
                            $tecnico
                        );

                        ?>

                    </span>

                </div>


            </div>

        </div>


        <!-- =================================================
             DESCRIÇÃO
        ================================================== -->

        <div class="area">

            <h2>
                Descrição do Chamado
            </h2>


            <div
                style="
                    background:#f8fafc;
                    border:1px solid #e2e8f0;
                    border-radius:9px;
                    padding:20px;
                    line-height:1.7;
                    color:#475569;
                "
            >

                <?php

                echo nl2br(
                    htmlspecialchars(
                        $chamado["descricao"]
                    )
                );

                ?>

            </div>

        </div>


        <!-- =================================================
             COMENTÁRIOS
        ================================================== -->

        <div class="area">


            <div
                class="cabecalho-pagina"
            >

                <div>

                    <h2>
                        Comentários
                    </h2>

                    <p class="descricao">
                        Comunicação relacionada ao chamado.
                    </p>

                </div>


                <a
                    href="comentario.php?id=<?php echo $id; ?>"
                    class="botao"
                >
                    + Adicionar Comentário
                </a>

            </div>


            <?php if (
                count(
                    $comentariosChamado
                ) > 0
            ): ?>


                <?php foreach (
                    $comentariosChamado
                    as $comentario
                ): ?>


                    <div class="comentario">

                        <strong>

                            <?php

                            echo htmlspecialchars(
                                $comentario["usuario"]
                            );

                            ?>

                        </strong>


                        <span
                            style="
                                color:#64748b;
                                font-size:13px;
                                margin-left:10px;
                            "
                        >

                            <?php

                            echo htmlspecialchars(
                                $comentario["data"]
                            );

                            ?>

                        </span>


                        <p>

                            <?php

                            echo nl2br(
                                htmlspecialchars(
                                    $comentario["comentario"]
                                )
                            );

                            ?>

                        </p>

                    </div>


                <?php endforeach; ?>


            <?php else: ?>


                <div
                    style="
                        text-align:center;
                        padding:30px;
                        background:#f8fafc;
                        border-radius:9px;
                        color:#64748b;
                    "
                >

                    💬

                    <p
                        style="
                            margin-top:10px;
                        "
                    >
                        Nenhum comentário registrado.
                    </p>

                </div>


            <?php endif; ?>


        </div>


        <!-- =================================================
             HISTÓRICO
        ================================================== -->

        <div class="area">

            <h2>
                Histórico do Chamado
            </h2>


            <?php if (
                count(
                    $historicoChamado
                ) > 0
            ): ?>


                <div class="historico">


                    <?php foreach (
                        $historicoChamado
                        as $item
                    ): ?>


                        <div class="historico-item">


                            <strong>

                                <?php

                                echo isset(
                                    $item["acao"]
                                )
                                    ? htmlspecialchars(
                                        $item["acao"]
                                    )
                                    : "-";

                                ?>

                            </strong>


                            <small>

                                <?php

                                echo isset(
                                    $item["data"]
                                )
                                    ? htmlspecialchars(
                                        $item["data"]
                                    )
                                    : "-";

                                ?>

                                &nbsp; • &nbsp;

                                <?php

                                echo isset(
                                    $item["usuario"]
                                )
                                    ? htmlspecialchars(
                                        $item["usuario"]
                                    )
                                    : "-";

                                ?>


                                <?php

                                if (
                                    isset(
                                        $item["status"]
                                    )
                                ):

                                ?>

                                    &nbsp; • &nbsp;

                                    Status:

                                    <?php

                                    echo htmlspecialchars(
                                        $item["status"]
                                    );

                                    ?>

                                <?php endif; ?>

                            </small>


                        </div>


                    <?php endforeach; ?>


                </div>


            <?php else: ?>


                <div
                    style="
                        text-align:center;
                        padding:30px;
                        background:#f8fafc;
                        border-radius:9px;
                        color:#64748b;
                    "
                >

                    📜

                    <p
                        style="
                            margin-top:10px;
                        "
                    >
                        Nenhum histórico registrado.
                    </p>

                </div>


            <?php endif; ?>


        </div>


    </div>

</div>


</body>

</html>