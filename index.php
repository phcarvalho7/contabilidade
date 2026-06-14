<?php
$titulo = 'Início';
require_once 'templates/header.php';
require_once 'includes/funcoes.php';
require_once 'config/conexao.php';

$clientes      = buscarClientes($conexao);
$servicos      = buscarServicos($conexao);
$solicitacoes  = buscarSolicitacoes($conexao);
$pagamentos    = buscarPagamentos($conexao);
?>

<div class="banner-topo text-center">
    <div class="container">
        <h1><i class="bi bi-building me-2"></i>Bem-vindo ao ContaFácil</h1>
        <p class="mb-0">Sistema simples para organizar clientes, serviços, solicitações e pagamentos do escritório de contabilidade.</p>
    </div>
</div>

<div class="container">

    <?php if ($conexao === null): ?>
    <div class="cartao-pagina aviso-banco mb-4">
        <p class="mb-0">
            <i class="bi bi-info-circle me-2"></i>
            O banco de dados ainda não foi conectado. O sistema está exibindo
            <strong>dados de exemplo</strong> (definidos em <code>includes/funcoes.php</code>).
            Quando o banco for criado, basta preencher os dados em <code>config/conexao.php</code>.
        </p>
    </div>
    <?php endif; ?>

    <div class="row g-4 align-items-center mb-5">
        <div class="col-lg-7">
            <div class="cartao-pagina h-100">
                <img src="assets/img/logo-contafacil.png" alt="ContaFácil - Contabilidade que gera resultados" class="mb-3" style="max-width: 280px;">
                <h4 class="titulo-pagina">Sobre o sistema</h4>
                <p>
                    O <strong>ContaFácil</strong> foi criado para ajudar o escritório a organizar
                    as principais informações do dia a dia: clientes, serviços oferecidos,
                    solicitações em andamento e pagamentos recebidos.
                </p>

                <p class="fw-bold mb-2">Resumo atual:</p>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                        <i class="bi bi-people-fill text-primary me-2"></i>
                        <?php echo count($clientes); ?> clientes cadastrados
                    </li>
                    <li class="list-group-item">
                        <i class="bi bi-briefcase-fill text-success me-2"></i>
                        <?php echo count($servicos); ?> serviços disponíveis
                    </li>
                    <li class="list-group-item">
                        <i class="bi bi-file-text-fill text-warning me-2"></i>
                        <?php echo count($solicitacoes); ?> solicitações registradas
                    </li>
                    <li class="list-group-item">
                        <i class="bi bi-cash-coin text-info me-2"></i>
                        <?php echo count($pagamentos); ?> pagamentos registrados
                    </li>
                </ul>
            </div>
        </div>

        <div class="col-lg-5">
            <img src="assets/img/foto-financeiro.png" alt="Contabilidade ContaFácil" class="imagem-banner">
        </div>
    </div>

    <h4 class="titulo-pagina">Por que escolher a ContaFácil</h4>
    <div class="row g-4 mb-5">
        <div class="col-md-6">
            <div class="cartao-destaque">
                <img src="assets/img/destaque-precisao.png" alt="Precisão que gera confiança">
            </div>
        </div>
        <div class="col-md-6">
            <div class="cartao-destaque">
                <img src="assets/img/destaque-parceria.png" alt="Parceria que impulsiona resultados">
            </div>
        </div>
        <div class="col-md-6">
            <div class="cartao-destaque">
                <img src="assets/img/destaque-seguranca.png" alt="Segurança e tranquilidade">
            </div>
        </div>
        <div class="col-md-6">
            <div class="cartao-destaque">
                <img src="assets/img/destaque-dados.png" alt="Dados que viram estratégias">
            </div>
        </div>
    </div>

</div>

<?php require_once 'templates/footer.php'; ?>
