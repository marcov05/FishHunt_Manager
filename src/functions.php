<?php

function basePath(): string
{
    $scriptName = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    $scriptName = rtrim($scriptName, '/');

    if (substr($scriptName, -6) === '/pages') {
        $scriptName = substr($scriptName, 0, -6);
    }

    return $scriptName === '' ? '' : $scriptName;
}

function urlPath(string $path): string
{
    return basePath() . '/' . ltrim($path, '/');
}

function assetPath(string $path): string
{
    return urlPath($path);
}

function redirectTo(string $path): void
{
    header('Location: ' . urlPath($path));
    exit;
}

function moneyFormat(float $value): string
{
    return 'R$ ' . number_format($value, 2, ',', '.');
}

function calculateDiscount(float $price, float $percent): float
{
    if ($price <= 0 || $percent <= 0) {
        return $price;
    }

    return $price - ($price * ($percent / 100));
}

function normalizeSearchText(string $value): string
{
    if (function_exists('mb_strtolower')) {
        return mb_strtolower($value, 'UTF-8');
    }

    return strtolower($value);
}

function filterProductsArray(array $products, array $filters): array
{
    $filteredProducts = [];

    foreach ($products as $product) {
        $name = normalizeSearchText((string) ($product['nome'] ?? ''));
        $search = normalizeSearchText((string) ($filters['nome'] ?? ''));

        if ($search !== '' && strpos($name, $search) === false) {
            continue;
        }

        if (!empty($filters['id_categoria']) && (int) $product['id_categoria'] !== (int) $filters['id_categoria']) {
            continue;
        }

        if (!empty($filters['id_fornecedor']) && (int) $product['id_fornecedor'] !== (int) $filters['id_fornecedor']) {
            continue;
        }

        if (($filters['preco_min'] ?? '') !== '' && (float) $product['preco'] < (float) $filters['preco_min']) {
            continue;
        }

        if (($filters['preco_max'] ?? '') !== '' && (float) $product['preco'] > (float) $filters['preco_max']) {
            continue;
        }

        $filteredProducts[] = $product;
    }

    return $filteredProducts;
}

function validateRequired(array $data, array $fields): array
{
    $errors = [];

    foreach ($fields as $field => $label) {
        if (!isset($data[$field]) || trim((string) $data[$field]) === '') {
            $errors[] = "O campo {$label} é obrigatório.";
        }
    }

    return $errors;
}

function validateProduct(array $data): array
{
    $errors = validateRequired($data, [
        'nome' => 'nome',
        'descricao' => 'descrição',
        'preco' => 'preço',
        'quantidade_estoque' => 'quantidade em estoque',
        'id_categoria' => 'categoria',
        'id_fornecedor' => 'fornecedor',
    ]);

    if (isset($data['preco']) && (float) $data['preco'] <= 0) {
        $errors[] = 'O preço do produto deve ser maior que zero.';
    }

    if (isset($data['quantidade_estoque']) && (int) $data['quantidade_estoque'] < 0) {
        $errors[] = 'A quantidade em estoque não pode ser negativa.';
    }

    return $errors;
}

function validatePromotion(array $data): array
{
    $errors = validateRequired($data, [
        'nome' => 'nome',
        'percentual_desconto' => 'percentual de desconto',
        'data_inicio' => 'data de início',
        'data_fim' => 'data de fim',
    ]);

    if (isset($data['percentual_desconto'])) {
        $percent = (float) $data['percentual_desconto'];
        if ($percent <= 0 || $percent > 100) {
            $errors[] = 'O percentual de desconto deve estar entre 0 e 100.';
        }
    }

    if (!empty($data['data_inicio']) && !empty($data['data_fim']) && $data['data_inicio'] > $data['data_fim']) {
        $errors[] = 'A data final deve ser maior ou igual à data inicial.';
    }

    return $errors;
}

function findById(PDO $pdo, string $table, string $idColumn, int $id): ?array
{
    $allowedTables = ['categoria', 'fornecedor', 'produto', 'promocao'];
    $allowedColumns = ['id_categoria', 'id_fornecedor', 'id_produto', 'id_promocao'];

    if (!in_array($table, $allowedTables, true) || !in_array($idColumn, $allowedColumns, true)) {
        return null;
    }

    $stmt = $pdo->prepare("SELECT * FROM {$table} WHERE {$idColumn} = :id");
    $stmt->execute(['id' => $id]);
    $record = $stmt->fetch();

    return $record ?: null;
}

function getCategories(PDO $pdo): array
{
    return $pdo->query('SELECT * FROM categoria ORDER BY id_categoria')->fetchAll();
}

function getSuppliers(PDO $pdo): array
{
    return $pdo->query('SELECT * FROM fornecedor ORDER BY id_fornecedor')->fetchAll();
}

function getProducts(PDO $pdo): array
{
    $stmt = $pdo->query(
        'SELECT p.*, c.nome AS categoria_nome, f.nome AS fornecedor_nome
         FROM produto p
         INNER JOIN categoria c ON c.id_categoria = p.id_categoria
         INNER JOIN fornecedor f ON f.id_fornecedor = p.id_fornecedor
         ORDER BY p.id_produto'
    );

    return $stmt->fetchAll();
}

function getPromotions(PDO $pdo): array
{
    return $pdo->query('SELECT * FROM promocao ORDER BY data_inicio DESC, id_promocao')->fetchAll();
}

function selectedValue($current, $expected): string
{
    return (string) $current === (string) $expected ? 'selected' : '';
}

function checkedValue(array $values, int $expected): string
{
    return in_array($expected, array_map('intval', $values), true) ? 'checked' : '';
}
