# PLANO DE TESTES - Sistema de Gestão de Recursos Humanos

**Projeto:** ProjetoRelBd  
**Data de Criação:** 2026-08-17  
**Versão:** 1.0  
**Responsável:** Equipe de Qualidade

---

## 1. OBJETIVO

Definir uma estratégia abrangente de testes para validar a qualidade, confiabilidade e funcionalidade do Sistema de Gestão de Recursos Humanos, garantindo que todos os requisitos funcionais e não-funcionais sejam atendidos antes do deploy em produção.

---

## 2. ESCOPO DO PROJETO

### 2.1 Funcionalidades Principais

| Módulo | Descrição |
|--------|-----------|
| **Funcionários** | Gerenciamento de dados de funcionários (CRUD) |
| **CNH** | Gestão de Carteiras Nacionais de Habilitação |
| **Secretarias** | Cadastro e manutenção de secretarias |
| **Projetos** | Gerenciamento de projetos |
| **Pessoas** | Gerenciamento de dados de pessoas |
| **Bairros** | Cadastro de bairros (com relacionamento muitos-para-muitos com projetos) |

### 2.2 Tecnologias Utilizadas

- **Framework:** Laravel (PHP)
- **Banco de Dados:** SQLite (testes), PostgreSQL/MySQL (produção)
- **Ferramenta de Testes:** PHPUnit
- **ORM:** Eloquent
- **Validação:** Regras de validação do Laravel

---

## 3. ESTRATÉGIA DE TESTES

### 3.1 Níveis de Testes

```
┌─────────────────────────────────────┐
│     TESTES UNITÁRIOS (Unit)         │
│  - Modelos                          │
│  - Métodos isolados                 │
│  - Validações                       │
└─────────────────────────────────────┘
              ▼
┌─────────────────────────────────────┐
│  TESTES DE INTEGRAÇÃO (Feature)     │
│  - Controllers                      │
│  - Fluxos CRUD                      │
│  - Relacionamentos                  │
└─────────────────────────────────────┘
              ▼
┌─────────────────────────────────────┐
│   TESTES DE ACEITAÇÃO (End-to-End)  │
│  - Fluxos completos                 │
│  - Validações de negócio            │
│  - Casos excecionais                │
└─────────────────────────────────────┘
```

### 3.2 Tipos de Testes

| Tipo | Descrição | Cobertura |
|------|-----------|-----------|
| **Testes Unitários** | Validam unidades isoladas (modelos, métodos) | 70-80% |
| **Testes de Integração** | Validam integração entre componentes | 60-70% |
| **Testes de Validação** | Validam regras de negócio e validadores | 100% |
| **Testes de Relacionamentos** | Validam associações entre modelos | 100% |
| **Testes de API** | Validam endpoints HTTP | 80-90% |

---

## 4. ESTRATÉGIA DE COBERTURA

### 4.1 Áreas Críticas (Prioridade Alta - 100% Cobertura)

- ✅ Validação de entrada de dados (email, tipos de dados)
- ✅ Operações CRUD (Create, Read, Update, Delete)
- ✅ Relacionamentos entre modelos
- ✅ Regras de negócio críticas
- ✅ Autenticação e autorização

### 4.2 Áreas Importantes (Prioridade Média - 80% Cobertura)

- ✅ Fluxos de edição
- ✅ Tratamento de erros
- ✅ Validações de unicidade
- ✅ Listagem e paginação

### 4.3 Áreas Complementares (Prioridade Baixa - 50% Cobertura)

- ✅ Telas (views)
- ✅ Formatação de dados
- ✅ Mensagens de sucesso/erro

---

## 5. ESTRUTURA DE TESTES

### 5.1 Organização de Diretórios

```
tests/
├── Unit/
│   ├── Models/
│   │   ├── FuncionarioTest.php
│   │   ├── CnhTest.php
│   │   ├── ProjetoTest.php
│   │   ├── SecretariaTest.php
│   │   ├── BairroTest.php
│   │   └── UserTest.php
│   └── Validation/
│       └── RequestValidationTest.php
│
├── Feature/
│   ├── Http/
│   │   ├── FuncionarioControllerTest.php
│   │   ├── CnhControllerTest.php
│   │   ├── ProjetoControllerTest.php
│   │   ├── SecretariaControllerTest.php
│   │   └── BairroControllerTest.php
│   └── Api/
│       └── EndpointTest.php
│
└── Fixtures/
    └── factories.php
```

