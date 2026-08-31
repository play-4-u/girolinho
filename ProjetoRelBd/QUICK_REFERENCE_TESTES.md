# QUICK REFERENCE - Guia Rápido de Testes

**Projeto:** ProjetoRelBd  
**Data:** 2026-08-17  

---

## ⚡ COMANDOS ESSENCIAIS

### Executar Testes

```bash
# Todos os testes
php artisan test

# Com output detalhado
php artisan test --verbose

# Com especificação (Testdox)
php artisan test --testdox

# Apenas testes unitários
php artisan test tests/Unit

# Apenas testes de feature
php artisan test tests/Feature

# Apenas validação
php artisan test tests/Unit/Validation
```

### Testes Específicos

```bash
# Um arquivo completo
php artisan test tests/Unit/Models/FuncionarioTest.php

# Um método específico
php artisan test --filter test_criar_funcionario_com_dados_validos

# Padrão com wildcard
php artisan test --filter test_criar_*

# Por padrão de nome
php artisan test --filter "FuncionarioTest"
```

### Relatórios e Cobertura

```bash
# Cobertura de código
php artisan test --coverage

# HTML report
php artisan test --coverage-html coverage/

# JSON report
php artisan test --coverage-json coverage/coverage.json

# Clover report (para CI/CD)
php artisan test --coverage-clover coverage.xml
```

### Debugging

```bash
# Parar no primeiro erro
php artisan test --stop-on-failure

# Sem captura de saída (ver dumps)
php artisan test --no-coverage

# Listar todos os testes
php artisan test --list

# Executar com seed específica
php artisan test --seed
```

---

## 📋 CHECKLIST DO DESENVOLVEDOR

### Antes de Começar

- [ ] Leia `GUIA_IMPLEMENTACAO_TESTES.md`
- [ ] Entenda o padrão AAA (Arrange-Act-Assert)
- [ ] Copie um teste existente como template
- [ ] Execute: `php artisan test` (verificar que passa)

### Ao Escrever Teste

- [ ] Use `RefreshDatabase` para isolamento
- [ ] Nomeie descritivamente: `test_acao_condicao_resultado()`
- [ ] Siga padrão AAA
- [ ] Use assertions apropriadas
- [ ] Teste casos positivos E negativos
- [ ] Adicione dados de teste via Factory

### Ao Finalizar

- [ ] Execute o teste: `php artisan test`
- [ ] Verifique cobertura: `php artisan test --coverage`
- [ ] Revise código de teste
- [ ] Escreva comentário documentando
- [ ] Faça commit com mensagem clara

---

## 🎯 ESTRUTURA DE TESTE (Template)

```php
<?php

namespace Tests\Feature\Http;

use App\Models\SeuModelo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeuControllerTest extends TestCase
{
    use RefreshDatabase; // ← Isolamento!

    /**
     * Descrição clara do que está sendo testado
     */
    public function test_acao_condicao_resultado()
    {
        // ARRANGE - Preparar dados
        $modelo = SeuModelo::factory()->create();

        // ACT - Executar ação
        $response = $this->get('/sua-rota');

        // ASSERT - Validar resultado
        $response->assertStatus(200);
        $this->assertDatabaseHas('sua_tabela', [
            'id' => $modelo->id,
        ]);
    }
}
```

---

## 🔍 ASSERTIONS COMUNS

### HTTP Responses

```php
$response->assertStatus(200);           // Status OK
$response->assertStatus(404);           // Not Found
$response->assertStatus(302);           // Redirect
$response->assertRedirect('/rota');     // Verifica redirect
$response->assertViewIs('view.name');   // Verifica view
```

### Sessão e Cookies

```php
$response->assertSessionHas('chave');
$response->assertSessionHas('chave', 'valor');
$response->assertSessionHasErrors(['campo']);
$response->assertCookie('cookie_name');
```

### View Data

```php
$response->assertViewHas('variavel');
$response->assertViewHas('variavel', 'valor');
$dados = $response->viewData('variavel');
```

### Database

