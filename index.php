<?php
$pageTitle = 'Início';
require __DIR__ . '/includes/header.php';

$pdo = getConnection();

$totals = [
    'Categorias' => (int) $pdo->query('SELECT COUNT(*) FROM categoria')->fetchColumn(),
    'Fornecedores' => (int) $pdo->query('SELECT COUNT(*) FROM fornecedor')->fetchColumn(),
    'Produtos' => (int) $pdo->query('SELECT COUNT(*) FROM produto')->fetchColumn(),
    'Promoções' => (int) $pdo->query('SELECT COUNT(*) FROM promocao')->fetchColumn(),
];

$lowStockStmt = $pdo->query(
    'SELECT p.nome, p.quantidade_estoque, c.nome AS categoria
     FROM produto p
     INNER JOIN categoria c ON c.id_categoria = p.id_categoria
     WHERE p.quantidade_estoque <= 10
     ORDER BY p.quantidade_estoque ASC
     LIMIT 6'
);
$lowStockProducts = $lowStockStmt->fetchAll();
?>

<section class="hero-band mb-4">
    <div class="row align-items-center g-3">
        <div class="col-lg-8">
            <h1 class="h2 fw-bold mb-2">FishHunt Manager</h1>
            <p class="mb-0">Sistema de estoque, produtos, fornecedores e promoções para loja de pesca e caça.</p>
        </div>
        <div class="col-lg-4 text-lg-end">
            <a href="<?= urlPath('pages/produtos.php') ?>" class="btn btn-light">Gerenciar produtos</a>
        </div>
    </div>
</section>

<div class="row g-3 mb-4">
    <?php foreach ($totals as $label => $total): ?>
        <div class="col-md-6 col-xl-3">
            <div class="card metric-card h-100">
                <div class="card-body">
                    <span class="text-muted small"><?= htmlspecialchars($label) ?></span>
                    <h2 class="display-6 mb-0"><?= $total ?></h2>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header bg-white fw-semibold">Produtos com estoque baixo</div>
            <div class="card-body">
                <?php if (empty($lowStockProducts)): ?>
                    <p class="text-muted mb-0">Nenhum produto com estoque baixo no momento.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Produto</th>
                                    <th>Categoria</th>
                                    <th>Estoque</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($lowStockProducts as $product): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($product['nome']) ?></td>
                                        <td><?= htmlspecialchars($product['categoria']) ?></td>
                                        <td><span class="badge text-bg-warning"><?= (int) $product['quantidade_estoque'] ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header bg-white fw-semibold">Requisitos demonstráveis</div>
            <div class="card-body">
                <ul class="mb-0">
                    <li>CRUD completo para quatro entidades.</li>
                    <li>Filtros por nome, categoria, fornecedor e preço.</li>
                    <li>Relacionamento N:N entre produtos e promoções.</li>
                    <li>PDO, validações, arrays, funções e estruturas de controle.</li>
                    <li>Template PHP com include e Bootstrap 5.</li>
                    <li><strong>Desenvolvido por mim: <strong> Vitor Rafael T. da Silva</strong></strong></li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
