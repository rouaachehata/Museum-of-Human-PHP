<?php
/**
 * Point d'entrée unique (Front Controller) du musée HUMANITY 2046.
 * Gère les actions d'accessibilité (POST + CSRF + cookies) et le routage par liste blanche.
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/db.php';
require_once dirname(__DIR__) . '/includes/security.php';
require_once dirname(__DIR__) . '/includes/layout.php';

initSession();

// Traitement des formulaires d'accessibilité (contraste élevé / texte agrandi)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = (string) $_POST['action'];
    if ($action === 'toggle_contrast' || $action === 'toggle_text_size') {
        if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            exit('Jeton CSRF invalide.');
        }

        $prefs = getAccessibilityPrefs();
        if ($action === 'toggle_contrast') {
            saveAccessibilityCookie('musee_contraste', !$prefs['high_contrast']);
        } else {
            saveAccessibilityCookie('musee_taille', !$prefs['large_text']);
        }

        $redirectTo = sanitizeInternalRedirect($_POST['redirect_to'] ?? null);
        header('Location: ' . $redirectTo);
        exit;
    }
}

// Routage sécurisé par liste blanche
$pages = [
    'accueil' => ['title' => 'Accueil', 'file' => 'accueil.php'],
    'salle' => ['title' => "Salles d'exposition", 'file' => 'salle.php'],
    'visite' => ['title' => 'Visite guidée', 'file' => 'visite.php'],
    'quiz' => ['title' => 'Quiz du musée', 'file' => 'quiz.php'],
    'livre-dor' => ['title' => "Livre d'or", 'file' => 'livre_dor.php'],
];

$requestedPage = (string) ($_GET['page'] ?? 'accueil');
if (!array_key_exists($requestedPage, $pages)) {
    $requestedPage = 'accueil';
}

// Reconstruire l'URL interne courante pour les redirections d'accessibilité
$currentQuery = $_GET;
$currentQuery['page'] = $requestedPage;
$currentUrl = 'index.php?' . http_build_query($currentQuery);

$prefs = getAccessibilityPrefs();
$pageMeta = $pages[$requestedPage];
$pagePath = dirname(__DIR__) . '/pages/' . $pageMeta['file'];

renderHeader($pageMeta['title'], $requestedPage, $prefs, $currentUrl);

if (is_file($pagePath)) {
    require $pagePath;
} else {
    ?>
    <section class="page-section">
      <div class="container">
        <span class="eyebrow">Étape à venir</span>
        <h1 class="hero-title"><?= e($pageMeta['title']) ?></h1>
        <p class="hero-lead">Cette page sera implémentée à l'étape suivante de la conversion PHP.</p>
        <div class="btn-group">
          <a href="index.php?page=accueil" class="btn btn-primary">← Retour à l'accueil</a>
        </div>
      </div>
    </section>
    <?php
}

renderFooter();
