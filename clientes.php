<?php
$titulo = 'Clientes';
require_once 'templates/header.php';
require_once 'includes/funcoes.php';
require_once 'config/conexao.php';

$clientes = buscarClientes($conexao);

$busca = $_GET['busca'] ?? '';
$clientes = filtrarPorNome($clientes, $busca);

$mensagem = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nomeNovo = $_POST['nome'] ?? '';
    $documentoNovo = $_POST['documento'] ?? '';

    $resultadoValidacao = validarCliente($nomeNovo, $documentoNovo);

    if ($resultadoValidacao == 'ok') {
        $mensagem = 'Cliente "' . htmlspecialchars($nomeNovo) . '" pronto para ser salvo (conecte o banco de dados para gravar de fato).';
    } else {
        $mensagem = $resultadoValidacao;
    }
}
?>

<div class="container mt-4">

    <h3 class="titulo-pagina"><i class="bi bi-people-fill me-2"></i>Clientes</h3>

    <img src="assets/img/destaque-parceria.png" alt="Parceria que impulsiona resultados" class="imagem-secao">

    <?php if ($mensagem): ?>
    <div class="alert alert-info"><?php echo $mensagem; ?></div>
    <?php endif; ?>

    <div class="cartao-pagina mb-4">
        <h5 class="mb-3 fw-bold"><i class="bi bi-person-plus me-2 text-primary"></i>Novo Cliente</h5>
        <form method="POST" action="clientes.php">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nome Completo / Razão Social</label>
                    <input type="text" class="form-control" name="nome" placeholder="Ex: João da Silva" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">CPF / CNPJ</label>
                    <input type="text" class="form-control" name="documento" placeholder="000.000.000-00" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Telefone</label>
                    <input type="text" class="form-control" name="telefone" placeholder="(11) 9 0000-0000">
                </div>
                <div class="col-md-6">
                    <label class="form-label">E-mail</label>
                    <input type="email" class="form-control" name="email" placeholder="email@exemplo.com">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Salvar Cliente
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="cartao-pagina">
        <h5 class="mb-3 fw-bold"><i class="bi bi-list-ul me-2 text-primary"></i>Clientes Cadastrados</h5>

        <form method="GET" action="clientes.php" class="row g-2 mb-3">
            <div class="col-md-4">
                <input type="text" class="form-control" name="busca" placeholder="Pesquisar por nome..." value="<?php echo htmlspecialchars($busca); ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-primary w-100">
                    <i class="bi bi-search me-1"></i> Buscar
                </button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nome</th>
                        <th>CPF / CNPJ</th>
                        <th>E-mail</th>
                        <th>Telefone</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($clientes) == 0): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted">Nenhum cliente encontrado.</td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($clientes as $c): ?>
                        <tr>
                            <td><?php echo $c['id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($c['nome']); ?></strong></td>
                            <td><?php echo htmlspecialchars($c['documento'] ?? $c['cpf_cnpj'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($c['email']); ?></td>
                            <td><?php echo htmlspecialchars($c['telefone']); ?></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary me-1" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger" title="Excluir">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php require_once 'templates/footer.php'; ?>
