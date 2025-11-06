# Sistema de Cadastro de Localidades

## Descrição

Sistema web desenvolvido em PHP para gerenciamento de dados geográficos, permitindo o cadastro e consulta de Estados (UF), Cidades e Bairros. O sistema possui uma estrutura relacional completa, com formulários de cadastro e relatórios detalhados.

PS.:Sei que foi pedido apenas o gerenciamento de UFs e Cidades, mas decidi fazer de bairros também, para ver se conseguiria, e deu certo.

## Estrutura

```
config/
    database.php       # Conecta c/ o banco
forms/
    cadastro_estado.php   # Form cadastro estado
    cadastro_cidade.php   # Form cadastro cidades
    cadastro_bairro.php   # Form cadastro bairros
reports/
    relatorio_estados.php # Relatório estados
    relatorio_cidades.php # Relatório cidades
    relatorio_bairros.php # Relatório bairros
    relatorio_geral.php   # Relatório geral
database.sql           # .sql para a configuração do BD
index.php             # Index, pagina home
README.md             # Documentação
```

## Estrutura do BD

### Tabela: estados

- **id**: inteiro, identificador único (chave primária)
- **nome**: texto, nome do estado
- **uf**: texto(max 2 chars), sigla do estado
- **created_at**: data/hora do cadastro

### Tabela: cidades

- **id**: inteiro, identificador único (chave primária)
- **nome**: texto, nome da cidade
- **estado_id**: inteiro, referência ao estado (chave estrangeira)
- **created_at**: data/hora do cadastro

### Tabela: bairros

- **id**: inteiro, identificador único (chave primária)
- **nome**: texto, nome do bairro
- **cidade_id**: inteiro, referência à cidade (chave estrangeira)
- **created_at**: data/hora do cadastro

## Relacionamentos

1. Cidade → Estado (Muitos pra 1)

   - Uma cidade pertence a um estado
   - Um estado pode ter várias cidades

2. Bairro → Cidade (Muitos pra 1)
   - Um bairro pertence a uma cidade
   - Uma cidade pode ter vários bairros

### Formulários de Cadastro

1. **Cadastro de Estado**

   - Nome do estado
   - Sigla (UF)
   - Validação de dados
   - Feedback de sucesso/erro
   - Lista de estados cadastrados

2. **Cadastro de Cidade**

   - Nome da cidade
   - Seleção do estado
   - Validação de dados
   - Feedback de sucesso/erro
   - Lista de cidades cadastradas

3. **Cadastro de Bairro**
   - Nome do bairro
   - Seleção do estado e cidade
   - Atualização dinâmica da lista de cidades
   - Validação de dados
   - Feedback de sucesso/erro
   - Lista de bairros cadastrados

### Relatórios

1. **Relatório de Estados**

   - Listagem completa dos estados
   - Informações de cadastro
   - Ordenação por UF

2. **Relatório de Cidades**

   - Listagem de cidades com seus respectivos estados
   - Data de cadastro
   - Ordenação por estado/cidade

3. **Relatório de Bairros**

   - Listagem de bairros com suas respectivas cidades e estados
   - Data de cadastro
   - Ordenação hierárquica

4. **Relatório Geral**
   - Estatísticas totais do sistema
   - Contagem de registros por tipo
   - Visualização consolidada dos dados

### Commit 1

Criação dos formulários de cadastro

### Commit 2

Criação dos relatórios

### Commit 3

Criação da pagina inicial, script do BD e configuração do DB

### Commit 4

Criação do README com a documentação do projeto
