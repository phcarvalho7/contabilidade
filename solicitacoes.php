<?php
$titulo = 'Solicitações';
require_once 'templates/header.php';
require_once 'includes/funcoes.php';
require_once 'config/conexao.php';

$solicitacoes = buscarSolicitacoes($conexao);
$clientes     = buscarClientes($conexao);
$servicos     = buscarServicos($conexao);
$funcionarios = buscarFuncionarios($conexao);
?>

<div class="container mt-4">

    <h3 class="titulo-pagina"><i class="bi bi-file-text-fill me-2"></i>Solicitações</h3>

    <div class="cartao-pagina mb-4">
        <h5 class="mb-3 fw-bold"><i class="bi bi-plus-circle me-2 text-primary"></i>Nova Solicitação</h5>
        <form method="POST" action="solicitacoes.php">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Cliente</label>
                    <select class="form-select" name="id_cliente" required>
                        <option value="">Selecione...</option>
                        <?php foreach ($clientes as $c): ?>
                        <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['nome']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Serviço</label>
                    <select class="form-select" name="id_servico" required>
                        <option value="">Selecione...</option>
                        <?php foreach ($servicos as $s): ?>
                        <option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['nome']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Funcionário Responsável</label>
                    <select class="form-select" name="id_funcionario">
                        <option value="">Selecione...</option>
                        <?php foreach ($funcionarios as $f): ?>
                        <option value="<?php echo $f['id']; ?>"><?php echo htmlspecialchars($f['nome']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Data</label>
                    <input type="date" class="form-control" name="data_solicitacao" value="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-save"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="cartao-pagina">
        <h5 class="mb-3 fw-bold"><i class="bi bi-list-ul me-2 text-primary"></i>Solicitações Registradas</h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Cliente</th>
                        <th>Serviço</th>
                        <th>Funcionário</th>
                        <th>Data</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($solicitacoes as $sol): ?>
                    <tr>
                        <td><?php echo $sol['id']; ?></td>
                        <td><strong><?php echo htmlspecialchars($sol['cliente']); ?></strong></td>
                        <td><?php echo htmlspecialchars($sol['servico']); ?></td>
                        <td><?php echo htmlspecialchars($sol['funcionario']); ?></td>
                        <td><?php echo date('d/m/Y', strtotime($sol['data'])); ?></td>
                        <td>
                            <span class="badge bg-<?php echo corStatus($sol['status']); ?>">
                                <?php echo htmlspecialchars($sol['status']); ?>
                            </span>
                        </td>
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
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php require_once 'templates/footer.php'; ?>
