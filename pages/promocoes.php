<?php
$pageTitle = 'Promoções';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/functions.php';
require_once __DIR__ . '/../includes/messages.php';

$pdo = getConnection();
$editingPromotion = null;
$products = getProducts($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id_promocao'] ?? 0);
    $data = [
        'nome' => trim($_POST['nome'] ?? ''),
        'percentual_desconto' => (float) ($_POST['percentual_desconto'] ?? 0),
        'data_inicio' => trim($_POST['data_inicio'] ?? ''),
        'data_fim' => trim($_POST['data_fim'] ?? ''),
    ];
    $selectedProducts = $_POST['produtos'] ?? [];

    if ($action === 'save') {
        $errors = validatePromotion($data);

        if (empty($selectedProducts)) {
            $errors[] = 'Selecione ao menos um produto para a promoção.';
        }

        if (!empty($errors)) {
            foreach ($errors as $error) {
                setFlashMessage('warning', $error);
            }
        } else {
            $pdo->beginTransaction();

            if ($id > 0) {
                $stmt = $pdo->prepare(
                    'UPDATE promocao
                     SET nome = :nome, percentual_desconto = :percentual_desconto, data_inicio = :data_inicio, data_fim = :data_fim
                     WHERE id_promocao = :id'
                );
                $stmt->execute($data + ['id' => $id]);
                $promotionId = $id;
                $pdo->prepare('DELETE FROM produto_promocao WHERE id_promocao = :id')->execute(['id' => $promotionId]);
                setFlashMessage('success', 'Promoção atualizada com sucesso.');
            } else {
                $stmt = $pdo->prepare(
                    'INSERT INTO promocao (nome, percentual_desconto, data_inicio, data_fim)
                     VALUES (:nome, :percentual_desconto, :data_inicio, :data_fim)'
                );
                $stmt->execute($data);
                $promotionId = (int) $pdo->lastInsertId();
                setFlashMessage('success', 'Promoção cadastrada com sucesso.');
            }

            $relationStmt = $pdo->prepare('INSERT INTO produto_promocao (id_produto, id_promocao) VALUES (:id_produto, :id_promocao)');
            foreach ($selectedProducts as $productId) {
                $relationStmt->execute([
                    'id_produto' => (int) $productId,
                    'id_promocao' => $promotionId,
                ]);
            }

            $pdo->commit();
        }

        redirectTo('pages/promocoes.php');
    }

    if ($action === 'delete' && $id > 0) {
        $stmt = $pdo->prepare('DELETE FROM promocao WHERE id_promocao = :id');
        $stmt->execute(['id' => $id]);
        setFlashMessage('success', 'Promoção excluída com sucesso.');
        redirectTo('pages/promocoes.php');
    }
}

if (isset($_GET['edit'])) {
    $editingPromotion = findById($pdo, 'promocao', 'id_promocao', (int) $_GET['edit']);
}

$selectedProducts = [];
if ($editingPromotion) {
    $selectedStmt = $pdo->prepare('SELECT id_produto FROM produto_promocao WHERE id_promocao = :id');
    $selectedStmt->execute(['id' => $editingPromotion['id_promocao']]);
    $selectedProducts = array_column($selectedStmt->fetchAll(), 'id_produto');
}

$promotionStmt = $pdo->query(
    'SELECT pr.*,
            COUNT(pp.id_produto) AS total_produtos,
            GROUP_CONCAT(p.nome ORDER BY p.nome SEPARATOR ", ") AS produtos
     FROM promocao pr
     LEFT JOIN produto_promocao pp ON pp.id_promocao = pr.id_promocao
     LEFT JOIN produto p ON p.id_produto = pp.id_produto
     GROUP BY pr.id_promocao
     ORDER BY pr.data_inicio DESC, pr.nome'
);
$promotions = $promotionStmt->fetchAll();
require __DIR__ . '/../includes/header.php';
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
    <div>
        <h1 class="h3 mb-1">Promoções</h1>
        <p class="text-muted mb-0">Crie campanhas e associe vários produtos a cada promoção.</p>
    </div>
    <button class="btn btn-fishhunt" data-bs-toggle="modal" data-bs-target="#promotionModal">Nova promoção</button>