---

## 6. CRONOGRAMA DE TESTES

### 6.1 Fases de Execução

#### **FASE 1: Testes Unitários - Modelos (1-2 semanas)**

| Tarefa | Duração | Data Início | Data Fim | Status |
|--------|---------|------------|----------|--------|
| Análise e Planejamento | 2 dias | 2026-08-17 | 2026-08-18 | ⏳ |
| Testes do Modelo Funcionario | 2 dias | 2026-08-19 | 2026-08-20 | ⏳ |
| Testes do Modelo CNH | 2 dias | 2026-08-21 | 2026-08-22 | ⏳ |
| Testes do Modelo Projeto | 2 dias | 2026-08-23 | 2026-08-24 | ⏳ |
| Testes do Modelo Secretaria | 1 dia | 2026-08-25 | 2026-08-25 | ⏳ |
| Testes do Modelo Bairro | 1 dia | 2026-08-26 | 2026-08-26 | ⏳ |
| Revisão e Correção | 2 dias | 2026-08-27 | 2026-08-28 | ⏳ |

#### **FASE 2: Testes de Integração - Controllers (2-3 semanas)**

| Tarefa | Duração | Data Início | Data Fim | Status |
|--------|---------|------------|----------|--------|
| Testes FuncionarioController | 3 dias | 2026-08-31 | 2026-09-02 | ⏳ |
| Testes CnhController | 3 dias | 2026-09-03 | 2026-09-05 | ⏳ |
| Testes ProjetoController | 3 dias | 2026-09-06 | 2026-09-08 | ⏳ |
| Testes SecretariaController | 2 dias | 2026-09-09 | 2026-09-10 | ⏳ |
| Testes BairroController | 2 dias | 2026-09-11 | 2026-09-12 | ⏳ |
| Testes de Relacionamentos | 2 dias | 2026-09-13 | 2026-09-14 | ⏳ |
| Revisão e Correção | 2 dias | 2026-09-15 | 2026-09-16 | ⏳ |

#### **FASE 3: Testes de Validação (1 semana)**

| Tarefa | Duração | Data Início | Data Fim | Status |
|--------|---------|------------|----------|--------|
| Testes de Validação de Email | 1 dia | 2026-09-17 | 2026-09-17 | ⏳ |
| Testes de Campos Obrigatórios | 1 dia | 2026-09-18 | 2026-09-18 | ⏳ |
| Testes de Unicidade | 1 dia | 2026-09-19 | 2026-09-19 | ⏳ |
| Testes de Limites e Formatos | 1 dia | 2026-09-20 | 2026-09-20 | ⏳ |
| Revisão e Correção | 1 dia | 2026-09-21 | 2026-09-21 | ⏳ |

#### **FASE 4: Testes de Aceitação e Regression (1-2 semanas)**

| Tarefa | Duração | Data Início | Data Fim | Status |
|--------|---------|------------|----------|--------|
| Testes End-to-End Funcionários | 2 dias | 2026-09-22 | 2026-09-23 | ⏳ |
| Testes End-to-End CNH | 2 dias | 2026-09-24 | 2026-09-25 | ⏳ |
| Testes End-to-End Projetos | 2 dias | 2026-09-26 | 2026-09-27 | ⏳ |
| Testes de Performance | 1 dia | 2026-09-28 | 2026-09-28 | ⏳ |
| Testes de Regression | 2 dias | 2026-09-29 | 2026-09-30 | ⏳ |
| Relatório Final | 1 dia | 2026-10-01 | 2026-10-01 | ⏳ |

---

## 7. CASOS DE TESTE

### 7.1 Módulo: Funcionários

#### Testes Unitários (Model)

```gherkin
Funcionalidade: Modelo de Funcionário

  Cenário: Criar funcionário com dados válidos
    Dado que tenho dados válidos de um funcionário
    Quando eu criar um novo funcionário
    Então o funcionário deve ser salvo no banco de dados
    E deve ter um ID gerado automaticamente

  Cenário: Validar campo nome obrigatório
    Dado que tenho dados de um funcionário SEM nome
    Quando eu tentar criar o funcionário
    Então deve gerar erro de validação
    E o funcionário NÃO deve ser criado

  Cenário: Validar email único
    Dado que existe um funcionário com email "teste@email.com"
    Quando eu tentar criar outro funcionário com o mesmo email
    Então deve gerar erro de validação
    E o segundo funcionário NÃO deve ser criado

  Cenário: Relacionamento com CNH
    Dado que tenho um funcionário criado
    Quando esse funcionário possui uma CNH associada
    Então a relação hasOne deve retornar a CNH corretamente
```

