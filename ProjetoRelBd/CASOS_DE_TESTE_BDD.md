# CASOS DE TESTE - Formato BDD (Behavior Driven Development)

**Projeto:** ProjetoRelBd  
**Formato:** Gherkin (Given-When-Then)  
**Data:** 2026-08-17

---

## 1. CASOS DE TESTE - FUNCIONÁRIO

### Feature: Gerenciamento de Funcionários

```gherkin
Feature: Gerenciar Funcionários
  Como um administrador
  Eu quero gerenciar dados de funcionários
  Para manter registros organizados e atualizados

  Background:
    Given que o banco de dados de testes foi resetado
    And que as migrations foram executadas

  # ============ CRIAR FUNCIONÁRIO ============

  Scenario: Criar um novo funcionário com dados válidos
    Given que estou na página de criação de funcionário
    When eu preenchmo o formulário com:
      | Campo  | Valor                    |
      | Nome   | João Silva              |
      | Email  | joao.silva@empresa.com  |
      | Cargo  | Desenvolvedor           |
    And clico em "Salvar"
    Then o funcionário é criado com sucesso
    And vejo a mensagem "Funcionário criado com sucesso."
    And sou redirecionado para a lista de funcionários
    And o novo funcionário aparece na lista

  Scenario: Criar funcionário sem preencher o nome
    Given que estou na página de criação de funcionário
    When eu deixo o campo "Nome" vazio
    And preenchmo o campo "Email" com "teste@empresa.com"
    And clico em "Salvar"
    Then o formulário não é enviado
    And vejo a mensagem de erro "O campo nome é obrigatório"
    And o funcionário NÃO é criado

  Scenario: Criar funcionário com email inválido
    Given que estou na página de criação de funcionário
    When eu preenchmo o formulário com:
      | Campo  | Valor                  |
      | Nome   | Maria Silva            |
      | Email  | email-invalido.com    |
    And clico em "Salvar"
    Then o formulário não é enviado
    And vejo a mensagem de erro "O email deve ser um endereço válido"
    And o funcionário NÃO é criado

  Scenario: Criar funcionário com email duplicado
    Given que existe um funcionário com email "duplicate@empresa.com"
    When eu tento criar outro funcionário com email "duplicate@empresa.com"
    And clico em "Salvar"
    Then o formulário não é enviado
    And vejo a mensagem de erro "Este email já está em uso"
    And apenas um funcionário com esse email existe no banco

  # ============ LISTAR FUNCIONÁRIOS ============

  Scenario: Listar funcionários quando existem registros
    Given que existem 3 funcionários no banco de dados
    When acesso a página de listagem de funcionários
    Then vejo uma tabela com 3 funcionários
    And cada funcionário mostra:
      | Campo           |
      | Nome            |
      | Email           |
      | Cargo           |
      | Data de Criação |
    And vejo opções para editar e deletar cada funcionário

  Scenario: Listar funcionários quando não existem registros
    Given que não existem funcionários no banco de dados
    When acesso a página de listagem de funcionários
    Then a tabela aparece vazia
    And vejo a mensagem "Nenhum funcionário cadastrado"
    And vejo um botão "Criar Novo Funcionário"

  # ============ EDITAR FUNCIONÁRIO ============

  Scenario: Editar funcionário com dados válidos
    Given que existe um funcionário com:
      | Campo | Valor                  |
      | Nome  | Nome Original          |
      | Email | original@empresa.com   |
      | Cargo | Cargo Original         |
    When acesso a página de edição
    And altero os dados para:
      | Campo | Novo Valor             |
      | Nome  | Nome Atualizado        |
      | Email | atualizado@empresa.com |
      | Cargo | Cargo Atualizado       |
    And clico em "Atualizar"
    Then o funcionário é atualizado com sucesso
    And vejo a mensagem "Funcionário atualizado com sucesso."
    And os dados no banco refletem as alterações

  Scenario: Editar email para um que já existe
    Given que existem dois funcionários:
      | Nome   | Email                 |
      | João   | joao@empresa.com      |
      | Maria  | maria@empresa.com     |
    When edito Maria e altero o email para "joao@empresa.com"
    And clico em "Atualizar"
    Then o formulário não é enviado
    And vejo a mensagem de erro "Este email já está em uso"
    And o email de Maria continua sendo "maria@empresa.com"

  Scenario: Permitir manter o mesmo email ao editar
    Given que existe um funcionário com email "inalterado@empresa.com"
    When edito o funcionário e altero apenas o nome
    And mantenho o email "inalterado@empresa.com"
    And clico em "Atualizar"
    Then o funcionário é atualizado com sucesso
    And a validação de email único permite seu próprio email

  # ============ DELETAR FUNCIONÁRIO ============

  Scenario: Deletar um funcionário existente
    Given que existe um funcionário com ID 1
    When clico em "Deletar" para esse funcionário
    And confirmo a ação de deleção
    Then o funcionário é removido do banco de dados
    And vejo a mensagem "Funcionário deletado com sucesso."
    And o funcionário não aparece mais na lista

  Scenario: Tentar deletar funcionário inexistente
    Given que não existe funcionário com ID 999
    When faço uma requisição DELETE para /funcionarios/999
    Then recebo erro HTTP 404
    And vejo a mensagem "Funcionário não encontrado"

  # ============ TESTES DE VALIDAÇÃO ============

  Scenario: Validar campo nome obrigatório
    Given que estou criando um funcionário
    When deixo o campo "Nome" vazio
    Then o campo é marcado como inválido (cor vermelha)
    And a mensagem de erro aparece "Campo obrigatório"

  Scenario: Validar campo email obrigatório
    Given que estou criando um funcionário
    When deixo o campo "Email" vazio
    Then o campo é marcado como inválido
    And a mensagem de erro aparece "Campo obrigatório"

  Scenario: Validar timestamp de criação
    Given que crio um novo funcionário
    When o funcionário é salvo
    Then o campo created_at é preenchido automaticamente
    And o campo updated_at é preenchido automaticamente
    And ambos contêm a data/hora atual
```