</div>

<div class="row g-3">
    <?php foreach ($promotions as $promotion): ?>
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start gap-3">
                        <div>
                            <h2 class="h5 mb-1"><?= htmlspecialchars($promotion['nome']) ?></h2>
                            <span class="badge text-bg-success"><?= number_format((float) $promotion['percentual_desconto'], 2, ',', '.') ?>% de desconto</span>
                        </div>
                        <span class="badge badge-soft"><?= (int) $promotion['total_produtos'] ?> produtos</span>
                    </div>
                    <p class="text-muted mt-3 mb-2">
                        <?= date('d/m/Y', strtotime($promotion['data_inicio'])) ?> até <?= date('d/m/Y', strtotime($promotion['data_fim'])) ?>
                    </p>
                    <p class="small mb-3"><?= htmlspecialchars($promotion['produtos'] ?? 'Nenhum produto associado') ?></p>
                    <a class="btn btn-sm btn-outline-secondary" href="?edit=<?= (int) $promotion['id_promocao'] ?>">Editar</a>
                    <form method="post" class="d-inline">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id_promocao" value="<?= (int) $promotion['id_promocao'] ?>">
                        <button class="btn btn-sm btn-outline-danger" data-confirm="Excluir esta promoção?">Excluir</button>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="modal fade <?= $editingPromotion ? 'show d-block' : '' ?>" id="promotionModal" tabindex="-1" aria-labelledby="promotionModalLabel" <?= $editingPromotion ? 'style="background: rgba(0,0,0,.5);"' : '' ?>>
    <div class="modal-dialog modal-lg">
        <form method="post" class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5" id="promotionModalLabel"><?= $editingPromotion ? 'Editar promoção' : 'Nova promoção' ?></h2>
                <a class="btn-close" href="promocoes.php" aria-label="Fechar"></a>
            </div>
            <div class="modal-body">
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="id_promocao" value="<?= (int) ($editingPromotion['id_promocao'] ?? 0) ?>">
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label" for="nome">Nome</label>
                        <input class="form-control" id="nome" name="nome" value="<?= htmlspecialchars($editingPromotion['nome'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="percentual_desconto">Desconto (%)</label>
                        <input class="form-control" id="percentual_desconto" type="number" step="0.01" min="0.01" max="100" name="percentual_desconto" value="<?= htmlspecialchars($editingPromotion['percentual_desconto'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="data_inicio">Início</label>
                        <input class="form-control" id="data_inicio" type="date" name="data_inicio" value="<?= htmlspecialchars($editingPromotion['data_inicio'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="data_fim">Fim</label>
                        <input class="form-control" id="data_fim" type="date" name="data_fim" value="<?= htmlspecialchars($editingPromotion['data_fim'] ?? '') ?>" required>
                    </div>
                </div>
                <p class="fw-semibold mb-2">Produtos da promoção</p>
                <div class="row g-2">
                    <?php foreach ($products as $product): ?>
                        <div class="col-md-6">
                            <label class="border rounded p-2 w-100 bg-white">
                                <input class="form-check-input me-2" type="checkbox" name="produtos[]" value="<?= (int) $product['id_produto'] ?>" <?= checkedValue($selectedProducts, (int) $product['id_produto']) ?>>
                                <?= htmlspecialchars($product['nome']) ?>
                                <span class="text-muted small d-block ms-4">
                                    <?= moneyFormat(calculateDiscount((float) $product['preco'], (float) ($editingPromotion['percentual_desconto'] ?? 0))) ?>
                                    com desconto atual
                                </span>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="modal-footer">
                <a class="btn btn-outline-secondary" href="promocoes.php">Cancelar</a>
                <button class="btn btn-fishhunt">Salvar</button>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
