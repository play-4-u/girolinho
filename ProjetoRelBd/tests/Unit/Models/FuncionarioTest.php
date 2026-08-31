<?php

namespace Tests\Unit\Models;

use App\Models\funcionario;
use PHPUnit\Framework\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class FuncionarioTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Teste: Criar funcionário com dados válidos
     */
    public function test_criar_funcionario_com_dados_validos()
    {
        $dados = [
            'nome' => 'João Silva',
            'email' => 'joao@example.com',
            'cargo' => 'Desenvolvedor',
        ];

        $funcionario = funcionario::create($dados);

        $this->assertNotNull($funcionario->id);
        $this->assertEquals('João Silva', $funcionario->nome);
        $this->assertEquals('joao@example.com', $funcionario->email);
        $this->assertDatabaseHas('funcionarios', $dados);
    }

    /**
     * Teste: Validar campo nome obrigatório
     */
    public function test_nome_campo_obrigatorio()
    {
        $this->expectException(\Illuminate\Database\QueryException::class);

        funcionario::create([
            'email' => 'teste@example.com',
            'cargo' => 'Gerente',
        ]);
    }

    /**
     * Teste: Validar email único
     */
    public function test_email_deve_ser_unico()
    {
        $email = 'unique@example.com';

        funcionario::create([
            'nome' => 'Funcionário 1',
            'email' => $email,
            'cargo' => 'Analista',
        ]);

        // Tentar criar outro com mesmo email deve falhar
        $this->expectException(\Illuminate\Database\QueryException::class);

        funcionario::create([
            'nome' => 'Funcionário 2',
            'email' => $email,
            'cargo' => 'Gerente',
        ]);
    }

    /**
     * Teste: Atualizar funcionário
     */
    public function test_atualizar_funcionario()
    {
        $funcionario = funcionario::create([
            'nome' => 'Nome Original',
            'email' => 'original@example.com',
            'cargo' => 'Cargo Original',
        ]);

        $funcionario->update([
            'nome' => 'Nome Atualizado',
            'cargo' => 'Novo Cargo',
        ]);

        $this->assertEquals('Nome Atualizado', $funcionario->nome);
        $this->assertEquals('Novo Cargo', $funcionario->cargo);
        $this->assertEquals('original@example.com', $funcionario->email);
        $this->assertDatabaseHas('funcionarios', [
            'id' => $funcionario->id,
            'nome' => 'Nome Atualizado',
        ]);
    }

    /**
     * Teste: Deletar funcionário
     */
    public function test_deletar_funcionario()
    {
        $funcionario = funcionario::create([
            'nome' => 'Funcionário Temporário',
            'email' => 'temp@example.com',
            'cargo' => 'Estagiário',
        ]);

        $id = $funcionario->id;
        $funcionario->delete();

        $this->assertDatabaseMissing('funcionarios', ['id' => $id]);
    }

    /**
     * Teste: Recuperar funcionário por ID
     */
    public function test_recuperar_funcionario_por_id()
    {
        $funcionario = funcionario::create([
            'nome' => 'João da Silva',
            'email' => 'joao@example.com',
            'cargo' => 'Desenvolvedor',
        ]);

        $recuperado = funcionario::find($funcionario->id);

        $this->assertNotNull($recuperado);
        $this->assertEquals($funcionario->nome, $recuperado->nome);
        $this->assertEquals($funcionario->email, $recuperado->email);
    }

    /**
     * Teste: Listar todos os funcionários
     */
    public function test_listar_todos_funcionarios()
    {
        funcionario::create([
            'nome' => 'Funcionário 1',
            'email' => 'func1@example.com',
            'cargo' => 'Desenvolvedor',
        ]);

        funcionario::create([
            'nome' => 'Funcionário 2',
            'email' => 'func2@example.com',
            'cargo' => 'Designer',
        ]);

        $todos = funcionario::all();

        $this->assertCount(2, $todos);
    }

    /**
     * Teste: Valores preenchíveis (fillable)
     */
    public function test_atributos_fillable()
    {
        $funcionario = new funcionario();
        $fillable = $funcionario->getFillable();

        $this->assertContains('nome', $fillable);
        $this->assertContains('email', $fillable);
        $this->assertContains('cargo', $fillable);
    }

    /**
     * Teste: Campos null são permissíveis
     */
    public function test_cargo_pode_ser_nulo()
    {
        $funcionario = funcionario::create([
            'nome' => 'Sem Cargo',
            'email' => 'sem@cargo.com',
        ]);

        $this->assertNull($funcionario->cargo);
    }

    /**
     * Teste: Timestamps são criados automaticamente
     */
    public function test_timestamps_sao_criados_automaticamente()
    {
        $funcionario = funcionario::create([
            'nome' => 'Novo Funcionário',
            'email' => 'novo@example.com',
            'cargo' => 'Novato',
        ]);

        $this->assertNotNull($funcionario->created_at);
        $this->assertNotNull($funcionario->updated_at);
    }
}