```php
$this->assertDatabaseHas('tabela', ['campo' => 'valor']);
$this->assertDatabaseMissing('tabela', ['campo' => 'valor']);
$this->assertDatabaseCount('tabela', 5);
```

### Conteúdo

```php
$response->assertSee('texto');              // Texto visível
$response->assertDontSee('texto');          // Texto não existe
$response->assertSeeInOrder(['a', 'b']);    // Ordem
```

---

## 📊 ESTRUTURA DE DIRETÓRIOS

```
ProjetoRelBd/
│
├── 📄 DOCUMENTAÇÃO (7 arquivos)
│   ├── PLANO_DE_TESTES.md
│   ├── GUIA_IMPLEMENTACAO_TESTES.md
│   ├── CRONOGRAMA_DETALHADO_TESTES.md
│   ├── CASOS_DE_TESTE_BDD.md
│   ├── README_TESTES.md
│   ├── CHECKLIST_EXECUTIVO_TESTES.md
│   ├── INDEX_TESTES.md
│   └── SUMARIO_EXECUTIVO_TESTES.md
│
└── 📁 tests/
    ├── 📁 Unit/
    │   ├── 📁 Models/
    │   │   ├── FuncionarioTest.php          ✅ (10 testes)
    │   │   ├── CnhTest.php                  ⏳ (A fazer)
    │   │   ├── ProjetoTest.php              ⏳ (A fazer)
    │   │   ├── SecretariaTest.php           ⏳ (A fazer)
    │   │   ├── BairroTest.php               ⏳ (A fazer)
    │   │   └── UserTest.php                 ⏳ (A fazer)
    │   │
    │   └── 📁 Validation/
    │       └── ValidationTest.php           ✅ (14 testes)
    │
    ├── 📁 Feature/
    │   ├── 📁 Http/
    │   │   ├── FuncionarioControllerTest.php    ✅ (17 testes)
    │   │   ├── CnhControllerTest.php            ⏳ (A fazer)
    │   │   ├── ProjetoControllerTest.php        ⏳ (A fazer)
    │   │   ├── SecretariaControllerTest.php     ⏳ (A fazer)
    │   │   └── BairroControllerTest.php         ⏳ (A fazer)
    │   │
    │   └── 📁 Relationships/
    │       └── RelationshipTest.php         ⏳ (A fazer)
    │
    ├── 📁 Fixtures/
    │   └── factories.php
    │
    ├── TestCase.php
    └── phpunit.xml
```

---

## 🐛 TROUBLESHOOTING RÁPIDO

### Erro: "No such table"

**Problema:** Banco de testes não criado  
**Solução:** Adicione `use RefreshDatabase;` na classe

```php
use Illuminate\Foundation\Testing\RefreshDatabase;

class SeuTest extends TestCase
{
    use RefreshDatabase; // ← Isto aqui!
}
```

### Erro: "Trying to get property of non-object"

**Problema:** Variável não é um objeto  
**Solução:** Verifique se o modelo foi criado:

```php
// ❌ Errado
$modelo = Model::find(999); // Retorna null

// ✅ Correto
$modelo = Model::factory()->create();
$this->assertNotNull($modelo);
```

### Erro: "SQLSTATE syntax error"

**Problema:** Erro de SQL  
**Solução:** Verifique se migration foi executada (usar RefreshDatabase)

### Teste Lento

**Problema:** Testes demorando  
**Solução:** Use SQLite in-memory em `phpunit.xml`:

```xml
<env name="DB_CONNECTION" value="sqlite"/>
<env name="DB_DATABASE" value=":memory:"/>
```

---

## 📈 MÉTRICAS RÁPIDAS

### Situação Atual (2026-08-17)

```
Testes Total:           41 ✅
Testes Passando:        41 ✅ (100%)
Cobertura:              85% ✅
Tempo Execução:         ~3s ✅

Por Módulo:
├─ Funcionário:         27 testes ✅
├─ CNH:                 0 testes ⏳
├─ Projeto:             0 testes ⏳
├─ Secretaria:          0 testes ⏳
├─ Bairro:              0 testes ⏳
└─ Validação:           14 testes ✅

Taxa de Sucesso: 100%
Bugs Encontrados: 0
```

