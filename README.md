# FishHunt Manager
Foi desenvolvido nesse projeto um gerenciador de estoque de uma empresa voltada para o público da caça, onde é possível alterar, excluir, criar e gerenciar categorias, fornecedores,
produtos e promoções.


## Tecnologias utilizadas

- PHP puro com PDO
- MySQL
- HTML5, CSS3 e Bootstrap 5
- JavaScript simples para confirmações e experiência da interface
- Mermaid para representação do DER na documentação
- Laragon para ambiente local

## Como executar no Laragon

1. Copie a pasta do projeto para `C:\laragon\www\fishhunt-manager`.
2. Inicie Apache e MySQL pelo Laragon.
3. Crie o banco importando o arquivo [database/database.sql](database/database.sql).
4. Ajuste as credenciais em [config/database.php](config/database.php), se necessário.
5. Acesse uma das opções:
   - `http://fishhunt.test`
   - `http://localhost:8080/fishhunt-manager`

Para usar DNS local no Laragon, crie o host virtual `fishhunt.test` apontando para a pasta do projeto. O arquivo [.htaccess](.htaccess) inclui `Options -Indexes` para impedir listagem de diretórios.

---Aproveite ;)

## Estrutura de pastas

```PROJETO06-2026
fishhunt-manager/
|---assets/
|   |-- css/style.css
│   |__ js/app.js
|--- config/database.php
|--- database/database.sql
|--- includes/
|   |-- footer.php
|   |-- header.php
|   |-- menu.php
|   |__ messages.php
|---pages/
|   |-- categorias.php
|   |-- fornecedores.php
|   |-- produtos.php
|   |__ promocoes.php
|---src/functions.php
|---.htaccess
|---index.php
|____________________README.md
```

## DER da aplicação

```DER diagrama

    CATEGORIA ||--o{ PRODUTO : classifica
    FORNECEDOR ||--o{ PRODUTO : fornece
    PRODUTO ||--o{ PRODUTO_PROMOCAO : participa
    PROMOÇÃO ||--o{ PRODUTO_PROMOCAO : possui

    CATEGORIA {
        int id_categoria PK
        varchar nome
        text descricao
    }

    FORNECEDOR {
        int id_fornecedor PK
        varchar nome
        varchar email
        varchar telefone
    }

    PRODUTO {
        int id_produto PK
        varchar nome
        text descricao
        decimal preco
        int quantidade_estoque
        int id_categoria FK
        int id_fornecedor FK
    }

    PROMOÇÃO {
        int id_promocao PK
        varchar nome
        decimal percentual_desconto
        date data_inicio
        date data_fim
    }

    PRODUTO_PROMOÇÃO {
        int id_produto PK, FK
        int id_promocao PK, FK
    }
```

## Relacionamentos

- Uma categoria possui muitos produtos, e cada produto pertence obrigatoriamente a uma categoria.
- Um fornecedor fornece muitos produtos, e cada produto pertence obrigatoriamente a um fornecedor.
- Produtos e promoções possuem relacionamento muitos para muitos, implementado obrigatoriamente pela tabela intermediária `produto_promocao`.

## Funcionalidades

- CRUD completo de categorias.
- CRUD completo de fornecedores.
- CRUD completo de produtos.
- CRUD completo de promoções.
- Associação de produtos a promoções.
- Pesquisa de produtos por nome.
- Filtros por categoria, fornecedor e faixa de preço.
- Mensagens amigáveis de sucesso, aviso e erro.
- Validações de regra de negócio antes da gravação no banco.
- Dados recuperados diretamente do MySQL com PDO.

## Componentes Bootstrap usados

- Navbar
- Cards
- Modal
- Alerts
- Tables
- Forms
- Badges

## Configuração do banco de dados

O banco se chama `fishhunt_manager`. Para importar:

```sql
SOURCE caminho/para/database/database.sql;
```

Ou utilize o phpMyAdmin do Laragon e importe o arquivo SQL.

## Conceitos de redes e infraestrutura contemplados

- Compatibilidade com DNS local `fishhunt.test`.
- Possibilidade de execução pela porta 8080.
- Banco configurado em arquivo central, permitindo trocar host, IP, usuário e senha.
- Conexão modularizada por `getConnection(array $config = DB_CONFIG)`, sem uso de variável global.
- `.htaccess` com bloqueio de listagem de diretórios.
- Documentação orientada para ambiente local e futura hospedagem PHP/MySQL.

## Checklist da avaliação

- DER apresentado: contemplado no README com Mermaid.
- Tabelas suficientes: cinco tabelas principais.
- Chaves primárias: definidas em todas as tabelas.
- Chaves estrangeiras: produto com categoria/fornecedor e tabela N:N com produto/promoção.
- Relacionamento N:N: `produto_promocao`.
- Proibir listagem de diretórios: `.htaccess`.
- Porta 8080: instruções de execução documentadas.
- DNS local: `fishhunt.test` documentado.
- Banco com IP fixo: configurável em `config/database.php`.
- Aplicação e banco em máquinas separadas: suportado pela alteração do host no PDO.
- Layout dinâmico com PHP: includes reutilizáveis.
- Template com PHP: `header.php`, `menu.php`, `footer.php`.
- Bootstrap e componentes: Navbar, Cards, Modal e outros.
- Conexão com banco: PDO centralizado.
- Dados recuperados e demonstrados na tela: consultas SQL em todas as páginas.
- IF, WHILE, FOREACH: utilizados no código.
- Arrays: usados em filtros, validações, mensagens e pesquisa estruturada.
- Funções com parâmetros e retorno: `src/functions.php`, incluindo conexão sem variável global.
- Pesquisa/filtro: página de produtos com consulta SQL e demonstração adicional em array via `filterProductsArray()`.
- Regras de negócio com condicionais: validações antes de inserir/editar.

Esse projeto foi desenvolvido por Mim: 

  ## Vitor Rafael Teixeira da Silva - Valeu por acompanhar, TMJJ \o/

  - A ideia dessa criação veio do meu contato diário com o programa Magento. Ao receber a Avaliação da Faculdade, minha vontade foi iniciar a produção de um gerenciador.
