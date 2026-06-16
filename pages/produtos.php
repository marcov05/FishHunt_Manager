<?php
$pageTitle = 'Produtos';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/functions.php';
require_once __DIR__ . '/../includes/messages.php';

$pdo = getConnection();
$editingProduct = null;
$categories = getCategories($pdo);
$suppliers = getSuppliers($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id_produto'] ?? 0);
    $data = [
        'nome' => trim($_POST['nome'] ?? ''),
        'descricao' => trim($_POST['descricao'] ?? ''),
        'preco' => (float) ($_POST['preco'] ?? 0),
        'quantidade_estoque' => (int) ($_POST['quantidade_estoque'] ?? 0),
        'id_categoria' => (int) ($_POST['id_categoria'] ?? 0),
        'id_fornecedor' => (int) ($_POST['id_fornecedor'] ?? 0),
    ];

    if ($action === 'save') {
        $errors = validateProduct($data);

        if (!empty($errors)) {
            foreach ($errors as $error) {
                setFlashMessage('warning', $error);
            }
        } elseif ($id > 0) {
            $stmt = $pdo->prepare(
                'UPDATE produto
                 SET nome = :nome, descricao = :descricao, preco = :preco, quantidade_estoque = :quantidade_estoque,
                     id_categoria = :id_categoria, id_fornecedor = :id_fornecedor
                 WHERE id_produto = :id'
            );
            $stmt->execute($data + ['id' => $id]);
            setFlashMessage('success', 'Produto atualizado com sucesso.');
        } else {
            $stmt = $pdo->prepare(
                'INSERT INTO produto (nome, descricao, preco, quantidade_estoque, id_categoria, id_fornecedor)
                 VALUES (:nome, :descricao, :preco, :quantidade_estoque, :id_categoria, :id_fornecedor)'
            );
            $stmt->execute($data);
            setFlashMessage('success', 'Produto cadastrado com sucesso.');
        }

        redirectTo('pages/produtos.php');
    }

    if ($action === 'delete' && $id > 0) {
        $stmt = $pdo->prepare('DELETE FROM produto WHERE id_produto = :id');
        $stmt->execute(['id' => $id]);
        setFlashMessage('success', 'Produto excluído com sucesso.');
        redirectTo('pages/produtos.php');
    }
}

if (isset($_GET['edit'])) {
    $editingProduct = findById($pdo, 'produto', 'id_produto', (int) $_GET['edit']);
}

$filters = [
    'nome' => trim($_GET['nome'] ?? ''),
    'id_categoria' => (int) ($_GET['id_categoria'] ?? 0),
    'id_fornecedor' => (int) ($_GET['id_fornecedor'] ?? 0),
    'preco_min' => trim($_GET['preco_min'] ?? ''),
    'preco_max' => trim($_GET['preco_max'] ?? ''),
];

$sql = 'SELECT p.*, c.nome AS categoria_nome, f.nome AS fornecedor_nome
        FROM produto p
        INNER JOIN categoria c ON c.id_categoria = p.id_categoria
        INNER JOIN fornecedor f ON f.id_fornecedor = p.id_fornecedor
        WHERE 1 = 1';
$params = [];

if ($filters['nome'] !== '') {
    $sql .= ' AND p.nome LIKE :nome';
    $params['nome'] = '%' . $filters['nome'] . '%';
}

if ($filters['id_categoria'] > 0) {
    $sql .= ' AND p.id_categoria = :id_categoria';
    $params['id_categoria'] = $filters['id_categoria'];
}

if ($filters['id_fornecedor'] > 0) {
    $sql .= ' AND p.id_fornecedor = :id_fornecedor';
    $params['id_fornecedor'] = $filters['id_fornecedor'];
}

if ($filters['preco_min'] !== '') {
    $sql .= ' AND p.preco >= :preco_min';
    $params['preco_min'] = (float) $filters['preco_min'];
}

if ($filters['preco_max'] !== '') {
    $sql .= ' AND p.preco <= :preco_max';
    $params['preco_max'] = (float) $filters['preco_max'];
}

$sql .= ' ORDER BY p.nome';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = filterProductsArray($stmt->fetchAll(), $filters);
require __DIR__ . '/../includes/header.php';
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
    <div>
        <h1 class="h3 mb-1">Produtos</h1>
        <p class="text-muted mb-0">Controle de estoque com pesquisa por nome, categoria, fornecedor e faixa de preço.</p>
    </div>
    <button class="btn btn-fishhunt" data-bs-toggle="modal" data-bs-target="#productModal">Novo produto</button>
</div>

