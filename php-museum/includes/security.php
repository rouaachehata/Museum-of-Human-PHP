<?php
/**
 * Outils de sécurité, protection XSS/CSRF et gestion des cookies d'accessibilité.
 */

declare(strict_types=1);

/**
 * Démarre la session PHP de façon sécurisée si elle n'est pas encore active.
 */
function initSession(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start([
            'cookie_httponly' => true,
            'cookie_samesite' => 'Lax',
            'use_strict_mode' => true,
        ]);
    }
}

/**
 * Échappe systématiquement les chaînes avant affichage HTML (protection XSS).
 */
function e(string|int|float|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Génère ou récupère le jeton CSRF unique stocké en session.
 */
function getCsrfToken(): string
{
    initSession();
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Retourne le champ HTML caché contenant le jeton CSRF pour les formulaires POST.
 */
function csrfInput(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(getCsrfToken()) . '">';
}

/**
 * Vérifie la validité du jeton CSRF soumis dans un formulaire POST.
 */
function verifyCsrfToken(?string $submittedToken): bool
{
    initSession();
    if (!is_string($submittedToken) || empty($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $submittedToken);
}

/**
 * Lit les préférences d'accessibilité mémorisées dans les cookies.
 *
 * @return array{high_contrast: bool, large_text: bool}
 */
function getAccessibilityPrefs(): array
{
    return [
        'high_contrast' => ($_COOKIE['musee_contraste'] ?? '0') === '1',
        'large_text' => ($_COOKIE['musee_taille'] ?? '0') === '1',
    ];
}

/**
 * Enregistre un cookie d'accessibilité pour 30 jours.
 */
function saveAccessibilityCookie(string $name, bool $enabled): void
{
    setcookie($name, $enabled ? '1' : '0', [
        'expires' => time() + (30 * 86400),
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

/**
 * Nettoie l'URL de redirection interne pour éviter toute redirection ouverte.
 */
function sanitizeInternalRedirect(?string $target): string
{
    if (is_string($target) && preg_match('/^index\.php(\?[a-zA-Z0-9_=&%-]*)?$/', $target) === 1) {
        return $target;
    }
    return 'index.php?page=accueil';
}
