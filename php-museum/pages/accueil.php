<?php
/**
 * Page d'accueil : présentation du musée HUMANITY 2046,
 * distinction faits 2006-2025 / fiction 2026-2046 et aperçu des 8 salles.
 */

declare(strict_types=1);

$pdo = getDb();

// Récupération des 8 salles dans l'ordre d'exposition via une requête préparée
$stmtSalles = $pdo->prepare('SELECT id, slug, titre, sous_titre, image, ordre FROM salles ORDER BY ordre ASC');
$stmtSalles->execute();
$salles = $stmtSalles->fetchAll();

// Compteurs dynamiques issus de la base SQLite
$nbOeuvres = (int) $pdo->query('SELECT COUNT(*) FROM oeuvres')->fetchColumn();
$nbQuestions = (int) $pdo->query('SELECT COUNT(*) FROM questions')->fetchColumn();
$nbMessages = (int) $pdo->query('SELECT COUNT(*) FROM messages')->fetchColumn();
?>

<section class="hero-section">
  <div class="container">
    <div class="hero-grid">
      <div>
        <span class="eyebrow">Nuit de l'Info 2026 · Exposition 2006–2046</span>
        <h1 class="hero-title">HUMANITY 2046</h1>
        <p class="hero-quote">« The Future We Built. The Stories We Keep. »</p>
        <p class="hero-lead">
          Entrez en 2046 pour parcourir quarante années de progrès humains : des avancées scientifiques vérifiées de
          <strong>2006–2025</strong> jusqu'aux scénarios créatifs imaginés pour <strong class="text-accent">2026–2046</strong>.
        </p>

        <div class="btn-group">
          <a href="index.php?page=visite" class="btn btn-primary">Démarrer la visite guidée →</a>
          <a href="index.php?page=salle" class="btn btn-secondary">Explorer les 8 salles</a>
          <a href="index.php?page=quiz" class="btn btn-secondary">Tester le Quiz</a>
        </div>
      </div>

      <div class="hero-media">
        <img src="assets/images/hero-museum-atrium.jpg" alt="Atrium architectural du musée HUMANITY 2046">
        <div class="hero-media-caption">
          Atrium central — 8 ailes thématiques reliant mémoire scientifique et anticipation citoyenne.
        </div>
      </div>
    </div>

    <!-- Bandeau métriques du musée -->
    <div class="metrics-grid" aria-label="Chiffres clés du musée">
      <div class="metric-card">
        <div class="metric-value">40 ans</div>
        <div class="metric-label">2006–2025 Réel &amp; 2026–2046 Fiction</div>
      </div>
      <div class="metric-card">
        <div class="metric-value"><?= count($salles) ?> salles</div>
        <div class="metric-label">Galeries thématiques</div>
      </div>
      <div class="metric-card">
        <div class="metric-value"><?= $nbOeuvres ?> œuvres</div>
        <div class="metric-label">Dossiers et récits d'inventions</div>
      </div>
      <div class="metric-card">
        <div class="metric-value"><?= $nbQuestions ?> questions</div>
        <div class="metric-label">Quiz interactifs &amp; <?= $nbMessages ?> messages</div>
      </div>
    </div>
  </div>
</section>

<!-- Bandeau de distinction réel / fiction -->
<section class="framing-banner" aria-label="Distinction historique et fictive">
  <div class="container framing-grid">
    <div class="framing-item">
      <span class="badge badge-real"><span class="badge-dot" aria-hidden="true"></span>2006–2025</span>
      <span>Faits scientifiques et culturels vérifiés.</span>
    </div>
    <div class="framing-item">
      <span class="badge badge-fictional"><span class="badge-dot" aria-hidden="true"></span>2026–2046</span>
      <span>Prospective fictive explicite — jamais présentée comme un fait acquis.</span>
    </div>
  </div>
</section>

<!-- Grille des 8 salles d'exposition -->
<section class="page-section">
  <div class="container">
    <div class="section-header">
      <div>
        <h2 class="section-title">Les huit salles d'exposition</h2>
        <p class="section-subtitle">Chaque aile réunit découvertes historiques et scénarios d'avenir.</p>
      </div>
      <a href="index.php?page=salle" class="btn btn-secondary">Voir le répertoire complet →</a>
    </div>

    <div class="wings-grid">
      <?php foreach ($salles as $salle): ?>
        <a href="index.php?page=salle&amp;slug=<?= e($salle['slug']) ?>" class="wing-card">
          <?php if ($salle['image'] !== ''): ?>
            <img src="assets/images/<?= e($salle['image']) ?>" alt="<?= e($salle['titre']) ?>" class="wing-thumb">
          <?php endif; ?>
          <div class="wing-body">
            <span class="wing-meta">Salle 0<?= e($salle['ordre']) ?></span>
            <h3 class="wing-title"><?= e($salle['titre']) ?></h3>
            <p class="wing-subtitle"><?= e($salle['sous_titre']) ?></p>
            <span class="wing-cta">Entrer dans la salle →</span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Parcours complémentaires -->
<section class="page-section page-section-alt">
  <div class="container">
    <div class="section-header">
      <div>
        <h2 class="section-title">Prolonger l'exploration</h2>
        <p class="section-subtitle">Parcourez le musée étape par étape, évaluez vos connaissances ou laissez une trace pour 2046.</p>
      </div>
    </div>

    <div class="cards-3">
      <article class="panel-card">
        <div>
          <h3>Visite guidée</h3>
          <p>Un parcours commenté œuvre par œuvre à travers les 8 salles, avec repères chronologiques et enjeux éthiques.</p>
        </div>
        <div>
          <a href="index.php?page=visite" class="btn btn-secondary">Suivre le guide →</a>
        </div>
      </article>

      <article class="panel-card">
        <div>
          <h3>Quiz des salles</h3>
          <p><?= $nbQuestions ?> questions à choix multiples liées aux galeries pour tester vos connaissances avec correction expliquée.</p>
        </div>
        <div>
          <a href="index.php?page=quiz" class="btn btn-secondary">Répondre au quiz →</a>
        </div>
      </article>

      <article class="panel-card">
        <div>
          <h3>Livre d'or 2046</h3>
          <p>Déposez un message dans la capsule temporelle collective et lisez les espoirs laissés par les autres visiteurs.</p>
        </div>
        <div>
          <a href="index.php?page=livre-dor" class="btn btn-secondary">Ouvrir le livre d'or →</a>
        </div>
      </article>
    </div>
  </div>
</section>
