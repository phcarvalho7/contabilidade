<?php




function dadosClientes() {
    return [
        ['id' => 1, 'nome' => 'Maria Silva',      'documento' => '123.456.789-00',    'email' => 'maria@email.com',  'telefone' => '(11) 91234-5678', 'cadastro' => '2024-01-15'],
        ['id' => 2, 'nome' => 'Empresa ABC Ltda', 'documento' => '12.345.678/0001-90','email' => 'abc@empresa.com',  'telefone' => '(11) 3456-7890',  'cadastro' => '2024-02-20'],
        ['id' => 3, 'nome' => 'João Pereira',     'documento' => '987.654.321-00',    'email' => 'joao@email.com',   'telefone' => '(11) 98765-4321', 'cadastro' => '2024-03-05'],
    ];
}

function dadosServicos() {
    return [
        ['id' => 1, 'nome' => 'Abertura de Empresa',         'descricao' => 'Registro e regularização de CNPJ.',               'valor' => 1500.00],
        ['id' => 2, 'nome' => 'Declaração de Imposto de Renda', 'descricao' => 'IRPF pessoa física anual.',                    'valor' => 350.00],
        ['id' => 3, 'nome' => 'Contabilidade Mensal',        'descricao' => 'Escrituração contábil e fiscal mensal.',          'valor' => 800.00],
        ['id' => 4, 'nome' => 'Folha de Pagamento',          'descricao' => 'Processamento da folha e encargos trabalhistas.', 'valor' => 450.00],
    ];
}

function dadosFuncionarios() {
    return [
        ['id' => 1, 'nome' => 'Carlos Souza', 'cargo' => 'Contador',         'email' => 'carlos@contafacil.com.br', 'telefone' => '(11) 91111-2222', 'salario' => 5500.00],
        ['id' => 2, 'nome' => 'Ana Lima',     'cargo' => 'Auxiliar Contábil','email' => 'ana@contafacil.com.br',    'telefone' => '(11) 93333-4444', 'salario' => 3200.00],
    ];
}

function dadosSolicitacoes() {
    return [
        ['id' => 1, 'cliente' => 'Maria Silva',      'servico' => 'Declaração de IR',     'funcionario' => 'Carlos Souza', 'data' => '2024-04-10', 'status' => 'Em andamento'],
        ['id' => 2, 'cliente' => 'Empresa ABC Ltda', 'servico' => 'Contabilidade Mensal', 'funcionario' => 'Ana Lima',     'data' => '2024-04-12', 'status' => 'Concluído'],
        ['id' => 3, 'cliente' => 'João Pereira',     'servico' => 'Abertura de Empresa',  'funcionario' => 'Carlos Souza', 'data' => '2024-04-15', 'status' => 'Pendente'],
    ];
}

function dadosPagamentos() {
    return [
        ['id' => 1, 'solicitacao' => 1, 'cliente' => 'Maria Silva',      'valor' => 350.00, 'data' => '2024-04-20', 'forma' => 'PIX'],
        ['id' => 2, 'solicitacao' => 2, 'cliente' => 'Empresa ABC Ltda', 'valor' => 800.00, 'data' => '2024-04-22', 'forma' => 'Transferência'],
    ];
}

function buscarClientes($conexao) {
    if ($conexao !== null) {
        $consulta = $conexao->query("SELECT * FROM clientes ORDER BY id");
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }
    return dadosClientes();
}

function buscarServicos($conexao) {
    if ($conexao !== null) {
        $consulta = $conexao->query("SELECT * FROM servicos ORDER BY id");
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }
    return dadosServicos();
}

function buscarFuncionarios($conexao) {
    if ($conexao !== null) {
        $consulta = $conexao->query("SELECT * FROM funcionarios ORDER BY id");
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }
    return dadosFuncionarios();
}

function buscarSolicitacoes($conexao) {
    if ($conexao !== null) {
        $consulta = $conexao->query("SELECT * FROM solicitacoes ORDER BY id");
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }
    return dadosSolicitacoes();
}

function buscarPagamentos($conexao) {
    if ($conexao !== null) {
        $consulta = $conexao->query("SELECT * FROM pagamentos ORDER BY id");
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }
    return dadosPagamentos();
}

function calcularValorComDesconto($valor, $percentualDesconto) {
    if ($percentualDesconto < 0 || $percentualDesconto > 100) {
        return $valor;
    } else {
        $desconto = $valor * ($percentualDesconto / 100);
        return $valor - $desconto;
    }
}

function calcularTotal($itens, $campoValor) {
    $total = 0;

    $i = 0;
    while ($i < count($itens)) {
        $total = $total + $itens[$i][$campoValor];
        $i++;
    }

    return $total;
}

function formatarMoeda($valor) {
    return 'R$ ' . number_format($valor, 2, ',', '.');
}

function filtrarPorNome($lista, $termoBusca) {
    if (empty($termoBusca)) {
        return $lista;
    }

    $resultado = [];

    foreach ($lista as $item) {
        if (stripos($item['nome'], $termoBusca) !== false) {
            $resultado[] = $item;
        }
    }

    return $resultado;
}

function filtrarServicosPorValorMinimo($servicos, $valorMinimo) {
    $resultado = [];

    foreach ($servicos as $servico) {
        if ($servico['valor'] >= $valorMinimo) {
            $resultado[] = $servico;
        }
    }

    return $resultado;
}

function validarCliente($nome, $documento) {
    if (empty($nome)) {
        return 'O nome do cliente é obrigatório.';
    } elseif (empty($documento)) {
        return 'O CPF ou CNPJ é obrigatório.';
    } else {
        return 'ok';
    }
}

function validarServico($nome, $valor) {
    if (empty($nome)) {
        return 'O nome do serviço é obrigatório.';
    } elseif ($valor < 0) {
        return 'O valor do serviço não pode ser negativo.';
    } else {
        return 'ok';
    }
}

function corStatus($status) {
    if ($status == 'Concluído') {
        return 'success';
    } elseif ($status == 'Em andamento') {
        return 'warning';
    } elseif ($status == 'Pendente') {
        return 'secondary';
    } else {
        return 'danger';
    }
}
