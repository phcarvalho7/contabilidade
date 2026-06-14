<?php
$titulo = 'Funcionários';
require_once 'templates/header.php';
require_once 'includes/funcoes.php';
require_once 'config/conexao.php';

$funcionarios = buscarFuncionarios($conexao);
?>

<div class="container mt-4">

    <h3 class="titulo-pagina"><i class="bi bi-person-badge-fill me-2"></i>Funcionários</h3>

    <img src="assets/img/destaque-seguranca.png" alt="Segurança e tranquilidade" class="imagem-secao">

    <div class="cartao-pagina mb-4">
        <h5 class="mb-3 fw-bold"><i class="bi bi-person-plus me-2 text-primary"></i>Novo Funcionário</h5>
        <form method="POST" action="funcionarios.php">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Nome Completo</label>
                    <input type="text" class="form-control" name="nome" placeholder="Ex: Carlos Souza" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Cargo</label>
                    <input type="text" class="form-control" name="cargo" placeholder="Ex: Contador">
                </div>
                <div class="col-md-3">
                    <label class="form-label">E-mail</label>
                    <input type="email" class="form-control" name="email" placeholder="email@contafacil.com.br">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Salário (R$)</label>
                    <input type="number" step="0.01" class="form-control" name="salario" placeholder="0,00">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Telefone</label>
                    <input type="text" class="form-control" name="telefone" placeholder="(11) 9 0000-0000">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Salvar Funcionário
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="cartao-pagina">
        <h5 class="mb-3 fw-bold"><i class="bi bi-list-ul me-2 text-primary"></i>Equipe Atual</h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nome</th>
                        <th>Cargo</th>
                        <th>E-mail</th>
                        <th>Telefone</th>
                        <th>Salário</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($funcionarios as $f): ?>
                    <tr>
                        <td><?php echo $f['id']; ?></td>
                        <td><strong><?php echo htmlspecialchars($f['nome']); ?></strong></td>
                        <td><?php echo htmlspecialchars($f['cargo']); ?></td>
                        <td><?php echo htmlspecialchars($f['email']); ?></td>
                        <td><?php echo htmlspecialchars($f['telefone']); ?></td>
                        <td class="text-success fw-bold"><?php echo formatarMoeda($f['salario']); ?></td>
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
