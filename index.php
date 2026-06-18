<?php
declare(strict_types=1);

session_start();

require __DIR__ . '/app/helpers.php';
require __DIR__ . '/app/FormHandler.php';

$config = require __DIR__ . '/app/config.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $handler = new FormHandler($config);

    $result = $handler->handle($_POST, $_SESSION['csrf_token']);

    if ($result['success']) {
        $_SESSION['success_message'] = 'Дякуємо! Форму успішно відправлено.';
        $_SESSION['old'] = [];
        $_SESSION['errors'] = [];
    } else {
        $_SESSION['errors'] = $result['errors'];
        $_SESSION['old'] = $result['old'];
    }

    header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
    exit;
}

$successMessage = $_SESSION['success_message'] ?? '';
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
$csrfToken = $_SESSION['csrf_token'];

unset($_SESSION['success_message'], $_SESSION['errors'], $_SESSION['old']);

require __DIR__ . '/views/contact-form.php';