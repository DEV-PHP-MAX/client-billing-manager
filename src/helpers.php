<?php
/**
 * helpers.php
 * ------------
 * Small, framework-free utility functions used across the app.
 */

/**
 * Escapes output to prevent XSS. Use everywhere user data is printed.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Formats a numeric value as Brazilian Real currency.
 */
function money(float $value): string
{
    return 'R$ ' . number_format($value, 2, ',', '.');
}

/**
 * Formats an ISO date (Y-m-d) as dd/mm/YYYY.
 */
function formatDate(?string $isoDate): string
{
    if (!$isoDate) {
        return '-';
    }
    $ts = strtotime($isoDate);
    return $ts ? date('d/m/Y', $ts) : e($isoDate);
}

/**
 * Returns true when a pending invoice is past its due date.
 */
function isOverdue(array $invoice): bool
{
    return $invoice['status'] === 'pending'
        && strtotime($invoice['due_date']) < strtotime(date('Y-m-d'));
}

/**
 * Renders a view file with the given data and wraps it in the layout.
 */
function view(string $template, array $data = []): void
{
    extract($data, EXTR_SKIP);
    $viewFile = __DIR__ . '/views/' . $template . '.php';

    ob_start();
    require $viewFile;
    $content = ob_get_clean();

    require __DIR__ . '/views/layout.php';
}

/**
 * Redirects to a route and stops execution.
 */
function redirect(string $route): void
{
    header('Location: index.php?r=' . $route);
    exit;
}

/**
 * Stores a one-time flash message in the session.
 */
function setFlash(string $message): void
{
    $_SESSION['flash'] = $message;
}

/**
 * Retrieves and clears the flash message.
 */
function getFlash(): ?string
{
    if (!empty($_SESSION['flash'])) {
        $msg = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $msg;
    }
    return null;
}
