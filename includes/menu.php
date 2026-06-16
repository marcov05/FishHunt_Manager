<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$menuItems = [
    'index.php' => 'Início',
    'categorias.php' => 'Categorias',
    'fornecedores.php' => 'Fornecedores',
    'produtos.php' => 'Produtos',
    'promocoes.php' => 'Promoções',
];
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-fishhunt">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="<?= urlPath('index.php') ?>">FishHunt Manager</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu" aria-controls="mainMenu" aria-expanded="false" aria-label="Abrir menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainMenu">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <?php foreach ($menuItems as $file => $label): ?>
                    <?php
                    $target = $file === 'index.php' ? $file : 'pages/' . $file;
                    $active = $currentPage === $file ? 'active' : '';
                    ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $active ?>" href="<?= urlPath($target) ?>"><?= htmlspecialchars($label) ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</nav>
