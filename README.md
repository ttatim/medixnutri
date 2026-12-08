# MedixNutri

Sistema de gestão para consultório de nutrição.

## Características

- PHP 8.3+
- MySQL
- Orientado a Objetos (sem framework)
- **Sem Composer** (autoloader próprio)
- Autenticação com password_hash
- Gerenciamento de pacientes, dietas, evoluções e recibos
- Geração de PDF de planos alimentares (FPDF)
- Painel administrativo

## Instalação

1. Clone o repositório
2. Crie o banco de dados e importe `sql/schema.sql`
3. Configure as variáveis de ambiente ou edite `src/Config/Database.php` (padrões: localhost, medixnutri, root, sem senha)
4. **Baixe o FPDF** e coloque `fpdf.php` na pasta `lib/` (veja `lib/README.md`)
5. Configure o DocumentRoot do Apache/Nginx para a pasta `public/`
6. Acesse o sistema (usuário padrão: **admin** / senha: **admin123**)

## Estrutura

- `public/` — ponto de entrada e assets
- `src/` — código da aplicação (Models, Controllers, Core, Views)
- `lib/` — bibliotecas externas (FPDF, etc.)
- `sql/` — schema do banco

## Segurança

- Prepared statements (PDO)
- Hash de senhas com bcrypt
- Controle de sessão e roles
