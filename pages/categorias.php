<?php
$pageTitle = 'Categorias';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/functions.php';
require_once __DIR__ . '/../includes/messages.php';

$pdo = getConnection();
$editingCategory = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id_categoria'] ?? 0);
    $data = [
        'nome' => trim($_POST['nome'] ?? ''),
        'descricao' => trim($_POST['descricao'] ?? ''),
    ];

    if ($action === 'save') {
        $errors = validateRequired($data, ['nome' => 'nome', 'descricao' => 'descrição']);

        if (!empty($errors)) {
            foreach ($errors as $error) {
                setFlashMessage('warning', $error);
            }
        } elseif ($id > 0) {
            $stmt = $pdo->prepare('UPDATE categoria SET nome = :nome, descricao = :descricao WHERE id_categoria = :id');
            $stmt->execute(['nome' => $data['nome'], 'descricao' => $data['descricao'], 'id' => $id]);
            setFlashMessage('success', 'Categoria atualizada com sucesso.');
        } else {
            $stmt = $pdo->prepare('INSERT INTO categoria (nome, descricao) VALUES (:nome, :descricao)');
            $stmt->execute($data);
            setFlashMessage('success', 'Categoria cadastrada com sucesso.');
        }

        redirectTo('pages/categorias.php');
    }

    if ($action === 'delete' && $id > 0) {
        $products = $pdo->prepare('SELECT COUNT(*) FROM produto WHERE id_categoria = :id');
        $products->execute(['id' => $id]);

        if ((int) $products->fetchColumn() > 0) {
            setFlashMessage('warning', 'Não é possível excluir uma categoria vinculada a produtos.');
        } else {
            $stmt = $pdo->prepare('DELETE FROM categoria WHERE id_categoria = :id');
            $stmt->execute(['id' => $id]);
            setFlashMessage('success', 'Categoria excluída com sucesso.');
        }

        redirectTo('pages/categorias.php');
    }
}

if (isset($_GET['edit'])) {
    $editingCategory = findById($pdo, 'categoria', 'id_categoria', (int) $_GET['edit']);
}

$categories = getCategories($pdo);
require __DIR__ . '/../includes/header.php';
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
    <div>
        <h1 class="h3 mb-1">Categorias</h1>
        <p class="text-muted mb-0">Classifique produtos como pesca, caça e vestuário outdoor.</p>
    </div>
    <button class="btn btn-fishhunt" data-bs-toggle="modal" data-bs-target="#categoryModal">Nova categoria</button>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Descrição</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($category = array_shift($categories)): ?>
                    <tr>
                        <td><?= (int) $category['id_categoria'] ?></td>
                        <td><?= htmlspecialchars($category['nome']) ?></td>
                        <td><?= htmlspecialchars($category['descricao']) ?></td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-secondary" href="?edit=<?= (int) $category['id_categoria'] ?>">Editar</a>
                            <form method="post" class="d-inline">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id_categoria" value="<?= (int) $category['id_categoria'] ?>">
                                <button class="btn btn-sm btn-outline-danger" data-confirm="Excluir esta categoria?">Excluir</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade <?= $editingCategory ? 'show d-block' : '' ?>" id="categoryModal" tabindex="-1" aria-labelledby="categoryModalLabel" <?= $editingCategory ? 'style="background: rgba(0,0,0,.5);"' : '' ?>>
    <div class="modal-dialog">
        <form method="post" class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5" id="categoryModalLabel"><?= $editingCategory ? 'Editar categoria' : 'Nova categoria' ?></h2>
                <a class="btn-close" href="categorias.php" aria-label="Fechar"></a>
            </div>
            <div class="modal-body">
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="id_categoria" value="<?= (int) ($editingCategory['id_categoria'] ?? 0) ?>">
                <div class="mb-3">
                    <label class="form-label" for="nome">Nome</label>
                    <input class="form-control" id="nome" name="nome" value="<?= htmlspecialchars($editingCategory['nome'] ?? '') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="descricao">Descrição</label>
                    <textarea class="form-control" id="descricao" name="descricao" rows="3" required><?= htmlspecialchars($editingCategory['descricao'] ?? '') ?></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <a class="btn btn-outline-secondary" href="categorias.php">Cancelar</a>
                <button class="btn btn-fishhunt">Salvar</button>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
