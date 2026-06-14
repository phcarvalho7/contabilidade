<?php
$titulo = 'Pagamentos';
require_once 'templates/header.php';
require_once 'includes/funcoes.php';
require_once 'config/conexao.php';

$pagamentos   = buscarPagamentos($conexao);
$solicitacoes = buscarSolicitacoes($conexao);

$totalRecebido = calcularTotal($pagamentos, 'valor');
?>

<div class="container mt-4">

    <h3 class="titulo-pagina"><i class="bi bi-cash-coin me-2"></i>Pagamentos</h3>

    <img src="assets/img/destaque-dados.png" alt="Dados que viram estratégias" class="imagem-secao">

    <div class="cartao-pagina mb-4">
        <h5 class="mb-3 fw-bold"><i class="bi bi-plus-circle me-2 text-primary"></i>Registrar Pagamento</h5>
        <form method="POST" action="pagamentos.php">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Solicitação</label>
                    <select class="form-select" name="id_solicitacao" required>
                        <option value="">Selecione...</option>
                        <?php foreach ($solicitacoes as $sol): ?>
                        <option value="<?php echo $sol['id']; ?>">
                            Sol. #<?php echo $sol['id']; ?> — <?php echo htmlspecialchars($sol['cliente']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Valor Pago (R$)</label>
                    <input type="number" step="0.01" class="form-control" name="valor_pago" placeholder="0,00" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Forma de Pagamento</label>
                    <select class="form-select" name="forma_pagamento">
                        <option value="">Selecione...</option>
                        <option>PIX</option>
                        <option>Transferência</option>
                        <option>Cartão de Crédito</option>
                        <option>Boleto</option>
                        <option>Dinheiro</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Data do Pagamento</label>
                    <input type="date" class="form-control" name="data_pagamento" value="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-save me-1"></i> Salvar
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="cartao-pagina">
        <h5 class="mb-3 fw-bold"><i class="bi bi-list-ul me-2 text-primary"></i>Pagamentos Registrados</h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Solicitação</th>
                        <th>Cliente</th>
                        <th>Valor Pago</th>
                        <th>Data</th>
                        <th>Forma</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($pagamentos) == 0): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">Nenhum pagamento registrado.</td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($pagamentos as $p): ?>
                        <tr>
                            <td><?php echo $p['id']; ?></td>
                            <td>Sol. #<?php echo $p['solicitacao']; ?></td>
                            <td><strong><?php echo htmlspecialchars($p['cliente']); ?></strong></td>
                            <td class="text-success fw-bold"><?php echo formatarMoeda($p['valor']); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($p['data'])); ?></td>
                            <td><span class="badge bg-primary"><?php echo htmlspecialchars($p['forma']); ?></span></td>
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
                <?php if (count($pagamentos) > 0): ?>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-end fw-bold">Total recebido:</td>
                        <td class="fw-bold text-primary"><?php echo formatarMoeda($totalRecebido); ?></td>
                        <td colspan="3"></td>
                    </tr>
                </tfoot>
                <?php endif; ?>
            </table>
        </div>
    </div>

</div>

<?php require_once 'templates/footer.php'; ?>
