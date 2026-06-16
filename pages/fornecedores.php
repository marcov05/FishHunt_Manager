<?php
$pageTitle = 'Fornecedores';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/functions.php';
require_once __DIR__ . '/../includes/messages.php';

$pdo = getConnection();
$editingSupplier = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id_fornecedor'] ?? 0);
    $data = [
        'nome' => trim($_POST['nome'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'telefone' => trim($_POST['telefone'] ?? ''),
    ];

    if ($action === 'save') {
        $errors = validateRequired($data, ['nome' => 'nome', 'email' => 'email', 'telefone' => 'telefone']);

        if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Informe um email válido.';
        }

        if (!empty($errors)) {
            foreach ($errors as $error) {
                setFlashMessage('warning', $error);
            }
        } elseif ($id > 0) {
            $stmt = $pdo->prepare('UPDATE fornecedor SET nome = :nome, email = :email, telefone = :telefone WHERE id_fornecedor = :id');
            $stmt->execute(['nome' => $data['nome'], 'email' => $data['email'], 'telefone' => $data['telefone'], 'id' => $id]);
            setFlashMessage('success', 'Fornecedor atualizado com sucesso.');
        } else {
            $stmt = $pdo->prepare('INSERT INTO fornecedor (nome, email, telefone) VALUES (:nome, :email, :telefone)');
            $stmt->execute($data);
            setFlashMessage('success', 'Fornecedor cadastrado com sucesso.');
        }

        redirectTo('pages/fornecedores.php');
    }

    if ($action === 'delete' && $id > 0) {
        $products = $pdo->prepare('SELECT COUNT(*) FROM produto WHERE id_fornecedor = :id');
        $products->execute(['id' => $id]);

        if ((int) $products->fetchColumn() > 0) {
            setFlashMessage('warning', 'Não é possível excluir um fornecedor vinculado a produtos.');
        } else {
            $stmt = $pdo->prepare('DELETE FROM fornecedor WHERE id_fornecedor = :id');
            $stmt->execute(['id' => $id]);
            setFlashMessage('success', 'Fornecedor excluído com sucesso.');
        }

        redirectTo('pages/fornecedores.php');
    }
}

if (isset($_GET['edit'])) {
    $editingSupplier = findById($pdo, 'fornecedor', 'id_fornecedor', (int) $_GET['edit']);
}

$suppliers = getSuppliers($pdo);
require __DIR__ . '/../includes/header.php';
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
    <div>
        <h1 class="h3 mb-1">Fornecedores</h1>
        <p class="text-muted mb-0">Cadastro de parceiros comerciais e fabricantes.</p>
    </div>
    <button class="btn btn-fishhunt" data-bs-toggle="modal" data-bs-target="#supplierModal">Novo fornecedor</button>
</div>

<div class="row g-3">
    <?php foreach ($suppliers as $supplier): ?>
        <div class="col-md-6 col-xl-4">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h5"><?= htmlspecialchars($supplier['nome']) ?></h2>
                    <p class="mb-1"><?= htmlspecialchars($supplier['email']) ?></p>
                    <p class="text-muted mb-3"><?= htmlspecialchars($supplier['telefone']) ?></p>
                    <a class="btn btn-sm btn-outline-secondary" href="?edit=<?= (int) $supplier['id_fornecedor'] ?>">Editar</a>
                    <form method="post" class="d-inline">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id_fornecedor" value="<?= (int) $supplier['id_fornecedor'] ?>">
                        <button class="btn btn-sm btn-outline-danger" data-confirm="Excluir este fornecedor?">Excluir</button>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="modal fade <?= $editingSupplier ? 'show d-block' : '' ?>" id="supplierModal" tabindex="-1" aria-labelledby="supplierModalLabel" <?= $editingSupplier ? 'style="background: rgba(0,0,0,.5);"' : '' ?>>
    <div class="modal-dialog">
        <form method="post" class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5" id="supplierModalLabel"><?= $editingSupplier ? 'Editar fornecedor' : 'Novo fornecedor' ?></h2>
                <a class="btn-close" href="fornecedores.php" aria-label="Fechar"></a>
            </div>
            <div class="modal-body">
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="id_fornecedor" value="<?= (int) ($editingSupplier['id_fornecedor'] ?? 0) ?>">
                <div class="mb-3">
                    <label class="form-label" for="nome">Nome</label>
                    <input class="form-control" id="nome" name="nome" value="<?= htmlspecialchars($editingSupplier['nome'] ?? '') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input class="form-control" id="email" type="email" name="email" value="<?= htmlspecialchars($editingSupplier['email'] ?? '') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="telefone">Telefone</label>
                    <input class="form-control" id="telefone" name="telefone" value="<?= htmlspecialchars($editingSupplier['telefone'] ?? '') ?>" required>
                </div>
            </div>
            <div class="modal-footer">
                <a class="btn btn-outline-secondary" href="fornecedores.php">Cancelar</a>
                <button class="btn btn-fishhunt">Salvar</button>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