---

## 2. CASOS DE TESTE - CNH

```gherkin
Feature: Gerenciar Carteiras Nacionais de Habilitação (CNH)
  Como um administrador
  Eu quero gerenciar dados de CNH dos funcionários
  Para manter registro atualizado de habilitações

  Background:
    Given que o banco de dados de testes foi resetado
    And que existem funcionários cadastrados

  Scenario: Criar CNH para um funcionário
    Given que existe um funcionário "João Silva"
    When eu acesso a página de criar CNH
    And preenchmo com:
      | Campo           | Valor          |
      | Funcionário     | João Silva     |
      | Número CNH      | 12345678901    |
      | Data de Validade| 2030-08-17    |
      | Categoria       | AB             |
    And clico em "Salvar"
    Then a CNH é criada com sucesso
    And está associada ao funcionário correto

  Scenario: Validar número de CNH único
    Given que existe uma CNH com número "12345678901"
    When tento criar outra CNH com o mesmo número
    Then o sistema rejeita
    And mostra mensagem "Número de CNH já existe"

  Scenario: Validar data de validade
    Given que estou criando uma CNH
    When preenchmo a data de validade com "2020-01-01" (data passada)
    Then o sistema rejeita
    And mostra mensagem "CNH vencida"

  Scenario: Listar CNH de um funcionário
    Given que um funcionário possui uma CNH
    When acesso o perfil do funcionário
    Then vejo a CNH associada com:
      | Campo            |
      | Número           |
      | Data de Validade |
      | Categoria        |
      | Status           |
```

---

## 3. CASOS DE TESTE - PROJETO

```gherkin
Feature: Gerenciar Projetos
  Como um gerente
  Eu quero gerenciar projetos
  E associar bairros aos projetos
  Para manter controle sobre alocação geográfica

  Background:
    Given que o banco de dados de testes foi resetado
    And que existem bairros cadastrados

  Scenario: Criar novo projeto
    Given que estou na página de criação de projeto
    When preenchmo:
      | Campo           | Valor              |
      | Nome            | Projeto X          |
      | Descrição       | Descrição detalhada|
      | Data Início     | 2026-09-01         |
      | Data Fim        | 2027-09-01         |
    And clico em "Salvar"
    Then o projeto é criado
    And aparece na lista de projetos

  Scenario: Associar bairros a um projeto
    Given que existe um projeto "Projeto X"
    And que existem 3 bairros cadastrados
    When acesso a página de edição do projeto
    And seleciono os 3 bairros
    And clico em "Atualizar"
    Then os bairros são associados ao projeto
    And ao consultar o projeto, vejo os 3 bairros vinculados

  Scenario: Remover bairro de um projeto
    Given que um projeto possui 3 bairros associados
    When removo um dos bairros
    And clico em "Atualizar"
    Then o bairro é desassociado
    And o projeto passa a ter 2 bairros

  Scenario: Validar datas do projeto
    Given que estou criando um projeto
    When preenchmo:
      | Campo      | Valor      |
      | Data Início| 2027-09-01 |
      | Data Fim   | 2026-09-01 |
    And clico em "Salvar"
    Then o formulário é rejeitado
    And vejo mensagem "Data de término deve ser após a data de início"
```

