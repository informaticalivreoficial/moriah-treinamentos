# Instruções do projeto Moriah Treinamentos

Este repositório é o sistema Laravel da **Moriah Treinamentos** (site + painel admin
de academia). O agente especializado do projeto está em
`.opencode/agents/moriah-laravel.md` e o histórico de mudanças em `HISTORICO.md`.

## Regras rápidas

- Use **Laravel Sail** para tudo: `./vendor/bin/sail composer|artisan|test|npm`.
  O host não tem `pdo_mysql` e o `AppServiceProvider` consulta o banco no boot.
- Suba o ambiente antes: `./vendor/bin/sail up -d`.
- Mantenha a estrutura legada do Laravel 10 (Kernel, Handler, providers em
  `config/app.php`); Laravel 11+ a suporta. Não migre o esqueleto sem pedido.
- Preserve rotas, views, namespaces e compatibilidade com o banco existente.
- Rode `./vendor/bin/sail test` após mudanças e `optimize:clear` ao mexer em config.
- Atualizações de versão: uma major por commit, pacotes de terceiros atualizados e
  substituições documentadas em `HISTORICO.md`.
- Nunca versione `.env`, credenciais, `vendor`, `node_modules` ou arquivos gerados.
