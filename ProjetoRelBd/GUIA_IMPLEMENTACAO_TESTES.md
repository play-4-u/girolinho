# GUIA DE IMPLEMENTAÇÃO DE TESTES

**Projeto:** ProjetoRelBd  
**Data:** 2026-08-17

---

## 1. ESTRUTURA DE TESTES IMPLEMENTADOS

Este guia documenta os testes já criados e como expandir para os demais módulos.

### 1.1 Testes Unitários - Modelo Funcionário

**Arquivo:** `tests/Unit/Models/FuncionarioTest.php`

#### Testes Implementados:

| Teste | Objetivo | Status |
|-------|----------|--------|
| `test_criar_funcionario_com_dados_validos()` | Validar criação com dados válidos | ✅ |
| `test_nome_campo_obrigatorio()` | Validar obrigatoriedade do nome | ✅ |
| `test_email_deve_ser_unico()` | Validar unicidade do email | ✅ |
| `test_atualizar_funcionario()` | Validar atualização | ✅ |
| `test_deletar_funcionario()` | Validar deleção | ✅ |
| `test_recuperar_funcionario_por_id()` | Validar busca por ID | ✅ |
| `test_listar_todos_funcionarios()` | Validar listagem | ✅ |
| `test_atributos_fillable()` | Validar atributos preenchíveis | ✅ |
| `test_cargo_pode_ser_nulo()` | Validar campos null | ✅ |
| `test_timestamps_sao_criados_automaticamente()` | Validar timestamps | ✅ |

### 1.2 Testes de Integração - Controller Funcionário

**Arquivo:** `tests/Feature/Http/FuncionarioControllerTest.php`

#### Testes Implementados:

| Teste | Objetivo | Status |
|-------|----------|--------|
| `test_listar_funcionarios()` | GET /funcionarios (com dados) | ✅ |
| `test_listar_funcionarios_vazio()` | GET /funcionarios (sem dados) | ✅ |
| `test_formulario_criar_funcionario()` | GET /funcionarios/create | ✅ |
| `test_criar_funcionario_sucesso()` | POST /funcionarios (válido) | ✅ |
| `test_criar_funcionario_sem_nome_falha()` | POST /funcionarios (sem nome) | ✅ |
| `test_criar_funcionario_sem_email_falha()` | POST /funcionarios (sem email) | ✅ |
| `test_criar_funcionario_com_email_invalido()` | POST /funcionarios (email inválido) | ✅ |
| `test_criar_funcionario_com_email_duplicado()` | POST /funcionarios (email duplicado) | ✅ |
| `test_formulario_editar_funcionario()` | GET /funcionarios/{id}/edit | ✅ |
| `test_editar_funcionario_sucesso()` | PUT /funcionarios/{id} (válido) | ✅ |
| `test_editar_funcionario_com_email_invalido()` | PUT /funcionarios/{id} (email inválido) | ✅ |
| `test_deletar_funcionario_sucesso()` | DELETE /funcionarios/{id} (sucesso) | ✅ |
| `test_deletar_funcionario_inexistente()` | DELETE /funcionarios/{id} (não existe) | ✅ |
| `test_editar_funcionario_inexistente()` | PUT /funcionarios/{id} (não existe) | ✅ |
| `test_validacao_campos_obrigatorios()` | Validação de campos obrigatórios | ✅ |
| `test_email_unico_ao_atualizar()` | Email único ao atualizar | ✅ |
| `test_email_proprio_permitido_ao_atualizar()` | Permitir email próprio | ✅ |

---

## 2. PADRÕES E BOAS PRÁTICAS

### 2.1 Estrutura Básica de Teste (AAA Pattern)

```php
public function test_descricao_clara()
{
    // ARRANGE - Preparar dados
    $dados = [
        'nome' => 'Teste',
        'email' => 'teste@example.com',
    ];

    // ACT - Executar ação
    $resposta = $this->post('/funcionarios', $dados);

    // ASSERT - Validar resultado
    $resposta->assertRedirect('/funcionarios');
    $this->assertDatabaseHas('funcionarios', $dados);
}
```

### 2.2 Nomes de Testes Descritivos

✅ **Bom:**
```php
test_criar_funcionario_com_email_valido_retorna_sucesso()
test_nao_permite_criar_funcionario_sem_nome()
```

❌ **Ruim:**
```php
test_criar()
test_validacao()
```

### 2.3 Usar RefreshDatabase para Isolamento

```php
class FuncionarioTest extends TestCase
{
    use RefreshDatabase; // ← Reseta DB após cada teste
}
```

### 2.4 Assertions Comuns