---

## 4. CASOS DE TESTE - RELACIONAMENTOS

```gherkin
Feature: Relacionamentos entre Modelos
  Como desenvolvedor
  Eu quero que os relacionamentos funcionem corretamente
  Para garantir integridade referencial

  Background:
    Given que o banco de dados de testes foi resetado
    And que as migrations foram executadas

  # ============ FUNCIONÁRIO HAS ONE CNH ============

  Scenario: Funcionário tem uma CNH
    Given que crio um funcionário
    And que crio uma CNH para esse funcionário
    When acesso o funcionário
    Then posso acessar a CNH através de $funcionario->cnh
    And retorna um objeto CNH válido

  Scenario: Deletar funcionário remove CNH associada
    Given que existe um funcionário com CNH
    When deleto o funcionário
    Then a CNH associada também é deletada (cascata)
    And nenhuma orfã fica no banco de dados

  # ============ PROJETO BELONGS TO MANY BAIRRO ============

  Scenario: Projeto tem muitos bairros
    Given que crio um projeto
    And que crio 5 bairros
    And que associo 3 bairros ao projeto
    When acesso $projeto->bairros
    Then retorna uma coleção com 3 bairros
    And cada item é uma instância de Bairro

  Scenario: Bairro tem muitos projetos
    Given que crio um bairro
    And que crio 4 projetos
    And que associo esse bairro a 2 projetos
    When acesso $bairro->projetos
    Then retorna uma coleção com 2 projetos
    And cada item é uma instância de Projeto

  Scenario: Sync de bairros em um projeto
    Given que um projeto tem 3 bairros
    When uso $projeto->bairros()->sync([bairro4, bairro5])
    Then o projeto passa a ter apenas 2 bairros
    And os bairros 1, 2, 3 são desassociados
    And os bairros 4, 5 são associados
```

---

## 5. CASOS DE TESTE - VALIDAÇÃO

```gherkin
Feature: Validação de Dados
  Como usuário
  Eu quero receber mensagens claras de validação
  Para corrigir erros rapidamente

  Background:
    Given que o banco de dados de testes foi resetado

  Scenario Outline: Validar diferentes formatos de email
    Given que estou criando um funcionário
    When preenchmo o campo email com "<email>"
    And clico em "Salvar"
    Then a validação <resultado>

    Examples:
      | email                        | resultado        |
      | usuario@example.com          | passa ✓          |
      | usuario.nome@example.com     | passa ✓          |
      | usuario@domain.co.uk         | passa ✓          |
      | usuario.email.com            | falha ✗          |
      | usuario@                     | falha ✗          |
      | @example.com                 | falha ✗          |
      | usuario @example.com         | falha ✗          |

  Scenario Outline: Validar comprimento de nome
    Given que estou criando um funcionário
    When preenchmo nome com "<nome>"
    And clico em "Salvar"
    Then a validação <resultado>

    Examples:
      | nome                  | resultado |
      | João Silva            | passa ✓   |
      | M                     | falha ✗   |
      | <nome com 256 chars>  | falha ✗   |

  Scenario: Validar mensagens de erro em português
    Given que submeto um formulário com dados inválidos
    Then todas as mensagens de erro aparecem em português claro
    And as mensagens indicam exatamente qual campo está errado
    And sugerem como corrigir se possível
```

---

## 6. CASOS DE TESTE - PERFORMANCE

```gherkin
Feature: Performance e Escalabilidade
  Como administrador do sistema
  Eu quero que o sistema tenha boa performance
  Para garantir experiência do usuário

  Scenario: Listar 1000 funcionários em menos de 1 segundo
    Given que existem 1000 funcionários no banco
    When acesso a página de listagem
    Then a página carrega em menos de 1 segundo
    And vejo paginação com 50 itens por página
    And posso navegar entre páginas rapidamente

  Scenario: Teste de stress - múltiplas requisições simultâneas
    Given que 10 usuários tentam criar funcionários simultaneamente
    When cada um submete um formulário diferente
    Then todos os 10 funcionários são criados
    And nenhum erro de concorrência ocorre
    And o sistema mantém integridade dos dados

  Scenario: Consulta de relacionamentos é otimizada
    Given que existem 1000 projetos
    And cada projeto tem 10 bairros
    When executo uma query que lista projetos com bairros
    Then a query é executada em menos de 500ms
    And não há queries N+1 (lazy loading problemático)
```

