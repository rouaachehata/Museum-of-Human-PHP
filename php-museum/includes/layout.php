<?php
/**
 * Gabarit HTML commun à toutes les pages (en-tête, navigation, barre d'accessibilité, pied de page).
 * Zéro JavaScript, zéro ressource externe (CSS et SVG locaux uniquement).
 */

declare(strict_types=1);

/**
 * Affiche le début du document HTML, la barre d'accessibilité et la navigation principale.
 *
 * @param array{high_contrast: bool, large_text: bool} $prefs
 */
function renderHeader(string $pageTitle, string $activePage, array $prefs, string $currentUrl): void
{
    $bodyClasses = [];
    if ($prefs['high_contrast']) {
        $bodyClasses[] = 'high-contrast';
    }
    if ($prefs['large_text']) {
        $bodyClasses[] = 'large-text';
    }
    $bodyClassAttr = $bodyClasses !== [] ? ' class="' . e(implode(' ', $bodyClasses)) . '"' : '';

    $navItems = [
        'accueil' => 'Accueil',
        'salle' => 'Salles',
        'visite' => 'Visite guidée',
        'quiz' => 'Quiz',
        'livre-dor' => "Livre d'or",
    ];
    ?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> — HUMANITY 2046</title>
  <meta name="description" content="HUMANITY 2046 : musée numérique des réussites humaines (2006–2046), développé en PHP pur et accessible à tous.">
  <link rel="icon" type="image/x-icon" href="favicon.ico">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body<?= $bodyClassAttr ?>>
  <a href="#contenu-principal" class="skip-link">Aller au contenu principal</a>

  <!-- Barre d'accessibilité (contraste élevé et texte agrandi mémorisés par cookies) -->
  <div class="a11y-bar" role="region" aria-label="Options d'accessibilité">
    <div class="container a11y-bar-inner">
      <span class="a11y-label">Accessibilité :</span>
      <div class="a11y-actions">
        <form method="post" action="index.php" class="inline-form">
          <?= csrfInput() ?>
          <input type="hidden" name="action" value="toggle_contrast">
          <input type="hidden" name="redirect_to" value="<?= e($currentUrl) ?>">
          <button type="submit" class="a11y-btn<?= $prefs['high_contrast'] ? ' is-active' : '' ?>" aria-pressed="<?= $prefs['high_contrast'] ? 'true' : 'false' ?>">
            <?= $prefs['high_contrast'] ? 'Contraste élevé : activé' : 'Contraste élevé' ?>
          </button>
        </form>

        <form method="post" action="index.php" class="inline-form">
          <?= csrfInput() ?>
          <input type="hidden" name="action" value="toggle_text_size">
          <input type="hidden" name="redirect_to" value="<?= e($currentUrl) ?>">
          <button type="submit" class="a11y-btn<?= $prefs['large_text'] ? ' is-active' : '' ?>" aria-pressed="<?= $prefs['large_text'] ? 'true' : 'false' ?>">
            <?= $prefs['large_text'] ? 'Texte agrandi : activé' : 'Texte agrandi (A+)' ?>
          </button>
        </form>
      </div>
    </div>
  </div>

  <!-- En-tête éditorial -->
  <header class="site-header">
    <div class="container header-inner">
      <a href="index.php?page=accueil" class="brand">
        <span class="brand-icon" aria-hidden="true">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"></circle>
            <polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"></polygon>
          </svg>
        </span>
        <span class="brand-text">
          <span class="brand-title">HUMANITY 2046</span>
          <span class="brand-subtitle">Digital Archive &amp; Museum</span>
        </span>
      </a>

      <nav class="main-nav" aria-label="Navigation principale">
        <ul class="nav-list">
          <?php foreach ($navItems as $slug => $label): ?>
            <li>
              <a href="index.php?page=<?= e($slug) ?>"
                 class="nav-link<?= $activePage === $slug ? ' is-active' : '' ?>"
                 <?= $activePage === $slug ? 'aria-current="page"' : '' ?>>
                <?= e($label) ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </nav>
    </div>
  </header>

  <main id="contenu-principal" class="site-main">
    <?php
}

/**
 * Affiche le pied de page du musée et ferme le document HTML.
 */
function renderFooter(): void
{
    ?>
  </main>

  <footer class="site-footer">
    <div class="container footer-grid">
      <div class="footer-col">
        <div class="footer-brand">HUMANITY 2046</div>
        <p class="footer-desc">
          « The Future We Built. The Stories We Keep. »<br>
          Musée numérique préparé pour la Nuit de l'Info 2026 — version PHP pure sans JavaScript.
        </p>
      </div>

      <div class="footer-col">
        <div class="footer-heading">Parcours du musée</div>
        <ul class="footer-links">
          <li><a href="index.php?page=accueil">Accueil</a></li>
          <li><a href="index.php?page=salle">Salles d'exposition</a></li>
          <li><a href="index.php?page=visite">Visite guidée</a></li>
          <li><a href="index.php?page=quiz">Quiz du musée</a></li>
          <li><a href="index.php?page=livre-dor">Livre d'or 2046</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <div class="footer-note">
          <strong>Transparence archivistique :</strong>
          les repères de <strong>2006–2025</strong> documentent des avancées scientifiques réelles.
          Les projections et récits de <strong class="text-accent">2026–2046</strong> sont des scénarios fictifs créatifs, jamais présentés comme des faits établis.
        </div>
      </div>
    </div>
  </footer>
</body>
</html>
    <?php
}
