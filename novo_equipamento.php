<?php

require_once __DIR__ . "/bootstrap.php";


/* ==========================
   VERIFICAR LOGIN
========================== */

if (!isset($_SESSION["usuario"])) {

    db_commit();

    header("Location: login.php");

    exit;
}


/* ==========================
   VERIFICAR PERMISSÃO
========================== */

if ($_SESSION["tipo"] == "Usuário") {

    echo "<script>";

    echo "alert('Você não tem permissão para cadastrar equipamentos!');";

    echo "window.location.href='equipamentos.php';";

    echo "</script>";

    exit;
}


/* ==========================
   ARQUIVO
========================== */

$arquivo = "equipamentos";

$equipamentos = [];


if (db_tabela_existe($arquivo)) {

    $equipamentos = db_ler($arquivo);


    if (!is_array($equipamentos)) {

        $equipamentos = [];

    }

}


/* ==========================
   MENSAGEM
========================== */

$mensagem = "";


/* ==========================
   CADASTRAR
========================== */

if ($_SERVER["REQUEST_METHOD"] == "POST") {


    $nome = "";

    if (isset($_POST["nome"])) {
        $nome = trim($_POST["nome"]);
    }


    $tipo = "";

    if (isset($_POST["tipo"])) {
        $tipo = trim($_POST["tipo"]);
    }


    $patrimonio = "";

    if (isset($_POST["patrimonio"])) {
        $patrimonio = trim($_POST["patrimonio"]);
    }


    $setor = "";

    if (isset($_POST["setor"])) {
        $setor = trim($_POST["setor"]);
    }


    $status = "";

    if (isset($_POST["status"])) {
        $status = $_POST["status"];
    }


    /* ==========================
       VERIFICAR CAMPOS
    ========================== */

    if (
        $nome == "" ||
        $tipo == "" ||
        $patrimonio == "" ||
        $setor == "" ||
        $status == ""
    ) {

        $mensagem =
            "Preencha todos os campos.";

    } else {


        /* ==========================
           VERIFICAR PATRIMÔNIO
        ========================== */

        $patrimonioExiste = false;


        foreach ($equipamentos as $equipamento) {

            if (
                isset($equipamento["patrimonio"]) &&
                $equipamento["patrimonio"] ==
                $patrimonio
            ) {

                $patrimonioExiste = true;

                break;

            }

        }


        if ($patrimonioExiste) {

            $mensagem =
                "Este patrimônio já está cadastrado.";

        } else {


            /* ==========================
               GERAR ID
            ========================== */

            $maiorId = 0;


            foreach ($equipamentos as $equipamento) {

                if (isset($equipamento["id"])) {

                    if ($equipamento["id"] > $maiorId) {

                        $maiorId =
                            $equipamento["id"];

                    }

                }

            }


            $novoId = $maiorId + 1;


            /* ==========================
               NOVO EQUIPAMENTO
            ========================== */

            $novoEquipamento = [

                "id" => $novoId,

                "nome" => $nome,

                "tipo" => $tipo,

                "patrimonio" => $patrimonio,

                "setor" => $setor,

                "status" => $status

            ];


            /* ==========================
               ADICIONAR
            ========================== */

            $equipamentos[] =
                $novoEquipamento;


            /* ==========================
               SALVAR
            ========================== */

            db_salvar($arquivo, $equipamentos);


            /* ==========================
               VOLTAR
            ========================== */

            db_commit();

            header("Location: equipamentos.php"
            );

            exit;

        }

    }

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
        TechSupport - Novo Equipamento
    </title>

    <link
        rel="stylesheet"
        href="css/style.css"
    >


    <style>

        /* ==========================
           FORMULÁRIO
        ========================== */

        .form-equipamento {

            max-width: 750px;

        }


        .campo-formulario {

            margin-bottom: 18px;

        }


        .campo-formulario label {

            display: block;

            margin-bottom: 7px;

            font-weight: bold;

        }


        .campo-formulario input,
        .campo-formulario select {

            width: 100%;

            box-sizing: border-box;

        }


        /* ==========================
           MENSAGEM
        ========================== */

        .mensagem-erro {

            background: #f8d7da;

            color: #842029;

            padding: 12px 15px;

            border-radius: 8px;

            margin-bottom: 20px;

        }


        /* ==========================
           BOTÕES
        ========================== */

        .botoes-formulario {

            display: flex;

            gap: 12px;

            margin-top: 25px;

            flex-wrap: wrap;

        }


        .botoes-formulario button {

            border: none;

            cursor: pointer;

        }


        @media (max-width: 600px) {

            .botoes-formulario {

                flex-direction: column;

            }

        }

    </style>

</head>


<body>


<!-- ==========================
     TOPO
========================== -->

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



<!-- ==========================
     SISTEMA
========================== -->

<div class="sistema">


    <!-- ==========================
         MENU
    ========================== -->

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



    <!-- ==========================
         CONTEÚDO
    ========================== -->

    <div class="conteudo">


        <!-- ==========================
             CABEÇALHO
        ========================== -->

        <div class="cabecalho-pagina">

            <div>

                <h1>
                    Novo Equipamento
                </h1>


                <p class="descricao">

                    Cadastre um novo equipamento
                    no sistema TechSupport.

                </p>

            </div>

        </div>



        <!-- ==========================
             FORMULÁRIO
        ========================== -->

        <div class="area form-equipamento">


            <?php if ($mensagem != ""): ?>

                <div class="mensagem-erro">

                    <?php

                    echo htmlspecialchars(
                        $mensagem
                    );

                    ?>

                </div>

            <?php endif; ?>


            <form method="POST">
                <?php csrf_campo(); ?>


                <!-- NOME -->

                <div class="campo-formulario">

                    <label for="nome">

                        Nome do equipamento

                    </label>


                    <input

                        type="text"

                        id="nome"

                        name="nome"

                        placeholder="Ex: Computador Dell"

                        value="<?php

                        if (isset($_POST["nome"])) {

                            echo htmlspecialchars(
                                $_POST["nome"]
                            );

                        }

                        ?>"

                        required

                    >

                </div>



                <!-- TIPO -->

                <div class="campo-formulario">

                    <label for="tipo">

                        Tipo

                    </label>


                    <select
                        id="tipo"
                        name="tipo"
                        required
                    >

                        <option value="">

                            Selecione o tipo

                        </option>


                        <option value="Computador">

                            Computador

                        </option>


                        <option value="Notebook">

                            Notebook

                        </option>


                        <option value="Monitor">

                            Monitor

                        </option>


                        <option value="Impressora">

                            Impressora

                        </option>


                        <option value="Servidor">

                            Servidor

                        </option>


                        <option value="Roteador">

                            Roteador

                        </option>


                        <option value="Switch">

                            Switch

                        </option>


                        <option value="Outro">

                            Outro

                        </option>

                    </select>

                </div>



                <!-- PATRIMÔNIO -->

                <div class="campo-formulario">

                    <label for="patrimonio">

                        Patrimônio

                    </label>


                    <input

                        type="text"

                        id="patrimonio"

                        name="patrimonio"

                        placeholder="Ex: PAT-001"

                        value="<?php

                        if (isset($_POST["patrimonio"])) {

                            echo htmlspecialchars(
                                $_POST["patrimonio"]
                            );

                        }

                        ?>"

                        required

                    >

                </div>



                <!-- SETOR -->

                <div class="campo-formulario">

                    <label for="setor">

                        Setor

                    </label>


                    <input

                        type="text"

                        id="setor"

                        name="setor"

                        placeholder="Ex: Financeiro"

                        value="<?php

                        if (isset($_POST["setor"])) {

                            echo htmlspecialchars(
                                $_POST["setor"]
                            );

                        }

                        ?>"

                        required

                    >

                </div>



                <!-- STATUS -->

                <div class="campo-formulario">

                    <label for="status">

                        Status

                    </label>


                    <select

                        id="status"

                        name="status"

                        required

                    >

                        <option value="">

                            Selecione o status

                        </option>


                        <option value="Ativo">

                            Ativo

                        </option>


                        <option value="Em manutenção">

                            Em manutenção

                        </option>


                        <option value="Inativo">

                            Inativo

                        </option>

                    </select>

                </div>



                <!-- BOTÕES -->

                <div class="botoes-formulario">


                    <a
                        href="equipamentos.php"
                        class="botao-cancelar"
                    >

                        Cancelar

                    </a>


                    <button
                        type="submit"
                        class="botao"
                    >

                        Cadastrar Equipamento

                    </button>


                </div>


            </form>


        </div>


    </div>

</div>


</body>

</html>