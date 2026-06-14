<?php
$titulo = 'Serviços';
require_once 'templates/header.php';
require_once 'includes/funcoes.php';
require_once 'config/conexao.php';

// Busca a lista de serviços (do banco ou dos dados de exemplo)
$servicos = buscarServicos($conexao);

// --- Pesquisa / Filtro pelo nome (Tech Forge) ---
$busca = $_GET['busca'] ?? '';
$servicos = filtrarPorNome($servicos, $busca);

// --- Soma do valor de todos os serviços, usando WHILE (Tech Forge) ---
$totalServicos = calcularTotal($servicos, 'valor');

// --- Calculadora de desconto (função com parâmetros e retorno) ---
$valorComDesconto = null;
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['calcular'])) {
    $valorInformado    = (float) ($_POST['valor'] ?? 0);
    $descontoInformado = (float) ($_POST['desconto'] ?? 0);

    $valorComDesconto = calcularValorComDesconto($valorInformado, $descontoInformado);
}
?>

<div class="container mt-4">

    <h3 class="titulo-pagina"><i class="bi bi-briefcase-fill me-2"></i>Serviços</h3>

    <img src="assets/img/destaque-precisao.png" alt="Precisão que gera confiança" class="imagem-secao">

    <div class="row g-4 mb-4">

        <!-- Cadastro de serviço -->
        <div class="col-lg-7">
            <div class="cartao-pagina h-100">
                <h5 class="mb-3 fw-bold"><i class="bi bi-plus-circle me-2 text-primary"></i>Novo Serviço</h5>
                <form method="POST" action="servicos.php">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nome do Serviço</label>
                            <input type="text" class="form-control" name="nome_servico" placeholder="Ex: Declaração de IR" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Descrição</label>
                            <input type="text" class="form-control" name="descricao" placeholder="Breve descrição">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Valor (R$)</label>
                            <input type="number" step="0.01" class="form-control" name="valor" placeholder="0,00">
                        </div>
                        <div class="col-12">
                            <button type="submit" name="salvar_servico" class="btn btn-primary">
                                <i class="bi bi-save me-1"></i> Salvar Serviço
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="cartao-pagina h-100">
                <h5 class="mb-3 fw-bold"><i class="bi bi-calculator me-2 text-primary"></i>Calculadora de Desconto</h5>
                <form method="POST" action="servicos.php">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Valor do Serviço (R$)</label>
                            <input type="number" step="0.01" class="form-control" name="valor" placeholder="Ex: 800.00" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Desconto (%)</label>
                            <input type="number" step="0.01" class="form-control" name="desconto" placeholder="Ex: 10" required>
                        </div>
                        <div class="col-12">
                            <button type="submit" name="calcular" class="btn btn-outline-primary">
                                <i class="bi bi-calculator me-1"></i> Calcular
                            </button>
                        </div>
                    </div>
                </form>

                <?php if ($valorComDesconto !== null): ?>
                <div class="alert alert-success mt-3 mb-0">
                    Valor final com desconto: <strong><?php echo formatarMoeda($valorComDesconto); ?></strong>
                </div>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <div class="cartao-pagina">
        <h5 class="mb-3 fw-bold"><i class="bi bi-list-ul me-2 text-primary"></i>Serviços Cadastrados</h5>

        <form method="GET" action="servicos.php" class="row g-2 mb-3">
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
                        <th>Serviço</th>
                        <th>Descrição</th>
                        <th>Valor</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($servicos) == 0): ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted">Nenhum serviço encontrado.</td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($servicos as $s): ?>
                        <tr>
                            <td><?php echo $s['id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($s['nome']); ?></strong></td>
                            <td><?php echo htmlspecialchars($s['descricao']); ?></td>
                            <td class="text-success fw-bold"><?php echo formatarMoeda($s['valor']); ?></td>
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
                <?php if (count($servicos) > 0): ?>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-end fw-bold">Total dos serviços listados:</td>
                        <td class="fw-bold text-primary"><?php echo formatarMoeda($totalServicos); ?></td>
                        <td></td>
                    </tr>
                </tfoot>
                <?php endif; ?>
            </table>
        </div>
    </div>

</div>

<?php require_once 'templates/footer.php'; ?>
