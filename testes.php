<?php

require_once __DIR__ . "/bootstrap.php";

if (($_SESSION["tipo"] ?? "") !== "Administrador") {
    db_commit();
    header("Location: login.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| VERIFICAR ARQUIVOS
|--------------------------------------------------------------------------
*/

$arquivos = [
    "login.php",
    "painel.php",
    "chamados.php",
    "novo_chamado.php",
    "chamado.php",
    "editar_chamado.php",
    "excluir_chamado.php",
    "equipamentos.php",
    "equipamento.php",
    "editar_equipamento.php",
    "excluir_equipamento.php",
    "usuarios.php",
    "usuario.php",
    "editar_usuario.php",
    "excluir_usuario.php",
    "novo_usuario.php",
    "graficos.php",
    "relatorio.php",
    "comentario.php",
    "meus_chamados.php",
    "sair.php"
];

$totalArquivos = count($arquivos);
$arquivosEncontrados = 0;

foreach ($arquivos as $arquivo) {

    if (file_exists($arquivo)) {
        $arquivosEncontrados++;
    }
}


/*
|--------------------------------------------------------------------------
| VERIFICAR TABELAS MYSQL
|--------------------------------------------------------------------------
*/

$tabelas = [
    "chamados",
    "usuarios",
    "equipamentos",
    "comentarios",
    "historico"
];

$totalTabelas = count($tabelas);
$tabelasEncontradas = 0;

foreach ($tabelas as $arquivo) {

    if (db_tabela_existe($arquivo)) {
        $tabelasEncontradas++;
    }
}


/*
|--------------------------------------------------------------------------
| LER QUANTIDADES
|--------------------------------------------------------------------------
*/

$quantidadeChamados = 0;
$quantidadeUsuarios = 0;
$quantidadeEquipamentos = 0;
$quantidadeComentarios = 0;


/*
| CHAMADOS
*/

if (db_tabela_existe("chamados")) {

    $dados = db_ler("chamados");

    if (is_array($dados)) {
        $quantidadeChamados = count($dados);
    }
}


/*
| USUÁRIOS
*/

if (db_tabela_existe("usuarios")) {

    $dados = db_ler("usuarios");

    if (is_array($dados)) {
        $quantidadeUsuarios = count($dados);
    }
}


/*
| EQUIPAMENTOS
*/

if (db_tabela_existe("equipamentos")) {

    $dados = db_ler("equipamentos");

    if (is_array($dados)) {
        $quantidadeEquipamentos = count($dados);
    }
}


/*
| COMENTÁRIOS
*/

if (db_tabela_existe("comentarios")) {

    $dados = db_ler("comentarios");

    if (is_array($dados)) {
        $quantidadeComentarios = count($dados);
    }
}

?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <title>Testes - TechSupport</title>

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
                    Testes do Sistema
                </h1>

                <p class="descricao">
                    Verificação dos principais arquivos e dados do TechSupport.
                </p>

            </div>

        </div>


        <!-- TESTE DOS ARQUIVOS PHP -->

        <div class="area">

            <h2>
                Arquivos PHP
            </h2>

            <br>

            <table>

                <tr>

                    <th>
                        Arquivo
                    </th>

                    <th>
                        Situação
                    </th>

                </tr>


                <?php foreach ($arquivos as $arquivo): ?>

                    <tr>

                        <td>
                            <?php echo htmlspecialchars($arquivo); ?>
                        </td>

                        <td>

                            <?php if (file_exists($arquivo)): ?>

                                <span class="status encerrado">
                                    OK
                                </span>

                            <?php else: ?>

                                <span class="status critica">
                                    Não encontrado
                                </span>

                            <?php endif; ?>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </table>

        </div>


        <br>


        <!-- TESTE DO MYSQL -->

        <div class="area">

            <h2>
                Tabelas MySQL
            </h2>

            <br>

            <table>

                <tr>

                    <th>
                        Arquivo
                    </th>

                    <th>
                        Situação
                    </th>

                </tr>


                <?php foreach ($tabelas as $arquivo): ?>

                    <tr>

                        <td>
                            <?php echo htmlspecialchars($arquivo); ?>
                        </td>

                        <td>

                            <?php if (db_tabela_existe($arquivo)): ?>

                                <span class="status encerrado">
                                    OK
                                </span>

                            <?php else: ?>

                                <span class="status critica">
                                    Não encontrado
                                </span>

                            <?php endif; ?>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </table>

        </div>


        <br>


        <!-- RESUMO -->

        <div class="area">

            <h2>
                Resumo dos Dados
            </h2>

            <br>

            <table>

                <tr>

                    <th>
                        Informação
                    </th>

                    <th>
                        Quantidade
                    </th>

                </tr>

                <tr>

                    <td>
                        Chamados
                    </td>

                    <td>
                        <?php echo $quantidadeChamados; ?>
                    </td>

                </tr>

                <tr>

                    <td>
                        Usuários
                    </td>

                    <td>
                        <?php echo $quantidadeUsuarios; ?>
                    </td>

                </tr>

                <tr>

                    <td>
                        Equipamentos
                    </td>

                    <td>
                        <?php echo $quantidadeEquipamentos; ?>
                    </td>

                </tr>

                <tr>

                    <td>
                        Comentários
                    </td>

                    <td>
                        <?php echo $quantidadeComentarios; ?>
                    </td>

                </tr>

            </table>

        </div>


        <br>


        <!-- RESULTADO -->

        <div class="area">

            <h2>
                Resultado
            </h2>

            <br>

            <?php if (
                $arquivosEncontrados == $totalArquivos &&
                $tabelasEncontradas == $totalTabelas
            ): ?>

                <p>
                    ✅ Todos os arquivos principais do sistema foram encontrados.
                </p>

                <br>

                <p>
                    O TechSupport está pronto para a etapa de testes funcionais.
                </p>

            <?php else: ?>

                <p>
                    ⚠️ Existem arquivos que precisam ser verificados.
                </p>

            <?php endif; ?>

        </div>


    </div>

</div>

</body>

</html>