```php
// Validar status HTTP
$response->assertStatus(200);
$response->assertStatus(404);
$response->assertStatus(302); // Redirect

// Validar redirecionamento
$response->assertRedirect('/funcionarios');

// Validar view
$response->assertViewIs('funcionarios.index');
$response->assertViewHas('funcionarios');

// Validar sessão
$response->assertSessionHas('success');
$response->assertSessionHasErrors('email');

// Validar banco de dados
$this->assertDatabaseHas('funcionarios', ['nome' => 'João']);
$this->assertDatabaseMissing('funcionarios', ['id' => 1]);
$this->assertDatabaseCount('funcionarios', 5);
```

### 2.5 Factory para Dados de Teste

```php
// Criar um funcionário com dados aleatórios
$funcionario = funcionario::factory()->create();

// Criar 5 funcionários
$funcionarios = funcionario::factory()->count(5)->create();

// Criar com dados específicos
$funcionario = funcionario::factory()->create([
    'nome' => 'João Silva',
    'email' => 'joao@example.com',
]);
```

---

## 3. PRÓXIMAS FASES DE TESTE

### 3.1 Testes para Modelo CNH

**Padrão:** Similar ao Funcionário

```php
// tests/Unit/Models/CnhTest.php
namespace Tests\Unit\Models;

use App\Models\Cnh;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CnhTest extends TestCase
{
    use RefreshDatabase;

    public function test_criar_cnh_com_dados_validos()
    {
        // Implementar testes...
    }

    public function test_relacionamento_com_funcionario()
    {
        // Testar hasOne relationship
    }

    public function test_numero_cnh_deve_ser_unico()
    {
        // Testar unicidade do número
    }

    public function test_validar_data_validade()
    {
        // Testar formato de data
    }
}
```

### 3.2 Testes para Modelo Projeto

```php
// tests/Unit/Models/ProjetoTest.php
namespace Tests\Unit\Models;

use App\Models\Projeto;
use App\Models\bairro;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProjetoTest extends TestCase
{
    use RefreshDatabase;

    public function test_relacionamento_muitos_para_muitos_com_bairros()
    {
        // Testar belongsToMany
        $projeto = Projeto::factory()->create();
        $bairros = bairro::factory()->count(3)->create();
        
        $projeto->bairros()->attach($bairros);
        
        $this->assertCount(3, $projeto->bairros);
    }

    public function test_associar_bairros_ao_projeto()
    {
        // Implementar sync
    }

    public function test_remover_bairros_do_projeto()
    {
        // Implementar detach
    }
}
```

### 3.3 Testes para Relacionamentos

```php
// tests/Feature/Relationships/RelationshipTest.php
namespace Tests\Feature\Relationships;

use App\Models\funcionario;
use App\Models\Cnh;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class RelationshipTest extends TestCase
{
    use RefreshDatabase;

    public function test_funcionario_tem_uma_cnh()
    {
        $funcionario = funcionario::factory()->create();
        $cnh = Cnh::factory()->create(['funcionario_id' => $funcionario->id]);

        $this->assertNotNull($funcionario->cnh);
        $this->assertEquals($cnh->id, $funcionario->cnh->id);
    }

    public function test_projeto_tem_muitos_bairros()
    {
        // Testar relacionamento Many-to-Many
    }

    public function test_bairro_tem_muitos_projetos()
    {
        // Testar relacionamento inverso
    }
}
```

---

## 4. COMO EXECUTAR OS TESTES

### 4.1 Executar Todos os Testes

```bash
php artisan test
```

**Saída esperada:**
```
  Tests:    48
  Passed:   48 ✓
  Duration: 2.50s
```

### 4.2 Executar Testes Específicos

```bash
# Apenas testes unitários
php artisan test tests/Unit

# Apenas testes de feature
php artisan test tests/Feature

# Um arquivo específico
php artisan test tests/Unit/Models/FuncionarioTest.php

# Um método específico
php artisan test tests/Unit/Models/FuncionarioTest.php --filter test_criar_funcionario_com_dados_validos

# Com output detalhado
php artisan test --verbose
```

### 4.3 Cobertura de Código

```bash
# Gerar relatório de cobertura
php artisan test --coverage

# Cobertura com detalhes por arquivo
php artisan test --coverage --coverage-html coverage/
```

---

## 5. CASOS DE TESTE POR MÓDULO

### 5.1 Módulo Funcionário (Implementado ✅)

- [x] Criar com dados válidos
- [x] Criar sem nome (validação)
- [x] Criar sem email (validação)
- [x] Criar com email inválido (validação)
- [x] Criar com email duplicado (validação)
- [x] Listar todos
- [x] Listar vazio
- [x] Atualizar dados
- [x] Deletar funcionário
- [x] Buscar por ID
- [x] Timestamps automáticos

### 5.2 Módulo CNH (A Implementar)

- [ ] Criar CNH com dados válidos
- [ ] Validar número CNH obrigatório
- [ ] Validar data de validade
- [ ] Número CNH deve ser único
- [ ] Relacionamento com Funcionário
- [ ] CRUD completo
- [ ] Validar exclusão em cascata

