# Módulo de Serviços (MapOS)

Este documento detalha as funcionalidades e a estrutura técnica do módulo de **Serviços** do sistema MapOS.

---

## 1. Visão Geral

O módulo de **Serviços** permite gerenciar o catálogo de serviços oferecidos pela empresa. Esses serviços podem ser vinculados a **Ordens de Serviço (OS)** para precificar a mão de obra ou tarefas executadas.

---

## 2. Funcionalidades Principais

*   **Listagem e Gerenciamento**: Exibe os serviços cadastrados em formato de tabela com paginação. Permite buscar serviços por nome ou descrição.
*   **Cadastro (Adicionar)**: Permite registrar novos serviços informando Nome, Preço (com máscara monetária) e Descrição.
*   **Edição (Atualizar)**: Permite alterar as informações de um serviço já cadastrado.
*   **Exclusão (Remover)**: Remove um serviço do catálogo. Para manter a consistência do banco de dados, a exclusão remove também os vínculos na tabela de relacionamento com as Ordens de Serviço (`servicos_os`).

---

## 3. Estrutura do Banco de Dados

O módulo interage diretamente com duas tabelas do banco de dados (`banco.sql`):

### Tabela `servicos`
Armazena o cadastro básico do serviço.
*   `idServicos` (INT, PK, Auto Increment): Identificador único do serviço.
*   `nome` (VARCHAR(45)): Nome do serviço (Obrigatório).
*   `descricao` (VARCHAR(45)): Descrição breve do serviço (Opcional).
*   `preco` (DECIMAL(10,2)): Preço cobrado pelo serviço (Obrigatório).

### Tabela `servicos_os`
Tabela de relacionamento que associa serviços a uma determinada Ordem de Serviço (OS).
*   `idServicos_os` (INT, PK, Auto Increment)
*   `servico` (VARCHAR(80))
*   `quantidade` (DOUBLE)
*   `preco` (DECIMAL(10,2))
*   `os_id` (INT, FK referenciando `os.idOs`)
*   `servicos_id` (INT, FK referenciando `servicos.idServicos`)
*   `subTotal` (DECIMAL(10,2))

---

## 4. Estrutura de Código (Funções e Métodos)

O comportamento do módulo de Serviços é controlado pelos arquivos do MVC:

### 4.1. Controller: [Servicos.php](file:///C:/xampp/htdocs/application/controllers/Servicos.php)

*   `__construct()`: Inicializa o controller, carrega o helper de formulários, o model `Servicos_model` e define a variável de menu ativa.
*   `index()`: Método padrão que redireciona para a função `gerenciar()`.
*   `gerenciar()`:
    *   Valida a permissão `vServico`.
    *   Configura e inicializa a paginação.
    *   Busca os registros usando filtro de pesquisa (se fornecido).
    *   Renderiza a view principal de listagem (`servicos/servicos`).
*   `adicionar()`:
    *   Valida a permissão `aServico`.
    *   Aplica regras de validação no formulário (`nome` e `preco` obrigatórios).
    *   Formata o preço recebido (removendo formatação de milhar/decimal).
    *   Insere no banco de dados e registra uma entrada no log de auditoria.
    *   Renderiza a view `servicos/adicionarServico`.
*   `editar()`:
    *   Valida se o ID fornecido no segmento da URL é válido.
    *   Valida a permissão `eServico`.
    *   Aplica a validação e processa a atualização dos dados do serviço.
    *   Registra a alteração no log de auditoria.
    *   Renderiza a view `servicos/editarServico`.
*   `excluir()`:
    *   Valida a permissão `dServico`.
    *   Obtém o ID do serviço enviado via POST.
    *   Remove as associações do serviço em `servicos_os` para evitar falha de chave estrangeira.
    *   Remove o serviço da tabela `servicos`.
    *   Registra a remoção no log de auditoria.
    *   Redireciona para o gerenciamento.

### 4.2. Model: [Servicos_model.php](file:///C:/xampp/htdocs/application/models/Servicos_model.php)

*   `get($table, $fields, $where, $perpage, $start, $one, $array)`: Recupera registros da tabela de serviços respeitando paginação, ordenação decrescente e busca textual (`nome` ou `descricao`).
*   `getById($id)`: Retorna um único registro pelo seu identificador `idServicos`.
*   `add($table, $data)`: Insere um novo serviço na tabela.
*   `edit($table, $data, $fieldID, $ID)`: Atualiza os dados de um serviço específico.
*   `delete($table, $fieldID, $ID)`: Remove um registro baseado na coluna identificadora e no valor correspondente.
*   `count($table)`: Retorna a quantidade total de registros para cálculo da paginação.

---

## 5. Permissões de Acesso

O controle de acesso é gerenciado através do sistema de permissões do MapOS:
*   `vServico`: Visualizar a lista de serviços.
*   `aServico`: Adicionar novos serviços.
*   `eServico`: Editar serviços existentes.
*   `dServico`: Excluir serviços.
