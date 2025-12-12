# INFO-CEL ASSISTEC (TÉC PK)

Aplicação mobile-first estilo app para gestão de assistência técnica com PHP + MySQL + Tailwind CDN + PWA.

## Requisitos
- PHP >= 7.4 (recomendado 8.x) com extensões PDO MySQL
- MySQL >= 5.7
- Composer (para instalar Dompdf e dependências)
- Servidor web com HTTPS habilitado

## Instalação
1. Clone o projeto e copie os arquivos para o host.
2. Crie o banco e execute o script:
   ```bash
   mysql -u root -p -e "CREATE DATABASE tec_pk CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   mysql -u root -p tec_pk < db_schema.sql
   ```
3. Gere o hash da senha inicial em PHP e substitua `<INSIRA_HASH_AQUI>` em `db_schema.sql` ou rode um UPDATE manual:
   ```php
   <?php echo password_hash('Uzzxpmg00', PASSWORD_DEFAULT); ?>
   ```
   Depois:
   ```bash
   mysql -u root -p tec_pk -e "UPDATE users SET senha_hash='<HASH_AQUI>' WHERE email='almeidampatrick94@gmail.com';"
   ```
4. Configure credenciais em `src/db.php` ou via variáveis de ambiente `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`.
5. Instale dependências para PDF:
   ```bash
   composer install
   ```
6. Configure virtual host HTTPS. Em produção, defina `display_errors=Off` no php.ini e force HTTPS para que cookies `secure` funcionem.
7. Sirva a pasta pública (raiz) e confirme que `assets/manifest.json` e `assets/service-worker.js` são acessíveis.

## PWA / Offline
- O manifest já está configurado. Acesse pelo mobile e use "Adicionar à tela inicial".
- O service worker faz cache dos assets base; requisições `/api/*` são sempre network-first sem cache.
- End-point `/api/sync_offline.php` recebe dados coletados no IndexedDB quando o app voltar online. Em caso de número de OS duplicado, o endpoint retorna `conflict=true` para tratamento manual.

## Garantia
- Backend calcula `data_expiracao_garantia` via mapeamento: Sem garantia (NULL), 30 dias, 3 meses, 6 meses, 1 ano.
- `status_garantia` é definido para `sem`, `vigente` ou `vencida` comparando com `CURDATE()`.
- Rode `php scripts/update_garantias.php` diariamente via cron para recalcular:
  ```bash
  0 3 * * * /usr/bin/php /var/www/html/scripts/update_garantias.php >> /var/log/garantias.log 2>&1
  ```

## Backup
- Use `php scripts/backup_db.php > /caminho/seguro/backup.sql` e agende no cron:
  ```bash
  30 2 * * * /usr/bin/php /var/www/html/scripts/backup_db.php > /backups/tec_pk_$(date +\%F).sql
  ```

## Operação de estoque e transações
- As APIs de OS usam transações e conferem estoque com `UPDATE ... WHERE quantidade >= :q`. Em caso de falha, o processo faz rollback.

## Conversão de datas
- Frontend envia datas no formato `DD/MM/YYYY`; o backend converte com `convert_date_to_mysql` antes de inserir.

## APIs principais (todas exigem sessão válida + CSRF)
- `POST /api/login.php` – autenticação.
- `POST /api/register.php` – criar usuário (apenas admin).
- `POST /api/os_create.php`, `POST /api/os_update.php`, `GET /api/os_list.php`, `GET /api/os_delete.php`.
- `GET /api/os_export_pdf.php?id=ID` – gera PDF via Dompdf.
- `POST /api/upload_image.php` – valida tipo e tamanho, salva renomeado.
- `POST /api/clientes_api.php`, `POST /api/marcas_api.php`, `POST /api/estoque_api.php`, `GET /api/financeiro_api.php`.
- `POST /api/sync_offline.php` – converte `temp_id` em `real_id` após sucesso.

## Segurança
- PDO com prepared statements em todos endpoints.
- CSRF token de sessão em formulários e cabeçalhos.
- Sessões com `httponly`, `secure` e `samesite=Lax`; habilitar HTTPS.
- Rate limit simples via `login_attempts` (lockout após 5 falhas em 15 minutos).
- Uploads validam MIME e tamanho; arquivos são renomeados e guardados em `uploads/` (adicione `.htaccess` se usar Apache para proteger listagem).

## UI
- Paleta obrigatória aplicada (preto, cinza escuro, cinza claro, branco).
- Layout mobile-first com barra inferior fixa, atalhos rápidos e suporte a tema escuro.
- Indicadores de garantia: ⚫ sem, 🟢 vigente, 🔴 vencida.

## Testes recomendados
- Login com usuário seed.
- Criar cliente, OS com fotos e assinatura.
- Conferir exportação PDF em `/api/os_export_pdf.php`.
- Validar baixa de estoque ao adicionar peças na OS.
- Conferir relatórios e export CSV.
- Testar offline (desligue rede, crie OS offline no front, envie para `/api/sync_offline.php`).

## Integração WhatsApp
- Links `https://wa.me/55<numero>` nos perfis de clientes e OS para click-to-chat.

## Estrutura
Consulte os arquivos PHP principais na raiz (login, dashboard, OS) e os helpers em `src/`. PWA: `assets/manifest.json` e `assets/service-worker.js`.