---

## 7. CASOS DE TESTE - SEGURANÇA

```gherkin
Feature: Segurança
  Como administrador
  Eu quero que o sistema seja seguro
  Para proteger dados dos funcionários

  Scenario: Prevenir SQL Injection
    Given que estou no formulário de busca
    When submeto a entrada: "' OR '1'='1"
    Then o sistema não é afetado
    And nenhum dado não autorizado é exibido

  Scenario: Prevenir XSS (Cross-Site Scripting)
    Given que estou criando um funcionário
    When preenchmo nome com: "<script>alert('xss')</script>"
    And submeto o formulário
    Then o script NÃO é executado
    And o nome é armazenado como texto literal
    And ao exibir, mostra como texto e não executa

  Scenario: Autenticação obrigatória
    Given que não estou autenticado
    When tento acessar /funcionarios
    Then sou redirecionado para login
    And não consigo acessar dados
```

---

## 8. CASOS DE TESTE - REGRESSÃO

```gherkin
Feature: Regressão - Casos Críticos que Não Podem Quebrar
  Como QA
  Eu quero executar testes de regressão
  Para garantir que correções não quebram funcionalidades existentes

  Scenario: CRUD de Funcionário continua funcionando
    Given que o sistema foi atualizado
    When executo os testes de CRUD de Funcionário
    Then criar funcionário continua funcionando
    And listar funcionário continua funcionando
    And editar funcionário continua funcionando
    And deletar funcionário continua funcionando

  Scenario: Validações continuam funcionando
    Given que o sistema foi atualizado
    When submeto formulários inválidos
    Then email inválido é rejeitado
    And campos obrigatórios são validados
    And unicidade de email é mantida

  Scenario: Relacionamentos continuam funcionando
    Given que o sistema foi atualizado
    When acesso relacionamentos entre modelos
    Then Funcionário tem uma CNH
    And Projeto tem muitos Bairros
    And Bairro tem muitos Projetos

  Scenario: Mensagens de sucesso/erro continuam em português
    Given que o sistema foi atualizado
    When executo operações bem-sucedidas
    Then as mensagens aparecem em português
    And estão corretas e legíveis
```

---

## 9. MAPEAMENTO DE CENÁRIOS POR PRIORIDADE

### Prioridade Crítica (Deve passar sempre)

- [x] Criar funcionário com dados válidos
- [x] Validar email obrigatório
- [x] Validar nome obrigatório
- [x] Email deve ser único
- [x] Editar funcionário com sucesso
- [x] Deletar funcionário
- [x] Listar funcionários
- [ ] Funcionário-CNH relacionamento
- [ ] Projeto-Bairro relacionamento

### Prioridade Alta

- [x] Validar formato de email
- [ ] Validar data de validade CNH
- [ ] Validar intervalo de datas Projeto
- [ ] Listar com paginação
- [ ] Buscar funcionário por ID

### Prioridade Média

- [ ] Exportar dados para CSV/PDF
- [ ] Filtros avançados
- [ ] Ordenação customizada
- [ ] Relatórios

### Prioridade Baixa

- [ ] Temas/Personalizações visuais
- [ ] Multilíngue
- [ ] Dark mode

---

## 10. COMANDOS PARA EXECUTAR OS TESTES

### Executar todos os cenários

```bash
# Via PHPUnit diretamente
php artisan test

# Com output verboso
php artisan test --verbose

# Com todos os detalhes
php artisan test --testdox
```

### Executar por tipo

```bash
# Apenas testes unitários
php artisan test tests/Unit

# Apenas testes de feature
php artisan test tests/Feature

# Apenas testes de validação
php artisan test tests/Unit/Validation
```

### Executar com cobertura

```bash
php artisan test --coverage

# HTML report
php artisan test --coverage-html coverage/
```

---

**Documento Controlado | Versão 1.0 | Data: 2026-08-17**

*Para adicionar novos casos de teste, seguir o formato Gherkin proposto.*
