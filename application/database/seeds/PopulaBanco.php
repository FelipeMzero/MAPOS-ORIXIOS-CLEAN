<?php

class PopulaBanco extends Seeder
{
    public function run()
    {
        echo 'Running PopulaBanco Seeder...' . PHP_EOL;

        // Desativar chaves estrangeiras temporariamente
        $this->db->query('SET FOREIGN_KEY_CHECKS = 0;');

        // Limpar dados existentes para evitar duplicidade
        $this->db->truncate('emitente');
        $this->db->truncate('clientes');
        $this->db->truncate('produtos');
        $this->db->truncate('tecnicos');
        $this->db->truncate('servicos');
        $this->db->truncate('os');
        $this->db->truncate('produtos_os');
        $this->db->truncate('servicos_os');

        // 1. Cadastrar Emitente
        $emitente = [
            'id' => 1,
            'nome' => 'OrixiOs Serviços de Tecnologia LTDA',
            'cnpj' => '12.345.678/0001-90',
            'cpf' => '',
            'ie' => '111.222.333.444',
            'rua' => 'Avenida Principal',
            'numero' => '1000',
            'bairro' => 'Centro',
            'cidade' => 'Oriximiná',
            'uf' => 'PA',
            'telefone' => '(93) 3544-1234',
            'email' => 'contato@orixios.com.br',
            'cep' => '68270-000',
            'url_logo' => ''
        ];
        $this->db->insert('emitente', $emitente);
        echo 'Emitente cadastrado com sucesso.' . PHP_EOL;

        // 2. Cadastrar Clientes
        $clientes = [
            [
                'idClientes' => 1,
                'nomeCliente' => 'João da Silva',
                'sexo' => 'Masculino',
                'pessoa_fisica' => 1,
                'documento' => '123.456.789-00',
                'telefone' => '(93) 99123-4567',
                'celular' => '(93) 99123-4567',
                'email' => 'joao.silva@email.com',
                'senha' => password_hash('123456', PASSWORD_DEFAULT),
                'dataCadastro' => date('Y-m-d'),
                'rua' => 'Rua das Flores',
                'numero' => '123',
                'bairro' => 'Fátima',
                'cidade' => 'Oriximiná',
                'estado' => 'PA',
                'cep' => '68270-000',
                'fornecedor' => 0
            ],
            [
                'idClientes' => 2,
                'nomeCliente' => 'Maria Souza de Oliveira',
                'sexo' => 'Feminino',
                'pessoa_fisica' => 0,
                'documento' => '98.765.432/0001-00',
                'telefone' => '(93) 3544-5678',
                'celular' => '(93) 99876-5432',
                'email' => 'contato@mariasouza.com',
                'senha' => password_hash('123456', PASSWORD_DEFAULT),
                'dataCadastro' => date('Y-m-d'),
                'rua' => 'Travessa Santo Antônio',
                'numero' => '456',
                'bairro' => 'Santana',
                'cidade' => 'Oriximiná',
                'estado' => 'PA',
                'cep' => '68270-000',
                'fornecedor' => 0
            ]
        ];
        foreach ($clientes as $cliente) {
            $this->db->insert('clientes', $cliente);
        }
        echo 'Clientes cadastrados com sucesso.' . PHP_EOL;

        // 3. Cadastrar Produtos
        $produtos = [
            [
                'idProdutos' => 1,
                'codDeBarra' => '7891234567890',
                'descricao' => 'Roteador Wi-Fi TP-Link Archer C6',
                'unidade' => 'UN',
                'precoCompra' => 120.00,
                'precoVenda' => 220.00,
                'estoque' => 50,
                'estoqueMinimo' => 5,
                'saida' => 0,
                'entrada' => 1
            ],
            [
                'idProdutos' => 2,
                'codDeBarra' => '7891234567891',
                'descricao' => 'Cabo de Rede Cat6 305m',
                'unidade' => 'CX',
                'precoCompra' => 180.00,
                'precoVenda' => 299.90,
                'estoque' => 15,
                'estoqueMinimo' => 2,
                'saida' => 0,
                'entrada' => 1
            ],
            [
                'idProdutos' => 3,
                'codDeBarra' => '7891234567892',
                'descricao' => 'SSD Kingston 480GB SATA3',
                'unidade' => 'UN',
                'precoCompra' => 110.00,
                'precoVenda' => 199.00,
                'estoque' => 30,
                'estoqueMinimo' => 3,
                'saida' => 0,
                'entrada' => 1
            ]
        ];
        foreach ($produtos as $produto) {
            $this->db->insert('produtos', $produto);
        }
        echo 'Produtos cadastrados com sucesso.' . PHP_EOL;

        // 4. Cadastrar Técnicos
        $tecnicos = [
            [
                'idTecnicos' => 1,
                'nome' => 'Carlos Souza',
                'cpf' => '234.567.890-11',
                'telefone' => '(93) 99111-2222',
                'email' => 'carlos.tecnico@orixios.com.br',
                'logradouro' => 'Rua 24 de Dezembro',
                'numero' => '789',
                'bairro' => 'Cidade Nova',
                'cidade' => 'Oriximiná',
                'estado' => 'PA',
                'cep' => '68270-000',
                'cargo' => 'Técnico de Redes',
                'situacao' => 'Ativo'
            ],
            [
                'idTecnicos' => 2,
                'nome' => 'Ana Paula Costa',
                'cpf' => '345.678.901-22',
                'telefone' => '(93) 99222-3333',
                'email' => 'ana.tecnica@orixios.com.br',
                'logradouro' => 'Rua Barão do Rio Branco',
                'numero' => '321',
                'bairro' => 'Centro',
                'cidade' => 'Oriximiná',
                'estado' => 'PA',
                'cep' => '68270-000',
                'cargo' => 'Técnica em Hardware',
                'situacao' => 'Ativo'
            ]
        ];
        foreach ($tecnicos as $tecnico) {
            $this->db->insert('tecnicos', $tecnico);
        }
        echo 'Técnicos cadastrados com sucesso.' . PHP_EOL;

        // 5. Cadastrar Serviços
        $servicos = [
            [
                'idServicos' => 1,
                'nome' => 'Formatação de Computador',
                'descricao' => 'Instalação de S.O., drivers e backup de dados',
                'preco' => 120.00
            ],
            [
                'idServicos' => 2,
                'nome' => 'Configuração de Roteador / Rede Wi-Fi',
                'descricao' => 'Configuração de redes domésticas ou corporativas',
                'preco' => 80.00
            ],
            [
                'idServicos' => 3,
                'nome' => 'Instalação de Câmeras de Segurança (CFTV)',
                'descricao' => 'Instalação física e configuração de acesso remoto',
                'preco' => 150.00
            ]
        ];
        foreach ($servicos as $servico) {
            $this->db->insert('servicos', $servico);
        }
        echo 'Serviços cadastrados com sucesso.' . PHP_EOL;

        // 6. Cadastrar Ordens de Serviço (OS)
        $os_data = [
            [
                'idOs' => 1,
                'dataInicial' => '2026-06-01',
                'dataFinal' => '2026-06-05',
                'garantia' => '90 dias',
                'descricaoProduto' => 'Notebook Dell Inspiron 15',
                'defeito' => 'Lentidão extrema e travamentos constantes',
                'status' => 'Finalizado',
                'observacoes' => 'Realizada a formatação com instalação de SSD de alta velocidade.',
                'laudoTecnico' => 'Substituído o HDD defeituoso por SSD Kingston 480GB e reinstalado o Windows 11 com todos os drivers.',
                'valorTotal' => 300.00, // Desconto: (1 SSD * 199.00) + (1 Formatação * 120.00) = 319.00 -> desconto de 19.00 = 300.00
                'desconto' => 19.00,
                'valor_desconto' => 19.00,
                'tipo_desconto' => 'real',
                'clientes_id' => 1, // João da Silva
                'usuarios_id' => 1, // Admin (Inserido pelo Usuarios Seeder)
                'faturado' => 1,
                'tecnico_id' => 2 // Ana Paula Costa
            ],
            [
                'idOs' => 2,
                'dataInicial' => '2026-06-10',
                'dataFinal' => null,
                'garantia' => '',
                'descricaoProduto' => 'Infraestrutura da Loja Física (Rede local)',
                'defeito' => 'Configurar novos pontos de acesso Wi-Fi e organizar cabos.',
                'status' => 'Em Andamento',
                'observacoes' => 'Requer passagem de cabo de rede Cat6.',
                'laudoTecnico' => '',
                'valorTotal' => 379.90, // 1 Caixa de cabo (299.90) + 1 Configuração Roteador (80.00) = 379.90
                'desconto' => 0.00,
                'valor_desconto' => 0.00,
                'tipo_desconto' => null,
                'clientes_id' => 2, // Maria Souza de Oliveira
                'usuarios_id' => 1,
                'faturado' => 0,
                'tecnico_id' => 1 // Carlos Souza
            ]
        ];
        foreach ($os_data as $os) {
            $this->db->insert('os', $os);
        }
        echo 'Ordens de Serviço (OS) cadastradas com sucesso.' . PHP_EOL;

        // 7. Associar Produtos e Serviços às OSs correspondentes
        $produtos_os = [
            [
                'quantidade' => 1,
                'descricao' => 'SSD Kingston 480GB SATA3',
                'preco' => 199.00,
                'os_id' => 1,
                'produtos_id' => 3,
                'subTotal' => 199.00
            ],
            [
                'quantidade' => 1,
                'descricao' => 'Cabo de Rede Cat6 305m',
                'preco' => 299.90,
                'os_id' => 2,
                'produtos_id' => 2,
                'subTotal' => 299.90
            ]
        ];
        foreach ($produtos_os as $po) {
            $this->db->insert('produtos_os', $po);
        }

        $servicos_os = [
            [
                'servico' => 'Formatação de Computador',
                'quantidade' => 1,
                'preco' => 120.00,
                'os_id' => 1,
                'servicos_id' => 1,
                'subTotal' => 120.00
            ],
            [
                'servico' => 'Configuração de Roteador / Rede Wi-Fi',
                'quantidade' => 1,
                'preco' => 80.00,
                'os_id' => 2,
                'servicos_id' => 2,
                'subTotal' => 80.00
            ]
        ];
        foreach ($servicos_os as $so) {
            $this->db->insert('servicos_os', $so);
        }
        echo 'Vínculos de produtos e serviços às OSs cadastrados com sucesso.' . PHP_EOL;

        // Reativar chaves estrangeiras
        $this->db->query('SET FOREIGN_KEY_CHECKS = 1;');

        echo 'PopulaBanco Seeder finalizado!' . PHP_EOL;
    }
}