#### Testes de Integração (Controller)

```gherkin
Funcionalidade: Controller de Funcionários

  Cenário: Listar todos os funcionários
    Dado que existem funcionários no banco de dados
    Quando faço uma requisição GET para /funcionarios
    Então recebo status 200
    E a view contém a lista de funcionários

  Cenário: Criar novo funcionário via formulário
    Dado que estou na página de criação de funcionário
    Quando preenchmo o formulário com dados válidos
    E clico em "Salvar"
    Então o funcionário é criado
    E sou redirecionado para a lista com mensagem de sucesso

  Cenário: Editar funcionário existente
    Dado que existe um funcionário com ID 1
    Quando faço uma requisição PUT para /funcionarios/1
    Com dados válidos
    Então o funcionário é atualizado
    E recebo mensagem de sucesso

  Cenário: Deletar funcionário
    Dado que existe um funcionário com ID 1
    Quando faço uma requisição DELETE para /funcionarios/1
    Então o funcionário é removido
    E recebo mensagem de sucesso
```

### 7.2 Módulo: CNH

#### Testes Unitários

- Validar criação de CNH com dados válidos
- Validar relacionamento com Funcionário
- Validar campos obrigatórios (número CNH, validade)
- Validar formato de data (validade)
- Validar exclusividade de número de CNH

#### Testes de Integração

- Criar CNH para funcionário existente
- Listar CNHs de um funcionário
- Atualizar dados de CNH
- Deletar CNH
- Validar mensagens de erro

### 7.3 Módulo: Projetos

#### Testes Unitários

- Criar projeto com dados válidos
- Validar relacionamento muitos-para-muitos com Bairros
- Validar campos obrigatórios
- Validar datas (início/fim)

#### Testes de Integração

- Associar bairros ao projeto
- Remover bairros do projeto
- Listar projetos por bairro
- Validar transações

### 7.4 Módulo: Secretarias

#### Testes Unitários

- Criar secretaria com dados válidos
- Validar nome obrigatório

#### Testes de Integração

- CRUD de secretarias
- Validar relacionamentos

### 7.5 Módulo: Bairros

#### Testes Unitários

- Criar bairro com dados válidos
- Validar relacionamento muitos-para-muitos com Projetos

#### Testes de Integração

- Associar bairros a projetos
- Listar bairros de um projeto

---

## 8. CENÁRIOS DE TESTE CRÍTICOS

### 8.1 Validação de Email

```php
// Casos de teste para email
[
    'teste@email.com' => true,        // ✅ Válido
    'teste.nome@email.co.uk' => true, // ✅ Válido
    'teste@email' => false,           // ❌ Inválido
    'teste.email.com' => false,       // ❌ Sem @
    '' => false,                      // ❌ Campo vazio
]
```

### 8.2 Validação de Campos Obrigatórios

```php
// Testes de campos obrigatórios
- nome: string, required
- email: string, required, email, unique
- cargo: string, nullable
- data_admissao: date, nullable
```

### 8.3 Operações CRUD

```
CREATE:  ✅ Inserir novo registro
         ❌ Validação falha
         ❌ Unicidade violada

READ:    ✅ Recuperar registro
         ❌ Registro não encontrado
         ✅ Listar vários registros

UPDATE:  ✅ Atualizar registro
         ❌ Validação falha
         ❌ Registro não encontrado

DELETE:  ✅ Deletar registro
         ❌ Registro não encontrado
         ✅ Validar exclusão em cascata
```

---

## 9. MÉTRICAS DE TESTE

### 9.1 Indicadores de Qualidade

| Métrica | Meta | Atual |
|---------|------|-------|
| Cobertura de Código | 80% | 0% |
| Taxa de Sucesso de Testes | 95% | - |
| Tempo de Execução (Suíte Completa) | < 5 min | - |
| Bugs Encontrados em Testes | 100% | - |
| Bugs em Produção | 0 | - |

### 9.2 Cálculo de Cobertura

```
Cobertura = (Linhas de código testadas / Total de linhas) × 100
```

---

## 10. FERRAMENTAS E AMBIENTE

### 10.1 Ferramenta de Testes

- **PHPUnit** 10.x
- **Configuração:** `phpunit.xml`
- **Banco de Testes:** SQLite (em memória)

