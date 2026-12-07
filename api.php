<?php
require __DIR__.'/banco.php';
date_default_timezone_set('America/Sao_Paulo');
ini_set('display_errors','0');
header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store');
function responder(int $codigo, array $dados): never {
    http_response_code($codigo);
    echo json_encode($dados, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); exit;
}
function falha(int $codigo,string $mensagem): never { responder($codigo,['sucesso'=>false,'mensagem'=>$mensagem]); }
try {
    // A API administrativa utiliza HTTP Basic. Use HTTPS fora de localhost.
    $email = $_SERVER['PHP_AUTH_USER'] ?? ''; $senha = $_SERVER['PHP_AUTH_PW'] ?? '';
    if (!$email || !$senha) { header('WWW-Authenticate: Basic realm="TechSupport"'); falha(401,'Informe e-mail e senha.'); }
    $q=db()->prepare('SELECT * FROM usuarios WHERE email=?'); $q->execute([$email]); $u=$q->fetch();
    if (!$u || !password_verify($senha,$u['senha']) || $u['status']!=='Ativo') { header('WWW-Authenticate: Basic realm="TechSupport"'); falha(401,'Credenciais inválidas.'); }
    if ($u['tipo']!=='Administrador') falha(403,'API disponível apenas para administradores.');
    $metodo=$_SERVER['REQUEST_METHOD'];
    if (!in_array($metodo,['GET','POST','PUT','DELETE'],true)) { header('Allow: GET, POST, PUT, DELETE'); falha(405,'Método não permitido.'); }
    $id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
    if (isset($_GET['id']) && !$id) falha(400,'ID inválido.');
    $chamados=db_ler('chamados'); $mapa=array_column($chamados,null,'id');
    if ($metodo==='GET') {
        if ($id) { if (!isset($mapa[$id])) falha(404,'Chamado não encontrado.'); responder(200,$mapa[$id]); }
        responder(200,['sucesso'=>true,'total'=>count($chamados),'chamados'=>$chamados]);
    }
    if (in_array($metodo,['PUT','DELETE'],true) && !$id) falha(400,'Informe o ID do chamado.');
    if ($id && $metodo!=='POST' && !isset($mapa[$id])) falha(404,'Chamado não encontrado.');
    if ($metodo==='DELETE') {
        unset($mapa[$id]); db_salvar('chamados',array_values($mapa)); db_commit();
        responder(200,['sucesso'=>true,'mensagem'=>'Chamado excluído com sucesso']);
    }
    if (!str_starts_with(strtolower($_SERVER['CONTENT_TYPE'] ?? ''), 'application/json')) falha(415,'Use Content-Type: application/json.');
    $dados=json_decode(file_get_contents('php://input'),true);
    if (!is_array($dados) || array_is_list($dados)) falha(400,'Envie um objeto JSON válido.');
    $permitidos=['titulo','descricao','usuario','equipamento','categoria','prioridade','tecnico','status'];
    foreach ($dados as $k=>$v) if (!in_array($k,$permitidos,true) || !is_string($v)) falha(400,'Campo inválido: '.$k);
    $criando=$metodo==='POST';
    if ($criando) {
        $id=db_proximo_id($chamados); $registro=['id'=>$id,'titulo'=>'','descricao'=>'','usuario'=>$u['nome'],'equipamento'=>'','categoria'=>'','prioridade'=>'','tecnico'=>'','status'=>'Aberto'];
    } else $registro=$mapa[$id];
    $registro=array_replace($registro,array_map('trim',$dados));
    if ($criando) { $registro['status']='Aberto'; $registro['tecnico']=''; }
    if (!$registro['titulo'] || !$registro['descricao'] || strlen($registro['titulo'])>255 || !db_usuario_valido($registro['usuario']) || !in_array($registro['categoria'],CATEGORIAS,true) || !in_array($registro['prioridade'],PRIORIDADES,true) || !in_array($registro['status'],STATUS_CHAMADO,true) || ($registro['tecnico']!=='' && !db_usuario_valido($registro['tecnico'],'Técnico'))) falha(400,'Preencha os campos obrigatórios com valores válidos.');
    $mapa[$id]=$registro; db_salvar('chamados',array_values($mapa));
    $historico=db_ler('historico'); $historico[]=['id'=>db_proximo_id($historico),'chamado_id'=>$id,'usuario'=>$u['nome'],'acao'=>$criando?'Chamado criado pela API':'Chamado atualizado pela API','status'=>$registro['status'],'data'=>date('d/m/Y H:i:s')];
    db_salvar('historico',$historico); db_commit();
    responder($criando?201:200,['sucesso'=>true,'mensagem'=>$criando?'Chamado criado com sucesso':'Chamado atualizado com sucesso','chamado'=>$registro]);
} catch (Throwable $e) { error_log($e->__toString()); falha(500,'Falha interna. Verifique a configuração do banco e o log do PHP.'); }
