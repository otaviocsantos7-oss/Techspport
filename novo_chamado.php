<?php

require_once __DIR__ . "/bootstrap.php";

if (!isset($_SESSION["usuario"])) {
    db_commit();
    header("Location: login.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| CARREGAR USUÁRIOS
|--------------------------------------------------------------------------
*/

$usuarios = [];

if (db_tabela_existe("usuarios")) {

    $usuarios = db_ler("usuarios");

    if (!is_array($usuarios)) {
        $usuarios = [];
    }
}


/*
|--------------------------------------------------------------------------
| CARREGAR EQUIPAMENTOS
|--------------------------------------------------------------------------
*/

$equipamentos = [];

if (db_tabela_existe("equipamentos")) {

    $equipamentos = db_ler("equipamentos");

    if (!is_array($equipamentos)) {
        $equipamentos = [];
    }
}


/*
|--------------------------------------------------------------------------
| SALVAR CHAMADO
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $titulo = isset($_POST["titulo"])
        ? trim($_POST["titulo"])
        : "";

    $descricao = isset($_POST["descricao"])
        ? trim($_POST["descricao"])
        : "";

    $equipamento = isset($_POST["equipamento"])
        ? trim($_POST["equipamento"])
        : "";

    $categoria = isset($_POST["categoria"])
        ? trim($_POST["categoria"])
        : "";

    $prioridade = isset($_POST["prioridade"])
        ? trim($_POST["prioridade"])
        : "";


    /*
    |--------------------------------------------------------------------------
    | DEFINIR USUÁRIO DO CHAMADO
    |--------------------------------------------------------------------------
    */

    if ($_SESSION["tipo"] == "Usuário") {

        $usuario = $_SESSION["usuario"];

    } else {

        $usuario = isset($_POST["usuario"])
            ? trim($_POST["usuario"])
            : "";
    }


    /*
    |--------------------------------------------------------------------------
    | VERIFICAR CAMPOS
    |--------------------------------------------------------------------------
    */

    if (
        $titulo == "" ||
        $descricao == "" ||
        $usuario == "" ||
        $categoria == "" ||
        $prioridade == "" || !in_array($categoria, CATEGORIAS, true) || !in_array($prioridade, PRIORIDADES, true) || !db_usuario_valido($usuario)
    ) {

        $erro = "Preencha todos os campos obrigatórios.";

    } else {

        /*
        |--------------------------------------------------------------------------
        | CARREGAR CHAMADOS EXISTENTES
        |--------------------------------------------------------------------------
        */

        $chamados = [];

        if (db_tabela_existe("chamados")) {

            $chamados = db_ler("chamados");

            if (!is_array($chamados)) {
                $chamados = [];
            }
        }


        /*
        |--------------------------------------------------------------------------
        | GERAR ID
        |--------------------------------------------------------------------------
        */

        $id = 1;

        if (count($chamados) > 0) {

            $ultimo = end($chamados);

            if (isset($ultimo["id"])) {
                $id = $ultimo["id"] + 1;
            }
        }


        /*
        |--------------------------------------------------------------------------
        | CRIAR CHAMADO
        |--------------------------------------------------------------------------
        */

        $novoChamado = [

            "id" => $id,

            "titulo" => $titulo,

            "descricao" => $descricao,

            "usuario" => $usuario,

            "equipamento" => $equipamento,

            "categoria" => $categoria,

            "prioridade" => $prioridade,

            "tecnico" => "",

            "status" => "Aberto"

        ];


        $chamados[] = $novoChamado;


        /*
        |--------------------------------------------------------------------------
        | SALVAR
        |--------------------------------------------------------------------------
        */

        db_salvar("chamados", $chamados);


        /*
        |--------------------------------------------------------------------------
        | HISTÓRICO
        |--------------------------------------------------------------------------
        */

        $historico = [];

        if (db_tabela_existe("historico")) {

            $historico = db_ler("historico");

            if (!is_array($historico)) {
                $historico = [];
            }
        }


        $historico[] = [

            "chamado_id" => $id,

            "data" => date("d/m/Y H:i"),

            "usuario" => $_SESSION["usuario"],

            "acao" => "Chamado criado",

            "status" => "Aberto"

        ];


        db_salvar("historico", $historico);


        /*
        |--------------------------------------------------------------------------
        | VOLTAR PARA CHAMADOS
        |--------------------------------------------------------------------------
        */

        db_commit();

        header("Location: chamados.php");

        exit;
    }
}

?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <title>Novo Chamado - TechSupport</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>


<div class="topo">

    <div class="logo">
        TechSupport
    </div>

    <div class="usuario">

        Olá,
        <?php echo htmlspecialchars($_SESSION["usuario"]); ?>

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

        <a href="sair.php">
            Sair
        </a>

    </div>


    <!-- CONTEÚDO -->

    <div class="conteudo">


        <div class="cabecalho-pagina">

            <div>

                <h1>
                    Novo Chamado
                </h1>

                <p class="descricao">
                    Registre uma nova solicitação de suporte.
                </p>

            </div>

        </div>


        <?php if (isset($erro)): ?>

            <div class="area">

                <p>
                    <?php echo htmlspecialchars($erro); ?>
                </p>

            </div>

            <br>

        <?php endif; ?>


        <div class="area">


            <form method="POST">
                <?php csrf_campo(); ?>


                <!-- TÍTULO -->

                <label>
                    Título
                </label>

                <input
                    type="text"
                    name="titulo"
                    placeholder="Digite o título do chamado"
                    required
                    value="<?php
                        echo isset($_POST["titulo"])
                            ? htmlspecialchars($_POST["titulo"])
                            : "";
                    ?>"
                >


                <!-- DESCRIÇÃO -->

                <label>
                    Descrição
                </label>

                <textarea
                    name="descricao"
                    placeholder="Descreva o problema"
                    required
                ><?php
                    echo isset($_POST["descricao"])
                        ? htmlspecialchars($_POST["descricao"])
                        : "";
                ?></textarea>


                <!-- USUÁRIO -->

                <label>
                    Usuário
                </label>


                <?php if ($_SESSION["tipo"] == "Usuário"): ?>

                    <input
                        type="text"
                        value="<?php echo htmlspecialchars($_SESSION["usuario"]); ?>"
                        disabled
                    >

                    <input
                        type="hidden"
                        name="usuario"
                        value="<?php echo htmlspecialchars($_SESSION["usuario"]); ?>"
                    >

                <?php else: ?>

                    <select name="usuario" required>

                        <option value="">
                            Selecione o usuário
                        </option>

                        <?php foreach ($usuarios as $usuarioItem): ?>

                            <?php

                            $nomeUsuario = isset($usuarioItem["nome"])
                                ? $usuarioItem["nome"]
                                : "";

                            $statusUsuario = isset($usuarioItem["status"])
                                ? $usuarioItem["status"]
                                : "Ativo";

                            ?>

                            <?php if ($statusUsuario == "Ativo"): ?>

                                <option
                                    value="<?php echo htmlspecialchars($nomeUsuario); ?>"
                                >

                                    <?php echo htmlspecialchars($nomeUsuario); ?>

                                </option>

                            <?php endif; ?>

                        <?php endforeach; ?>

                    </select>

                <?php endif; ?>


                <!-- EQUIPAMENTO -->

                <label>
                    Equipamento
                </label>

                <select name="equipamento">

                    <option value="">
                        Nenhum equipamento
                    </option>

                    <?php foreach ($equipamentos as $equipamentoItem): ?>

                        <?php

                        $nomeEquipamento = isset($equipamentoItem["nome"])
                            ? $equipamentoItem["nome"]
                            : "";

                        $statusEquipamento = isset($equipamentoItem["status"])
                            ? $equipamentoItem["status"]
                            : "Ativo";

                        ?>

                        <?php if ($statusEquipamento != "Inativo"): ?>

                            <option
                                value="<?php echo htmlspecialchars($nomeEquipamento); ?>"
                            >

                                <?php echo htmlspecialchars($nomeEquipamento); ?>

                            </option>

                        <?php endif; ?>

                    <?php endforeach; ?>

                </select>


                <!-- CATEGORIA -->

                <label>
                    Categoria
                </label>

                <select name="categoria" required>

                    <option value="">
                        Selecione uma categoria
                    </option>

                    <option value="Hardware">
                        Hardware
                    </option>

                    <option value="Software">
                        Software
                    </option>

                    <option value="Rede/Internet">
                        Rede/Internet
                    </option>

                    <option value="Acesso">
                        Acesso
                    </option>

                    <option value="Impressora">
                        Impressora
                    </option>

                    <option value="E-mail">
                        E-mail
                    </option>

                    <option value="Outros">
                        Outros
                    </option>

                </select>


                <!-- PRIORIDADE -->

                <label>
                    Prioridade
                </label>

                <select name="prioridade" required>

                    <option value="">
                        Selecione a prioridade
                    </option>

                    <option value="Baixa">
                        Baixa
                    </option>

                    <option value="Média">
                        Média
                    </option>

                    <option value="Alta">
                        Alta
                    </option>

                    <option value="Crítica">
                        Crítica
                    </option>

                </select>


                <!-- BOTÕES -->

                <div class="botoes-formulario">

                    <a
                        href="chamados.php"
                        class="botao-cancelar"
                    >
                        Cancelar
                    </a>

                    <button type="submit">
                        Criar Chamado
                    </button>

                </div>


            </form>


        </div>

    </div>

</div>

</body>

</html>