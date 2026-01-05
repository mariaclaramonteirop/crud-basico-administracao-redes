# CRUD Básico – Orkut Clone e Portfólio

Dois mini apps PHP + MySQL:
- orkut-clone: login/registro, perfil (nome/sobre), mural de recados (CRUD do autor), sessão.
- portfolio: CRUD de projetos (título, descrição, link).

## Pré-requisitos
- PHP 8+ com extensão mysqli.
- MySQL/MariaDB acessível (ex.: localhost com usuário root).

## Banco de dados
1. Ajuste credenciais em orkut-clone/config.php e portfolio/config.php se não usar root sem senha.
2. Crie bases e tabelas (executar na raiz do projeto):

```sh
mysql -u root -p < orkut-clone/schema.sql
mysql -u root -p < portfolio/schema.sql
```

O orkut-clone já cria a base se faltar, mas as tabelas vêm pelo schema.sql.

## Executar (PHP embutido)
Em terminais separados:

```sh
cd orkut-clone
php -S localhost:8000
```
Acesse: http://localhost:8000/login.php

```sh
cd portfolio
php -S localhost:8001
```
Acesse: http://localhost:8001/

## Executar (Apache/Nginx)
- Defina DocumentRoot para cada pasta ou crie dois VirtualHosts/aliases (ex.: /orkut-clone e /portfolio).
- Certifique-se de que o PHP está habilitado e que o usuário do servidor consegue acessar os arquivos.

## Uso rápido
- Orkut clone: crie uma conta em login.php; edite perfil; publique recados; só o autor edita/exclui os seus.
- Portfólio: adicione projetos pelo formulário; edite/exclua no próprio cartão.

## Erros comuns
- 404 na raiz: verifique se o servidor está apontando para a pasta correta ou use o subcaminho (/orkut-clone ou /portfolio).
- Unknown database: rode os schemas ou deixe o orkut-clone criar a base, depois aplique o schema para tabelas.
- Conexão MySQL: ajuste host/usuário/senha/porta em config.php.