<form method="get" class="card mb-3">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label" for="f_nome">Nome</label>
                <input class="form-control" id="f_nome" name="nome" value="<?= htmlspecialchars($filters['nome']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label" for="f_categoria">Categoria</label>
                <select class="form-select" id="f_categoria" name="id_categoria">
                    <option value="0">Todas</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= (int) $category['id_categoria'] ?>" <?= selectedValue($filters['id_categoria'], $category['id_categoria']) ?>>
                            <?= htmlspecialchars($category['nome']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="f_fornecedor">Fornecedor</label>
                <select class="form-select" id="f_fornecedor" name="id_fornecedor">
                    <option value="0">Todos</option>
                    <?php foreach ($suppliers as $supplier): ?>
                        <option value="<?= (int) $supplier['id_fornecedor'] ?>" <?= selectedValue($filters['id_fornecedor'], $supplier['id_fornecedor']) ?>>
                            <?= htmlspecialchars($supplier['nome']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="preco_min">Preço mínimo</label>
                <input class="form-control" id="preco_min" type="number" step="0.01" min="0" name="preco_min" value="<?= htmlspecialchars($filters['preco_min']) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label" for="preco_max">Preço máximo</label>
                <input class="form-control" id="preco_max" type="number" step="0.01" min="0" name="preco_max" value="<?= htmlspecialchars($filters['preco_max']) ?>">
            </div>
            <div class="col-md-6 d-flex align-items-end gap-2">
                <button class="btn btn-fishhunt">Filtrar</button>
                <a class="btn btn-outline-secondary" href="produtos.php">Limpar</a>
            </div>
        </div>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Produto</th>
                    <th>Categoria</th>
                    <th>Fornecedor</th>
                    <th>Preço</th>
                    <th>Estoque</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td>
                            <strong><?= htmlspecialchars($product['nome']) ?></strong><br>
                            <span class="small text-muted"><?= htmlspecialchars($product['descricao']) ?></span>
                        </td>
                        <td><?= htmlspecialchars($product['categoria_nome']) ?></td>
                        <td><?= htmlspecialchars($product['fornecedor_nome']) ?></td>
                        <td><?= moneyFormat((float) $product['preco']) ?></td>
                        <td><span class="badge <?= (int) $product['quantidade_estoque'] <= 10 ? 'text-bg-warning' : 'badge-soft' ?>"><?= (int) $product['quantidade_estoque'] ?></span></td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-secondary" href="?edit=<?= (int) $product['id_produto'] ?>">Editar</a>
                            <form method="post" class="d-inline">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id_produto" value="<?= (int) $product['id_produto'] ?>">
                                <button class="btn btn-sm btn-outline-danger" data-confirm="Excluir este produto?">Excluir</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($products)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">Nenhum produto encontrado.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade <?= $editingProduct ? 'show d-block' : '' ?>" id="productModal" tabindex="-1" aria-labelledby="productModalLabel" <?= $editingProduct ? 'style="background: rgba(0,0,0,.5);"' : '' ?>>
    <div class="modal-dialog modal-lg">
        <form method="post" class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5" id="productModalLabel"><?= $editingProduct ? 'Editar produto' : 'Novo produto' ?></h2>
                <a class="btn-close" href="produtos.php" aria-label="Fechar"></a>
            </div>
            <div class="modal-body">
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="id_produto" value="<?= (int) ($editingProduct['id_produto'] ?? 0) ?>">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="nome">Nome</label>
                        <input class="form-control" id="nome" name="nome" value="<?= htmlspecialchars($editingProduct['nome'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="preco">Preço</label>
                        <input class="form-control" id="preco" type="number" step="0.01" min="0.01" name="preco" value="<?= htmlspecialchars($editingProduct['preco'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="quantidade_estoque">Estoque</label>
                        <input class="form-control" id="quantidade_estoque" type="number" min="0" name="quantidade_estoque" value="<?= htmlspecialchars($editingProduct['quantidade_estoque'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="id_categoria">Categoria</label>
                        <select class="form-select" id="id_categoria" name="id_categoria" required>
                            <option value="">Selecione</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= (int) $category['id_categoria'] ?>" <?= selectedValue($editingProduct['id_categoria'] ?? '', $category['id_categoria']) ?>>
                                    <?= htmlspecialchars($category['nome']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="id_fornecedor">Fornecedor</label>
                        <select class="form-select" id="id_fornecedor" name="id_fornecedor" required>
                            <option value="">Selecione</option>
                            <?php foreach ($suppliers as $supplier): ?>
                                <option value="<?= (int) $supplier['id_fornecedor'] ?>" <?= selectedValue($editingProduct['id_fornecedor'] ?? '', $supplier['id_fornecedor']) ?>>
                                    <?= htmlspecialchars($supplier['nome']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="descricao">Descrição</label>
                        <textarea class="form-control" id="descricao" name="descricao" rows="3" required><?= htmlspecialchars($editingProduct['descricao'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <a class="btn btn-outline-secondary" href="produtos.php">Cancelar</a>
                <button class="btn btn-fishhunt">Salvar</button>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