### 10.2 Ambiente de Teste

```yaml
APP_ENV: testing
DB_CONNECTION: sqlite
DB_DATABASE: :memory:
CACHE_STORE: array
SESSION_DRIVER: array
```

### 10.3 Comandos Essenciais

```bash
# Executar todos os testes
php artisan test

# Executar com cobertura de código
php artisan test --coverage

# Executar testes específicos
php artisan test tests/Unit/Models/FuncionarioTest.php

# Executar apenas testes unitários
php artisan test tests/Unit

# Executar apenas testes de feature
php artisan test tests/Feature
```

---

## 11. REQUISITOS DE ENTRADA

### 11.1 Pré-condições

- ✅ Laravel instalado e configurado
- ✅ PHPUnit configurado
- ✅ Banco de dados de teste disponível
- ✅ Migrations executadas
- ✅ Modelos definidos
- ✅ Controllers implementados

### 11.2 Dados de Teste

- Usar **Factories** do Laravel para gerar dados
- Usar **Seeders** para dados iniciais
- Isolamento de dados entre testes

---

## 12. CRITÉRIOS DE ACEITAÇÃO

### 12.1 Para Passar na Fase de Testes

- ✅ 100% dos testes executados
- ✅ 95% de taxa de sucesso mínima
- ✅ 0 bugs críticos encontrados
- ✅ Cobertura de código ≥ 80%
- ✅ Todas as validações funcionando
- ✅ Sem erros de relacionamento

### 12.2 Defeitos Críticos

- ❌ Perda de dados após operação
- ❌ Validação não funciona
- ❌ Relacionamentos quebrados
- ❌ Erro 500 em operações básicas
- ❌ Banco de dados corrompido

### 12.3 Defeitos Menores

- ⚠️ Mensagem de erro indefinida
- ⚠️ Formatação de data incorreta
- ⚠️ Validação customizada incompleta

---

## 13. RISCOS E MITIGAÇÃO

| Risco | Probabilidade | Impacto | Mitigação |
|-------|---------------|--------|-----------|
| Relacionamentos não mapeados | Média | Alto | Revisar modelos antes dos testes |
| Validações ausentes | Média | Alto | Testes parametrizados para validação |
| Dados de teste insuficientes | Baixa | Médio | Usar Factories do Laravel |
| Ambiente de teste instável | Baixa | Alto | CI/CD pipeline |
| Falta de cobertura em áreas críticas | Média | Alto | Code review obrigatório |

---

## 14. RELATÓRIO DE EXECUÇÃO

### 14.1 Template de Relatório

```
RELATÓRIO DE EXECUÇÃO DE TESTES
===============================

Período: [Data Início] a [Data Fim]
Versão: [Versão do Sistema]

RESUMO EXECUTIVO:
- Total de Testes: XXX
- Testes Passados: XXX (XX%)
- Testes Falhados: XXX (XX%)
- Taxa de Sucesso: XX%
- Cobertura de Código: XX%

DETALHES POR MÓDULO:
- Funcionários: XX% ✅
- CNH: XX% ✅
- Projetos: XX% ✅
- Secretarias: XX% ✅
- Bairros: XX% ✅

DEFEITOS ENCONTRADOS:
- Críticos: X
- Maiores: X
- Menores: X

RECOMENDAÇÕES:
[...]

Assinado por: [Nome]
Data: [Data]
```

---

## 15. PRÓXIMAS ETAPAS

1. ✅ **Aprovação do Plano** - Revisar com stakeholders
2. ⏳ **Preparação do Ambiente** - Configurar ferramentas
3. ⏳ **Criação de Testes Unitários** - Fase 1
4. ⏳ **Criação de Testes de Integração** - Fase 2
5. ⏳ **Testes de Validação** - Fase 3
6. ⏳ **Testes de Aceitação** - Fase 4
7. ⏳ **Correção de Defeitos** - Iterativo
8. ⏳ **Relatório Final** - Entregar resultados

---

## 16. APROVAÇÃO

| Papel | Nome | Data | Assinatura |
|-------|------|------|-----------|
| Gerente de Projeto | _____________ | ________ | _____________ |
| QA Lead | _____________ | ________ | _____________ |
| Tech Lead | _____________ | ________ | _____________ |
| Product Owner | _____________ | ________ | _____________ |

---

**Documento Controlado** | Versão 1.0 | Data: 2026-08-17
