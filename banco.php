<?php
// Camada de persistência: as telas continuam recebendo arrays, mas os registros
// são lidos e gravados em tabelas relacionais via PDO e consultas preparadas.
const TABELAS = [
    'usuarios' => ['id','nome','email','senha','tipo','status'],
    'equipamentos' => ['id','nome','tipo','patrimonio','setor','status'],
    'chamados' => ['id','titulo','descricao','usuario','equipamento','categoria','prioridade','tecnico','status'],
    'comentarios' => ['id','chamado_id','usuario','comentario','data'],
    'historico' => ['id','chamado_id','usuario','acao','status','data'],
];
const CATEGORIAS = ['Hardware','Software','Rede/Internet','Acesso','Impressora','E-mail','Outros'];
const PRIORIDADES = ['Baixa','Média','Alta','Crítica'];
const STATUS_CHAMADO = ['Aberto','Em andamento','Encerrado'];

function db(): PDO {
    static $pdo = null;
    if ($pdo !== null) return $pdo;
    $config = ['host'=>getenv('DB_HOST') ?: '127.0.0.1', 'port'=>getenv('DB_PORT') ?: '3306',
        'database'=>getenv('DB_NAME') ?: 'techsupport', 'user'=>getenv('DB_USER') ?: 'root',
        'password'=>getenv('DB_PASSWORD') === false ? '' : getenv('DB_PASSWORD')];
    if (is_file(__DIR__.'/config.local.php')) $config = array_replace($config, require __DIR__.'/config.local.php');
    $dsn = 'mysql:host='.$config['host'].';port='.$config['port'].';dbname='.$config['database'].';charset=utf8mb4';
    $pdo = new PDO($dsn, $config['user'], $config['password'], [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES=>false]);
    // Serializa escritas desta aplicação para impedir perda de alterações e IDs duplicados.
    if (PHP_SAPI === 'cli' || in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['POST','PUT','DELETE'], true)) {
        $lock = 'techsupport:'.substr(hash('sha256', $config['database']), 0, 40);
        $stmt = $pdo->prepare('SELECT GET_LOCK(?, 10)'); $stmt->execute([$lock]);
        if ((int)$stmt->fetchColumn() !== 1) throw new RuntimeException('Banco ocupado; tente novamente.');
        $GLOBALS['db_lock'] = $lock;
        $GLOBALS['db_pdo'] = $pdo;
        $pdo->beginTransaction();
        register_shutdown_function(function () use ($pdo, $lock) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            try { $stmt = $pdo->prepare('SELECT RELEASE_LOCK(?)'); $stmt->execute([$lock]); } catch (Throwable $e) { /* conexão será fechada */ }
        });
    }
    return $pdo;
}
function db_commit(): void {
    $pdo = $GLOBALS['db_pdo'] ?? null;
    if ($pdo && $pdo->inTransaction()) $pdo->commit();
}
function db_tabela_existe(string $tabela): bool {
    if (!isset(TABELAS[$tabela])) return false;
    $stmt = db()->prepare('SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = ?');
    $stmt->execute([$tabela]);
    if (!(int)$stmt->fetchColumn()) throw new RuntimeException('Tabela ausente: '.$tabela.'. Importe banco.sql.');
    return true;
}
function db_ler(string $tabela): array {
    if (!isset(TABELAS[$tabela])) throw new InvalidArgumentException('Tabela inválida');
    return db()->query('SELECT * FROM `'.$tabela.'` ORDER BY id')->fetchAll();
}
function db_proximo_id(array $registros): int {
    return max([0, ...array_map('intval', array_column($registros, 'id'))]) + 1;
}
function db_salvar(string $tabela, array $registros): void {
    $colunas = TABELAS[$tabela] ?? throw new InvalidArgumentException('Tabela inválida');
    $pdo = db();
    if (!$pdo->inTransaction()) throw new RuntimeException('Escrita fora da transação.');
    $atuais = array_column(db_ler($tabela), null, 'id');
    $ids = [];
    $proximo = max(db_proximo_id(array_values($atuais)), db_proximo_id($registros));
    $insert = $pdo->prepare('INSERT INTO `'.$tabela.'` (`'.implode('`,`', $colunas).'`) VALUES ('.implode(',', array_fill(0,count($colunas),'?')).')');
    $campos = array_slice($colunas,1);
    $update = $pdo->prepare('UPDATE `'.$tabela.'` SET '.implode(',',array_map(fn($c)=>'`'.$c.'`=?',$campos)).' WHERE id=?');
    foreach ($registros as $r) {
        $id = (int)($r['id'] ?? $proximo++);
        if ($id <= 0 || isset($ids[$id])) throw new RuntimeException('ID inválido ou duplicado.');
        $ids[$id] = true;
        $valores = array_map(fn($c)=>$r[$c] ?? '', $campos);
        if (isset($atuais[$id])) {
            $anteriores = array_map(fn($c)=>(string)$atuais[$id][$c],$campos);
            if ($anteriores !== array_map('strval',$valores)) $update->execute([...$valores,$id]);
        } else $insert->execute([$id,...$valores]);
    }
    $delete = $pdo->prepare('DELETE FROM `'.$tabela.'` WHERE id=?');
    foreach ($atuais as $id=>$r) if (!isset($ids[$id])) $delete->execute([$id]);
}
function db_usuario_valido(string $nome, ?string $tipo = null): bool {
    foreach (db_ler('usuarios') as $u) if ($u['nome'] === $nome && $u['status'] === 'Ativo' && ($tipo === null || $tipo === $u['tipo'])) return true;
    return false;
}
function db_renomear_usuario(string $anterior, string $novo): void {
    if ($anterior === $novo) return;
    foreach ([['chamados','usuario'],['chamados','tecnico'],['comentarios','usuario'],['historico','usuario']] as [$t,$c]) {
        db()->prepare("UPDATE `$t` SET `$c`=? WHERE `$c`=?")->execute([$novo,$anterior]);
    }
}
function db_usuario_tem_chamados(string $nome): bool {
    foreach ([['chamados','usuario'],['chamados','tecnico'],['comentarios','usuario'],['historico','usuario']] as [$t,$c]) {
        $q=db()->prepare("SELECT COUNT(*) FROM `$t` WHERE `$c`=?"); $q->execute([$nome]); if ($q->fetchColumn()) return true;
    }
    return false;
}
function pode_ver_chamado(array $c, array $u): bool {
    return ($u['tipo'] ?? '') === 'Administrador' || (($u['tipo'] ?? '') === 'Usuário' && $c['usuario'] === $u['usuario']) || (($u['tipo'] ?? '') === 'Técnico' && ($c['tecnico'] === '' || $c['tecnico'] === $u['usuario']));
}
