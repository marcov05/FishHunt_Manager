<?php

function setFlashMessage(string $type, string $message): void
{
    $_SESSION['flash_messages'][] = [
        'type' => $type,
        'message' => $message,
    ];
}

function showFlashMessages(): void
{
    if (empty($_SESSION['flash_messages'])) {
        return;
    }

    $classes = [
        'success' => 'alert-success',
        'warning' => 'alert-warning',
        'danger' => 'alert-danger',
        'info' => 'alert-info',
    ];

    foreach ($_SESSION['flash_messages'] as $flash) {
        $class = $classes[$flash['type']] ?? 'alert-info';
        echo '<div class="alert ' . $class . ' alert-dismissible fade show" role="alert">';
        echo htmlspecialchars($flash['message']);
        echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>';
        echo '</div>';
    }

    unset($_SESSION['flash_messages']);
}