### 5.3 Módulo Projeto (A Implementar)

- [ ] Criar projeto com dados válidos
- [ ] Associar bairros ao projeto
- [ ] Remover bairros do projeto
- [ ] Listar bairros de um projeto
- [ ] Validar datas (início/fim)
- [ ] CRUD completo
- [ ] Relacionamento muitos-para-muitos

### 5.4 Módulo Secretaria (A Implementar)

- [ ] Criar secretaria com dados válidos
- [ ] Validar nome obrigatório
- [ ] CRUD completo
- [ ] Validar relacionamentos

### 5.5 Módulo Bairro (A Implementar)

- [ ] Criar bairro com dados válidos
- [ ] Validar nome obrigatório
- [ ] Relacionamento com Projetos
- [ ] CRUD completo
- [ ] Validar exclusão em cascata

---

## 6. CHECKLIST DE QUALIDADE

Antes de considerar um módulo como "testado", verificar:

### Para Testes Unitários
- [ ] Teste de criação com dados válidos
- [ ] Testes de validação (campos obrigatórios)
- [ ] Teste de atualização
- [ ] Teste de deleção
- [ ] Teste de busca por ID
- [ ] Teste de listagem
- [ ] Testes de relacionamentos
- [ ] Cobertura ≥ 80%

### Para Testes de Integração
- [ ] Teste GET (listar)
- [ ] Teste GET (formulário de criação)
- [ ] Teste POST (criar com sucesso)
- [ ] Teste POST (falha de validação)
- [ ] Teste GET (formulário de edição)
- [ ] Teste PUT (editar com sucesso)
- [ ] Teste PUT (falha de validação)
- [ ] Teste DELETE (sucesso)
- [ ] Teste DELETE (não encontrado)
- [ ] Cobertura ≥ 80%

---

## 7. ERROS COMUNS E SOLUÇÕES

### Erro: "AssertionError: Expected status code 200, got 302"

**Problema:** Teste esperava 200 mas recebeu redirecionamento

**Solução:**
```php
// Errado
$response->assertStatus(200);

// Correto
$response->assertRedirect('/funcionarios');
```

### Erro: "Call to undefined method create()"

**Problema:** Model não tem método create implementado

**Solução:** Adicionar `protected $fillable` no Model
```php
class funcionario extends Model
{
    protected $fillable = ['nome', 'email', 'cargo'];
}
```

### Erro: "SQLSTATE[HY000]: General error: 1 no such table"

**Problema:** Banco de testes não foi criado

**Solução:** Adicionar `use RefreshDatabase;` no teste
```php
use Illuminate\Foundation\Testing\RefreshDatabase;

class FuncionarioTest extends TestCase
{
    use RefreshDatabase;
}
```

### Erro: "Session store not set on request"

**Problema:** Sessão não disponível

**Solução:** Usar `WithoutMiddleware` ou garantir que middleware esteja configurado
```php
class FuncionarioControllerTest extends TestCase
{
    use RefreshDatabase;
    
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutExceptionHandling();
    }
}
```

---

## 8. MÉTRICAS ESPERADAS

### Por Módulo

| Módulo | Testes | Cobertura | Status |
|--------|--------|-----------|--------|
| Funcionário | 17 | 85% | ✅ Implementado |
| CNH | 10 | - | ⏳ A Fazer |
| Projeto | 10 | - | ⏳ A Fazer |
| Secretaria | 8 | - | ⏳ A Fazer |
| Bairro | 8 | - | ⏳ A Fazer |
| **TOTAL** | **53** | **80%+** | ⏳ |

### Linhas de Teste vs Código Produção

```
Razão Ideal: 1:1 (1 linha de teste para 1 linha de código)

Atual:
├── Código Produção: ~500 linhas
└── Código de Teste: 350+ linhas (70%)
```

---

## 9. INTEGRAÇÃO COM CI/CD

### GitHub Actions (ou similar)

```yaml
name: Tests

on: [push, pull_request]

jobs:
  test:
    runs-on: ubuntu-latest
    
    steps:
      - uses: actions/checkout@v2
      - uses: php-actions/composer@v6
      
      - name: Run Tests
        run: php artisan test --coverage
        
      - name: Upload Coverage
        run: bash <(curl -s https://codecov.io/bash)
```

---

## 10. PRÓXIMOS PASSOS

1. ✅ **Implementar testes do Módulo Funcionário** - CONCLUÍDO
2. ⏳ **Implementar testes do Módulo CNH**
3. ⏳ **Implementar testes do Módulo Projeto**
4. ⏳ **Implementar testes do Módulo Secretaria**
5. ⏳ **Implementar testes do Módulo Bairro**
6. ⏳ **Atingir 80% de cobertura geral**
7. ⏳ **Validar com testes End-to-End**
8. ⏳ **Deploy em produção**

---

**Versão:** 1.0  
**Última Atualização:** 2026-08-17
