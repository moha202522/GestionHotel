<?php
session_start();

require_once __DIR__ . '/config/database.php';

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function flash($type, $message)
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function redirectTo($url)
{
    header('Location: ' . $url);
    exit;
}

function formatDateFr($date)
{
    if ($date instanceof DateTimeInterface) {
        return $date->format('d/m/Y');
    }

    if (!$date) {
        return '';
    }

    return date('d/m/Y', strtotime((string) $date));
}

function formatDateInput($date)
{
    if ($date instanceof DateTimeInterface) {
        return $date->format('Y-m-d');
    }

    if (!$date) {
        return '';
    }

    return date('Y-m-d', strtotime((string) $date));
}

function formatMoney($amount)
{
    return number_format((float) $amount, 0, ',', ' ') . ' GNF';
}

function chambreStatutLabel($statut)
{
    $labels = [
        'Disponible' => 'Disponible',
        'Occupee' => 'Occupée',
    ];

    return $labels[$statut] ?? $statut;
}

function reservationStatutLabel($statut)
{
    $labels = [
        'En cours' => 'En cours',
        'Terminee' => 'Terminée',
        'Annulee' => 'Annulée',
    ];

    return $labels[$statut] ?? $statut;
}

try {
    $database = new Database();
    $pdo = $database->getConnection();
} catch (Throwable $exception) {
    http_response_code(500);
    $pageTitle = 'Erreur de connexion';
    $connectionError = $exception->getMessage();
    require __DIR__ . '/views/header.php';
    echo '<div class="alert alert-danger">Connexion SQL Server impossible. Verifiez la configuration et le demarrage du serveur.</div>';
    require __DIR__ . '/views/footer.php';
    exit;
}

$page = $_GET['page'] ?? 'dashboard';
$action = $_GET['action'] ?? 'index';
$id = isset($_GET['id']) ? (int) $_GET['id'] : null;

$routes = [
    'dashboard' => 'DashboardController',
    'chambres' => 'ChambreController',
    'clients' => 'ClientController',
    'reservations' => 'ReservationController',
    'reservations_en_cours' => 'ReservationController',
    'statistiques' => 'StatistiqueController',
];

if (!isset($routes[$page])) {
    $page = 'dashboard';
    $action = 'index';
}

$controllerName = $routes[$page];
require_once __DIR__ . '/controllers/' . $controllerName . '.php';

$controller = new $controllerName($pdo);

if ($page === 'reservations_en_cours') {
    $controller->enCours();
    exit;
}

if ($page === 'statistiques') {
    $controller->index();
    exit;
}

if (!method_exists($controller, $action)) {
    $action = 'index';
}

if (in_array($action, ['edit', 'delete', 'terminer'], true)) {
    if (!$id) {
        flash('danger', 'Identifiant invalide.');
        redirectTo('index.php?page=' . urlencode($page));
    }
    $controller->$action($id);
} else {
    $controller->$action();
}
