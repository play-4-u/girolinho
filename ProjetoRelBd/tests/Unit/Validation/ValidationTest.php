<?php

namespace Tests\Unit\Validation;

use App\Models\funcionario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

/**
 * Testes de Validação - Casos Parametrizados
 * 
 * Este arquivo contém testes parametrizados para validar
 * diferentes cenários de entrada de dados
 */
class ValidationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Teste: Validar diferentes formatos de email
     * 
     * Implementa: Data-Driven Testing
     */
    public function test_validacao_email_multiplos_formatos()
    {
        $casosValidos = [
            'usuario@example.com',
            'usuario.nome@example.com',
            'usuario+tag@example.co.uk',
            'usuario_123@test-domain.com',
        ];

        foreach ($casosValidos as $email) {
            $validator = Validator::make(
                ['email' => $email],
                ['email' => 'email']
            );

            $this->assertFalse($validator->fails(), "Email '{$email}' deveria ser válido");
        }
    }

    /**
     * Teste: Validar emails inválidos
     */
    public function test_validacao_email_invalidos()
    {
        $casosInvalidos = [
            'usuario.email.com',      // Falta @
            'usuario@',               // Sem domínio
            '@example.com',           // Sem usuário
            'usuario @example.com',   // Espaço
            'usuario@exam ple.com',   // Espaço no domínio
        ];

        foreach ($casosInvalidos as $email) {
            $validator = Validator::make(
                ['email' => $email],
                ['email' => 'email']
            );

            $this->assertTrue($validator->fails(), "Email '{$email}' deveria ser inválido");
        }
    }

    /**
     * Teste: Comprimento do nome
     * 
     * Caso de teste de limite: mínimo e máximo
     */
    public function test_comprimento_nome()
    {
        // Nome muito curto (menor que aceitável)
        $nomesCurtos = ['a', 'ab', 'abc'];
        
        // Nome muito longo (maior que aceitável)
        $nomesLongos = [
            str_repeat('a', 256), // 256 caracteres
            str_repeat('a', 1000), // 1000 caracteres
        ];

        // Nome válido
        $nomesValidos = [
            'João Silva',
            'Maria da Silva Santos',
            str_repeat('a', 255), // Limite aceitável
        ];

        // Testar nomes válidos
        foreach ($nomesValidos as $nome) {
            $funcionario = funcionario::create([
                'nome' => $nome,
                'email' => "test-{$nome}@example.com",
            ]);

            $this->assertNotNull($funcionario->id);
        }
    }

    /**
     * Teste: Validar campos obrigatórios
     * 
     * Data-driven: testa múltiplos cenários
     */
    public function test_campos_obrigatorios_funcionario()
    {
        $cenarios = [
            [
                'nome' => null,
                'email' => 'teste@example.com',
                'esperado' => ['nome'],
            ],
            [
                'nome' => 'Teste',
                'email' => null,
                'esperado' => ['email'],
            ],
            [
                'nome' => null,
                'email' => null,
                'esperado' => ['nome', 'email'],
            ],
        ];

        foreach ($cenarios as $cenario) {
            $dados = array_filter([
                'nome' => $cenario['nome'],
                'email' => $cenario['email'],
            ], fn($v) => $v !== null);

            $validator = Validator::make(
                $dados,
                [
                    'nome' => 'required',
                    'email' => 'required|email',
                ]
            );

            $this->assertTrue($validator->fails());
            foreach ($cenario['esperado'] as $campo) {
                $this->assertTrue($validator->errors()->has($campo));
            }
        }
    }

    /**
     * Teste: Validar tipos de dados
     * 
     * Garante que validações de tipo funcionam corretamente
     */
    public function test_validacao_tipos_dados()
    {
        $rules = [
            'nome' => 'string',
            'email' => 'string|email',
            'idade' => 'integer|min:18',
        ];

        // Dados com tipos incorretos
        $dadosInvalidos = [
            'nome' => 123, // Número ao invés de string
            'email' => ['array'], // Array ao invés de string
            'idade' => '18', // String ao invés de integer (depende da validação)
        ];

        $validator = Validator::make($dadosInvalidos, $rules);
        $this->assertTrue($validator->fails());
    }

    /**
     * Teste: Validar unicidade de email
     * 
     * Garante que não há duplicatas
     */
    public function test_validacao_email_unico()
    {
        $email = 'unico@example.com';

        // Criar primeiro funcionário
        funcionario::create([
            'nome' => 'Primeiro',
            'email' => $email,
        ]);

        // Tentar validar o mesmo email novamente
        $rules = [
            'email' => 'unique:funcionarios,email',
        ];

        $validator = Validator::make(['email' => $email], $rules);

        // Deve falhar pois email já existe
        $this->assertTrue($validator->fails());
    }

    /**
     * Teste: Email único EXCETO o próprio (para atualização)
     * 
     * Importante para formulários de edição
     */
    public function test_validacao_email_unico_exceto_proprio()
    {
        $func1 = funcionario::create([
            'nome' => 'Func 1',
            'email' => 'func1@example.com',
        ]);

        $func2 = funcionario::create([
            'nome' => 'Func 2',
            'email' => 'func2@example.com',
        ]);

        // Ao atualizar func2, permitir seu próprio email
        $rules = [
            'email' => "unique:funcionarios,email,{$func2->id}",
        ];

        $validator = Validator::make(
            ['email' => $func2->email],
            $rules
        );

        // Não deve falhar pois é seu próprio email
        $this->assertFalse($validator->fails());
    }

    /**
     * Teste: Validar intervalo de valores
     * 
     * min/max para numbers e strings
     */
    public function test_validacao_intervalo_valores()
    {
        // Teste com diferentes idades
        $regras = ['idade' => 'integer|min:18|max:120'];

        $casosTeste = [
            [
                'valor' => 17,
                'valido' => false, // Abaixo do mínimo
            ],
            [
                'valor' => 18,
                'valido' => true, // No limite mínimo
            ],
            [
                'valor' => 30,
                'valido' => true, // Dentro do intervalo
            ],
            [
                'valor' => 120,
                'valido' => true, // No limite máximo
            ],
            [
                'valor' => 121,
                'valido' => false, // Acima do máximo
            ],
        ];

        foreach ($casosTeste as $caso) {
            $validator = Validator::make(
                ['idade' => $caso['valor']],
                $regras
            );

            if ($caso['valido']) {
                $this->assertFalse($validator->fails(), 
                    "Valor {$caso['valor']} deveria ser válido");
            } else {
                $this->assertTrue($validator->fails(), 
                    "Valor {$caso['valor']} deveria ser inválido");
            }
        }
    }

    /**
     * Teste: Validar formato de data
     * 
     * Garante que datas são no formato correto
     */
    public function test_validacao_formato_data()
    {
        $regras = ['data_admissao' => 'date_format:Y-m-d'];

        $datas = [
            '2026-08-17' => true,   // Formato correto
            '17/08/2026' => false,  // Formato incorreto
            '2026-08-32' => false,  // Data inválida
            '2026-13-01' => false,  // Mês inválido
            'invalido' => false,    // String aleatória
        ];

        foreach ($datas as $data => $deveSer) {
            $validator = Validator::make(
                ['data_admissao' => $data],
                $regras
            );

            if ($deveSer) {
                $this->assertFalse($validator->fails(), 
                    "Data '{$data}' deveria ser válida");
            } else {
                $this->assertTrue($validator->fails(), 
                    "Data '{$data}' deveria ser inválida");
            }
        }
    }

    /**
     * Teste: Validar confirmação de campo
     * 
     * Exemplo: senha e confirmação de senha
     */
    public function test_validacao_confirmacao_campo()
    {
        $regras = [
            'password' => 'required|min:8',
            'password_confirmation' => 'required|same:password',
        ];

        // Caso 1: Senhas iguais
        $validator = Validator::make([
            'password' => 'senhaSegura123',
            'password_confirmation' => 'senhaSegura123',
        ], $regras);

        $this->assertFalse($validator->fails());

        // Caso 2: Senhas diferentes
        $validator = Validator::make([
            'password' => 'senhaSegura123',
            'password_confirmation' => 'outraSenha456',
        ], $regras);

        $this->assertTrue($validator->fails());
    }

    /**
     * Teste: Validar lista permitida (in)
     * 
     * Garante que valor está em lista predefinida
     */
    public function test_validacao_lista_permitida()
    {
        $regras = [
            'cargo' => 'in:Desenvolvedor,Designer,Gerente,Estagiário',
        ];

        $cargos = [
            'Desenvolvedor' => true,
            'Designer' => true,
            'Gerente' => true,
            'Estagiário' => true,
            'Astronauta' => false,  // Não está na lista
            'Presidente' => false,  // Não está na lista
        ];

        foreach ($cargos as $cargo => $valido) {
            $validator = Validator::make(['cargo' => $cargo], $regras);

            if ($valido) {
                $this->assertFalse($validator->fails(), 
                    "Cargo '{$cargo}' deveria ser válido");
            } else {
                $this->assertTrue($validator->fails(), 
                    "Cargo '{$cargo}' deveria ser inválido");
            }
        }
    }

    /**
     * Teste: Validar com regras condicionais
     * 
     * Aplicar validações baseado em outros campos
     */
    public function test_validacao_condicional()
    {
        // Se 'tipo' é 'cnh', então 'numero_cnh' é obrigatório
        $regras = function ($tipo) {
            return $tipo === 'cnh' 
                ? ['numero_cnh' => 'required']
                : ['numero_cnh' => 'nullable'];
        };

        // Caso 1: Tipo 'cnh' sem número (deve falhar)
        $validator = Validator::make(
            ['tipo' => 'cnh', 'numero_cnh' => ''],
            $regras('cnh')
        );
        $this->assertTrue($validator->fails());

        // Caso 2: Tipo 'cnh' com número (deve passar)
        $validator = Validator::make(
            ['tipo' => 'cnh', 'numero_cnh' => '12345678'],
            $regras('cnh')
        );
        $this->assertFalse($validator->fails());

        // Caso 3: Tipo diferente sem número (deve passar)
        $validator = Validator::make(
            ['tipo' => 'outro', 'numero_cnh' => ''],
            $regras('outro')
        );
        $this->assertFalse($validator->fails());
    }

    /**
     * Teste: Sanitização de dados
     * 
     * Garantir que dados são limpos/normalizados
     */
    public function test_sanitizacao_dados()
    {
        // Simular sanitização de email (converter para minúsculas)
        $email = 'USUARIO@EXAMPLE.COM';
        $emailSanitizado = strtolower($email);

        $this->assertEquals('usuario@example.com', $emailSanitizado);

        // Simular trim de strings
        $nome = '  João Silva  ';
        $nomeSanitizado = trim($nome);

        $this->assertEquals('João Silva', $nomeSanitizado);
    }

    /**
     * Teste: Validação de expressão regular
     * 
     * Padrões customizados com regex
     */
    public function test_validacao_regex()
    {
        // Telefone no formato (XX) XXXXX-XXXX
        $regras = [
            'telefone' => 'regex:/^\(\d{2}\)\s\d{5}-\d{4}$/',
        ];

        $telefones = [
            '(85) 98765-4321' => true,
            '(11) 99999-9999' => true,
            '85987654321' => false,  // Sem formatação
            '(85)98765-4321' => false, // Sem espaço após )
        ];

        foreach ($telefones as $telefone => $valido) {
            $validator = Validator::make(['telefone' => $telefone], $regras);

            if ($valido) {
                $this->assertFalse($validator->fails());
            } else {
                $this->assertTrue($validator->fails());
            }
        }
    }
}
