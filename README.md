# TechSupport – Sistema de Gestão de Chamados de TI

Projeto do TCC do curso Técnico em Desenvolvimento de Sistemas, SENAI Ourinhos.

## Instalação local (Windows com XAMPP)

1. Preserve o projeto anterior em uma pasta de backup. Extraia este ZIP em `C:\xampp\htdocs`, mantendo a pasta `TCC-otavio`.
2. No painel do XAMPP, inicie Apache e MySQL (algumas versões usam MariaDB, compatível com o script).
3. Acesse `http://localhost/phpmyadmin/`. Crie um banco vazio chamado `techsupport`, com collation `utf8mb4_unicode_ci`. Selecione-o e importe `banco.sql` pela aba Importar. O script não cria o banco automaticamente e não apaga tabelas existentes.
4. Opcional: para recuperar os dados do ZIP original, importe **dados_locais.sql**, entregue separadamente, uma única vez, logo após criar as tabelas e antes de criar novas contas. Esse arquivo contém dados pessoais e hashes de senhas; mantenha-o fora do repositório e de htdocs. Use as credenciais que você já tinha.
5. Sem migração, ou se você não souber as senhas antigas, crie uma nova conta administrativa no Prompt de Comando:

   ```bat
   cd C:\xampp\htdocs\TCC-otavio
   C:\xampp\php\php.exe criar_admin.php
   ```

   Digite nome, e-mail e senha de no mínimo 8 caracteres quando solicitado. Para um banco migrado, escolha nome e e-mail ainda não utilizados. O script só funciona no terminal.
6. Acesse `http://localhost/TCC-otavio/` e faça login. O padrão de conexão local é host `127.0.0.1`, porta `3306`, banco `techsupport`, usuário `root` e senha vazia (apenas para o XAMPP local). Caso seja diferente, copie `config.exemplo.php` para `config.local.php` e ajuste os valores. É necessário PHP 8.1+ com extensão `pdo_mysql` habilitada.

## Como o código funciona

- `index.php`: redireciona para o login.
- `banco.php`: conexão PDO, consultas preparadas, leitura e escrita nas cinco tabelas. A transação é confirmada ao concluir a operação; escritas não confirmadas são desfeitas. Um bloqueio MySQL serializa as escritas da aplicação.
- `bootstrap.php`: sessões, atualização de permissões e proteção CSRF nos formulários.
- `banco.sql`: estrutura de usuários, equipamentos, chamados, comentários e histórico. Comentários e histórico têm chave estrangeira para o chamado, com exclusão em cascata. Para compatibilidade com as telas anteriores, solicitante, técnico e equipamento continuam identificados por nome. Uma modelagem futura pode substituí-los por IDs e chaves estrangeiras.
- `api.php`: interface REST administrativa, com GET/POST/PUT/DELETE e autenticação HTTP Basic. Use HTTPS fora da máquina local.
- `criar_admin.php`: cria uma conta administrativa via terminal; senha armazenada como hash.
- `testes.php`: tela de diagnóstico de arquivos e tabelas, restrita a administradores. Não substitui testes funcionais.
- `TechSupport API.postman_collection.json`: coleção importável do Postman.

## Teste funcional antes da banca

- [ ] Login do administrador; falha de login com senha incorreta.
- [ ] Cadastrar técnico, usuário comum e equipamento de demonstração.
- [ ] Abrir um chamado, atribuir técnico, adicionar comentário e mudar status para Encerrado.
- [ ] Confirmar registro do histórico, gráficos e relatórios.
- [ ] Entrar como usuário comum; verificar que só vê seus chamados e não acessa cadastro de usuários.
- [ ] Entrar como técnico; verificar chamados atribuídos e sem técnico; tentar acessar chamado de outro técnico.
- [ ] Excluir um chamado de teste como administrador; verificar comentários e histórico removidos.
- [ ] Importar coleção Postman, preencher variáveis `base_url`, `email`, `senha` e rodar Listar, Criar, Atualizar, Excluir (a criação salva o ID automaticamente). Não exporte a coleção preenchida com senhas.
- [ ] Reiniciar Apache e MySQL e confirmar que os dados persistem.

## Hospedagem

Importe `banco.sql` no banco fornecido pela hospedagem. Configure as variáveis de ambiente `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASSWORD` ou um arquivo `config.local.php` protegido. Não use root/senha vazia em produção. Crie um administrador pelo terminal ou importe uma conta de demonstração criada localmente, sem dados pessoais. Use HTTPS. Não publique `dados_locais.sql`, credenciais ou backups no GitHub. O `.htaccess` protege arquivos SQL e configuração em Apache com as diretivas habilitadas; confirme que o servidor respeita as regras. Em Nginx, configure o bloqueio equivalente. Antes do deploy, teste as permissões e não exponha credenciais, erros detalhados ou dados reais.

## Validação desta revisão

- 29 arquivos PHP aprovados em `php -l` (PHP 8.4).
- Servidor PHP local: índice redirecionou (302); login carregou (200) e incluiu token CSRF; painel sem sessão redirecionou (302); API sem autenticação retornou 401; exclusão por GET retornou 405; POST sem CSRF retornou 403.
- O ambiente de revisão não disponibiliza servidor MySQL nem driver PDO MySQL. Importação SQL, autenticação no banco, CRUD e testes de perfis ainda precisam ser executados no XAMPP. Não houve deploy nem auditoria completa de segurança.