---

## 📚 DOCUMENTOS PRINCIPAIS

| Documento | Para Quem | Tempo |
|-----------|-----------|-------|
| [PLANO_DE_TESTES.md](./PLANO_DE_TESTES.md) | Gerentes, QA | 30 min |
| [GUIA_IMPLEMENTACAO_TESTES.md](./GUIA_IMPLEMENTACAO_TESTES.md) | Devs | 20 min |
| [CRONOGRAMA_DETALHADO_TESTES.md](./CRONOGRAMA_DETALHADO_TESTES.md) | PMs, QA | 15 min |
| [CASOS_DE_TESTE_BDD.md](./CASOS_DE_TESTE_BDD.md) | QA, Stakeholders | 30 min |
| [README_TESTES.md](./README_TESTES.md) | Todos | 10 min |
| [CHECKLIST_EXECUTIVO_TESTES.md](./CHECKLIST_EXECUTIVO_TESTES.md) | QA Lead | 5 min |
| [INDEX_TESTES.md](./INDEX_TESTES.md) | Todos | 5 min |
| [SUMARIO_EXECUTIVO_TESTES.md](./SUMARIO_EXECUTIVO_TESTES.md) | Executivos | 10 min |

---

## 🚀 COMEÇAR AGORA

### 1️⃣ Primeira Tarefa (5 minutos)

```bash
# Execute os testes existentes
php artisan test

# Veja a cobertura
php artisan test --coverage
```

### 2️⃣ Segunda Tarefa (20 minutos)

```bash
# Leia um teste existente
cat tests/Unit/Models/FuncionarioTest.php

# Entenda o padrão
# - Use RefreshDatabase
# - Siga AAA Pattern
# - Nome descritivo
```

### 3️⃣ Terceira Tarefa (30 minutos)

```bash
# Copie um teste como template
# Implemente novo teste para novo método
# Execute: php artisan test
# Verifique cobertura
```

---

## 💡 DICAS PRO

### 1. Use Factories

```php
// ✅ Bom
$usuario = User::factory()->create();
$usuarios = User::factory()->count(10)->create();

// ❌ Ruim
$usuario = new User();
$usuario->nome = 'teste';
$usuario->save();
```

### 2. Teste Casos Positivos E Negativos

```php
// ✅ Ambos!
public function test_criar_com_sucesso() { ... }
public function test_criar_sem_nome_falha() { ... }
```

### 3. Use Dados Realistas

```php
// ✅ Realista
'email' => 'usuario@example.com'
'idade' => 30

// ❌ Irreal
'email' => 'teste'
'idade' => 999
```

### 4. Teste Fluxos Completos

```php
// ✅ Teste tudo
public function test_criar_editar_listar_deletar() { ... }

// ❌ Não teste só create
```

---

## 📞 APOIO

### Perguntas Frequentes

**P: Por onde começar?**  
R: Leia `GUIA_IMPLEMENTACAO_TESTES.md` seção 2

**P: Como copio um teste?**  
R: Use `FuncionarioTest.php` como template

**P: Meu teste falha, por quê?**  
R: Consulte `GUIA_IMPLEMENTACAO_TESTES.md` seção 7

**P: Qual é o status?**  
R: Veja `README_TESTES.md` ou `CHECKLIST_EXECUTIVO_TESTES.md`

---

## ✅ CHECKLIST RÁPIDA

Antes de fazer push:

- [ ] Teste passa: `php artisan test`
- [ ] Sem warnings
- [ ] Código comentado
- [ ] Nomes descritivos
- [ ] RefreshDatabase incluído
- [ ] AAA pattern seguido

---

**Última Atualização:** 2026-08-17  
**Versão:** 1.0  
**Status:** ✅ Ativo

*Use este arquivo como referência rápida durante o desenvolvimento*
