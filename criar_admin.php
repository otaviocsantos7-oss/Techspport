<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__.'/banco.php';
function pergunta(string $texto): string { echo $texto; return trim((string)fgets(STDIN)); }
try {
    $nome=pergunta('Nome: '); $email=strtolower(pergunta('E-mail: '));
    $senha=pergunta('Senha (mínimo 8 caracteres; ficará visível neste terminal): ');
    if (!$nome || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($senha)<8) throw new RuntimeException('Dados inválidos.');
    $usuarios=db_ler('usuarios');
    foreach ($usuarios as $u) if (strcasecmp($u['email'],$email)===0 || strcasecmp($u['nome'],$nome)===0) throw new RuntimeException('Nome ou e-mail já existe.');
    $usuarios[]=['id'=>db_proximo_id($usuarios),'nome'=>$nome,'email'=>$email,'senha'=>password_hash($senha,PASSWORD_DEFAULT),'tipo'=>'Administrador','status'=>'Ativo'];
    db_salvar('usuarios',$usuarios); db_commit(); echo "Administrador criado.\n";
} catch (Throwable $e) { fwrite(STDERR,'Erro: '.$e->getMessage()."\n"); exit(1); }
