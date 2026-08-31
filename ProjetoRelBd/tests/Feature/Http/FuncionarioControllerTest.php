<?php

namespace Tests\Feature\Http;

use App\Models\funcionario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FuncionarioControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Teste: Listar todos os funcionários (GET /funcionarios)
     */
    public function test_listar_funcionarios()
    {
        // Arrange - Preparar dados
        $func1 = funcionario::create([
            'nome' => 'Funcionário 1',
            'email' => 'func1@example.com',
            'cargo' => 'Desenvolvedor',
        ]);

        $func2 = funcionario::create([
            'nome' => 'Funcionário 2',
            'email' => 'func2@example.com',
            'cargo' => 'Designer',
        ]);

        // Act - Executar ação
        $response = $this->get('/funcionarios');

        // Assert - Validar resultado
        $response->assertStatus(200);
        $response->assertViewIs('funcionarios.index');
        $response->assertViewHas('funcionarios');
        
        $funcionarios = $response->viewData('funcionarios');
        $this->assertCount(2, $funcionarios);
    }

    /**
     * Teste: Listar funcionários vazio
     */
    public function test_listar_funcionarios_vazio()
    {
        $response = $this->get('/funcionarios');

        $response->assertStatus(200);
        $response->assertViewHas('funcionarios');
        
        $funcionarios = $response->viewData('funcionarios');
        $this->assertEmpty($funcionarios);
    }

    /**
     * Teste: Visualizar formulário de criação
     */
    public function test_formulario_criar_funcionario()
    {
        $response = $this->get('/funcionarios/create');

        $response->assertStatus(200);
        $response->assertViewIs('funcionarios.create');
    }

    /**
     * Teste: Criar novo funcionário com dados válidos
     */
    public function test_criar_funcionario_sucesso()
    {
        $dados = [
            'nome' => 'João Novo',
            'email' => 'joao.novo@example.com',
            'cargo' => 'Desenvolvedor Senior',
        ];

        $response = $this->post('/funcionarios', $dados);

        // Validar redirecionamento
        $response->assertRedirect('/funcionarios');
        $response->assertSessionHas('success', 'Funcionário criado com sucesso.');

        // Validar dados no banco
        $this->assertDatabaseHas('funcionarios', [
            'nome' => 'João Novo',
            'email' => 'joao.novo@example.com',
            'cargo' => 'Desenvolvedor Senior',
        ]);
    }

    /**
     * Teste: Criar funcionário sem nome (falha de validação)
     */
    public function test_criar_funcionario_sem_nome_falha()
    {
        $dados = [
            'email' => 'sem.nome@example.com',
            'cargo' => 'Analista',
        ];

        $response = $this->post('/funcionarios', $dados);

        // Validar redirecionamento para volta (não redireciona para sucesso)
        $response->assertRedirect();
        $response->assertSessionHasErrors('nome');

        // Validar que não foi criado
        $this->assertDatabaseMissing('funcionarios', [
            'email' => 'sem.nome@example.com',
        ]);
    }

    /**
     * Teste: Criar funcionário sem email (falha de validação)
     */
    public function test_criar_funcionario_sem_email_falha()
    {
        $dados = [
            'nome' => 'Sem Email',
            'cargo' => 'Gerente',
        ];

        $response = $this->post('/funcionarios', $dados);

        $response->assertRedirect();
        $response->assertSessionHasErrors('email');
    }

    /**
     * Teste: Criar funcionário com email inválido (falha de validação)
     */
    public function test_criar_funcionario_com_email_invalido()
    {
        $dados = [
            'nome' => 'Email Inválido',
            'email' => 'email-invalido.com', // Sem @
            'cargo' => 'Desenvolvedor',
        ];

        $response = $this->post('/funcionarios', $dados);

        $response->assertRedirect();
        $response->assertSessionHasErrors('email');
    }

    /**
     * Teste: Criar funcionário com email duplicado (falha de validação)
     */
    public function test_criar_funcionario_com_email_duplicado()
    {
        // Criar primeiro funcionário
        funcionario::create([
            'nome' => 'Primeiro',
            'email' => 'duplicate@example.com',
            'cargo' => 'Desenvolvedor',
        ]);

        // Tentar criar segundo com mesmo email
        $dados = [
            'nome' => 'Segundo',
            'email' => 'duplicate@example.com',
            'cargo' => 'Designer',
        ];

        $response = $this->post('/funcionarios', $dados);

        $response->assertRedirect();
        $response->assertSessionHasErrors('email');

        // Validar que apenas um existe no banco
        $this->assertDatabaseCount('funcionarios', 1);
    }

    /**
     * Teste: Visualizar formulário de edição
     */
    public function test_formulario_editar_funcionario()
    {
        $funcionario = funcionario::create([
            'nome' => 'Para Editar',
            'email' => 'edit@example.com',
            'cargo' => 'Estagiário',
        ]);

        $response = $this->get("/funcionarios/{$funcionario->id}/edit");

        $response->assertStatus(200);
        $response->assertViewIs('funcionarios.edit');
        $response->assertViewHas('funcionario', $funcionario);
    }

    /**
     * Teste: Editar funcionário com dados válidos
     */
    public function test_editar_funcionario_sucesso()
    {
        $funcionario = funcionario::create([
            'nome' => 'Nome Original',
            'email' => 'original@example.com',
            'cargo' => 'Cargo Original',
        ]);

        $dados = [
            'nome' => 'Nome Atualizado',
            'email' => 'updated@example.com',
            'cargo' => 'Cargo Atualizado',
        ];

        $response = $this->put("/funcionarios/{$funcionario->id}", $dados);

        $response->assertRedirect('/funcionarios');
        $response->assertSessionHas('success', 'Funcionário atualizado com sucesso.');

        $this->assertDatabaseHas('funcionarios', [
            'id' => $funcionario->id,
            'nome' => 'Nome Atualizado',
            'email' => 'updated@example.com',
            'cargo' => 'Cargo Atualizado',
        ]);
    }

    /**
     * Teste: Editar funcionário com email inválido
     */
    public function test_editar_funcionario_com_email_invalido()
    {
        $funcionario = funcionario::create([
            'nome' => 'Para Testar',
            'email' => 'original@example.com',
            'cargo' => 'Testador',
        ]);

        $dados = [
            'nome' => 'Nome Novo',
            'email' => 'invalid-email', // Email inválido
            'cargo' => 'Novo Cargo',
        ];

        $response = $this->put("/funcionarios/{$funcionario->id}", $dados);

        $response->assertRedirect();
        $response->assertSessionHasErrors('email');

        // Validar que não foi atualizado
        $this->assertDatabaseHas('funcionarios', [
            'id' => $funcionario->id,
            'nome' => 'Para Testar', // Nome original
        ]);
    }

    /**
     * Teste: Deletar funcionário
     */
    public function test_deletar_funcionario_sucesso()
    {
        $funcionario = funcionario::create([
            'nome' => 'Para Deletar',
            'email' => 'delete@example.com',
            'cargo' => 'Temporário',
        ]);

        $response = $this->delete("/funcionarios/{$funcionario->id}");

        $response->assertRedirect('/funcionarios');
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('funcionarios', [
            'id' => $funcionario->id,
        ]);
    }

    /**
     * Teste: Deletar funcionário inexistente
     */
    public function test_deletar_funcionario_inexistente()
    {
        $response = $this->delete('/funcionarios/99999');

        // Laravel retorna 404 quando modelo não é encontrado
        $response->assertStatus(404);
    }

    /**
     * Teste: Editar funcionário inexistente
     */
    public function test_editar_funcionario_inexistente()
    {
        $dados = [
            'nome' => 'Teste',
            'email' => 'teste@example.com',
            'cargo' => 'Teste',
        ];

        $response = $this->put('/funcionarios/99999', $dados);

        $response->assertStatus(404);
    }

    /**
     * Teste: Validar campos obrigatórios ao criar
     */
    public function test_validacao_campos_obrigatorios()
    {
        $response = $this->post('/funcionarios', []);

        $response->assertSessionHasErrors(['nome', 'email']);
    }

    /**
     * Teste: Validar email único ao atualizar
     */
    public function test_email_unico_ao_atualizar()
    {
        $func1 = funcionario::create([
            'nome' => 'Funcionário 1',
            'email' => 'unico1@example.com',
            'cargo' => 'Dev',
        ]);

        $func2 = funcionario::create([
            'nome' => 'Funcionário 2',
            'email' => 'unico2@example.com',
            'cargo' => 'Design',
        ]);

        // Tentar atualizar func2 com email de func1
        $response = $this->put("/funcionarios/{$func2->id}", [
            'nome' => 'Atualizado',
            'email' => 'unico1@example.com', // Email de outro
            'cargo' => 'Dev',
        ]);

        $response->assertSessionHasErrors('email');
    }

    /**
     * Teste: Permitir manter o mesmo email ao atualizar
     */
    public function test_email_proprio_permitido_ao_atualizar()
    {
        $funcionario = funcionario::create([
            'nome' => 'Próprio Email',
            'email' => 'proprio@example.com',
            'cargo' => 'Dev',
        ]);

        $response = $this->put("/funcionarios/{$funcionario->id}", [
            'nome' => 'Nome Novo',
            'email' => 'proprio@example.com', // Seu próprio email
            'cargo' => 'Gerente',
        ]);

        $response->assertRedirect('/funcionarios');
        $response->assertSessionHas('success');
    }
}
