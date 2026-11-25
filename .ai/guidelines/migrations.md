# Diretrizes de Migrations (Migrations Guidelines)

## Proibição de Execução Automática de Migrations

- **Nunca execute migrations automaticamente** (`php artisan migrate`, `php artisan migrate:fresh`, `php artisan migrate:rollback`, etc.) por conta própria após criá-las.
- A execução de comandos de migration é terminantemente proibida sem autorização expressa prévia do usuário.

## Apresentação Obrigatória do Código da Migration

- Sempre que uma migration for criada ou modificada:
  1. Mostre para o usuário exatamente como o arquivo da migration ficou (código completo ou trechos relevantes com o link do arquivo).
  2. Explique brevemente as tabelas, colunas, tipos de dados, chaves estrangeiras e índices definidos.

## Pergunta de Confirmação Obrigatória

- Após apresentar a migration criada, **sempre pergunte** de forma clara e direta se o usuário deseja que ela seja executada ou se prefere executá-la por conta própria.
