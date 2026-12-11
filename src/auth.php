<?php
declare(strict_types=1);

/*
 * Authentification de l'organisateur : e-mail + mot de passe (hash bcrypt/argon),
 * session PHP régénérée à la connexion, expiration après inactivité.
 */

function current_organizer(): ?array
{
    if (!resume_session()) {
        return null;
    }
    $id = $_SESSION['organizer_id'] ?? null;
    if (!is_int($id)) {
        return null;
    }
    if (($_SESSION['last_activity'] ?? 0) < time() - SESSION_IDLE_SECONDS) {
        logout_organizer();
        return null;
    }
    $organizer = q('SELECT id, email, unlimited, admin FROM organizers WHERE id = ?', [$id])->fetch();
    if (!$organizer) {
        logout_organizer();
        return null;
    }
    $_SESSION['last_activity'] = time();
    return $organizer;
}

/** À appeler en tête de chaque page de l'espace organisateur. */
function require_organizer(): array
{
    send_security_headers(true);
    $organizer = current_organizer();
    if (!$organizer) {
        flash('info', 'Connecte-toi pour accéder à l’espace organisateur.');
        redirect('/organisateur/connexion.php');
    }
    return $organizer;
}

/** Vérifie les identifiants ; renvoie un message d'erreur ou null si la connexion réussit. */
function login_organizer(string $email, string $password): ?string
{
    $email = normalize_email($email);
    $ipBucket = 'login-ip:' . client_ip();
    $emailBucket = 'login-email:' . $email;
    if (throttled($ipBucket, 20, 900) || throttled($emailBucket, 5, 900)) {
        return 'Trop de tentatives. Réessaie dans 15 minutes.';
    }
    $organizer = q('SELECT id, password_hash FROM organizers WHERE lower(email) = ?', [$email])->fetch();
    // Vérifie un hash même si le compte n'existe pas, pour un temps de réponse comparable.
    $hash = $organizer['password_hash'] ?? password_hash(random_bytes(16), PASSWORD_DEFAULT);
    if (!password_verify($password, $hash) || !$organizer) {
        record_attempt($ipBucket);
        record_attempt($emailBucket);
        return 'E-mail ou mot de passe incorrect.';
    }
    if (password_needs_rehash($organizer['password_hash'], PASSWORD_DEFAULT)) {
        q('UPDATE organizers SET password_hash = ? WHERE id = ?', [password_hash($password, PASSWORD_DEFAULT), $organizer['id']]);
    }
    open_organizer_session((int) $organizer['id']);
    return null;
}

/**
 * Crée un compte organisateur depuis le site et le connecte.
 * @return array<string,string> erreurs par champ (vide si le compte est créé)
 */
function register_organizer(string $email, string $password, string $confirm, string $code): array
{
    $errors = [];
    $email = normalize_email($email);
    if ($email === '' || mb_strlen($email) > MAX_EMAIL || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Indique une adresse e-mail valide.';
    }
    if (mb_strlen($password) < MIN_PASSWORD) {
        $errors['password'] = 'Choisis un mot de passe d’au moins ' . MIN_PASSWORD . ' caractères.';
    } elseif (strlen($password) > 1000) {
        $errors['password'] = 'Mot de passe trop long.';
    } elseif ($password !== $confirm) {
        $errors['confirm'] = 'Les deux mots de passe ne correspondent pas.';
    }
    $expectedCode = env('ORGANIZER_SIGNUP_CODE');
    if ($expectedCode !== '' && !hash_equals($expectedCode, $code)) {
        $errors['code'] = 'Code d’invitation incorrect.';
    }
    if ($errors) {
        return $errors;
    }

    $bucket = 'signup-orga-ip:' . client_ip();
    if (throttled($bucket, 5, 3600)) {
        return ['form' => 'Trop de comptes créés depuis cette connexion. Réessaie dans une heure.'];
    }
    record_attempt($bucket);

    try {
        $id = (int) q(
            'INSERT INTO organizers (email, password_hash) VALUES (?, ?) RETURNING id',
            [$email, password_hash($password, PASSWORD_DEFAULT)]
        )->fetchColumn();
    } catch (PDOException $e) {
        if (!is_unique_violation($e)) {
            throw $e;
        }
        return ['email' => 'Un compte existe déjà avec cette adresse. Connecte-toi.'];
    }
    open_organizer_session($id);
    return [];
}

function signup_requires_code(): bool
{
    return env('ORGANIZER_SIGNUP_CODE') !== '';
}

function open_organizer_session(int $organizerId): void
{
    start_session();
    session_regenerate_id(true);
    $_SESSION['organizer_id'] = $organizerId;
    $_SESSION['last_activity'] = time();
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

/**
 * Soirée demandée (?soiree= ou champ soiree), qui doit appartenir à l'organisateur connecté.
 * Sinon : retour à la liste, sans dire si la soirée existe.
 */
function require_party(array $organizer): array
{
    $raw = $_GET['soiree'] ?? $_POST['soiree'] ?? '';
    $party = is_string($raw) && ctype_digit($raw) ? find_party((int) $organizer['id'], (int) $raw) : null;
    if (!$party) {
        flash('error', 'Cette murder party est introuvable.');
        redirect('/organisateur/');
    }
    return $party;
}

function logout_organizer(): void
{
    start_session();
    unset($_SESSION['organizer_id'], $_SESSION['last_activity']);
    session_regenerate_id(true);
}

/** Page réservée à l'administration du site. */
function require_admin(): array
{
    $organizer = require_organizer();
    if (empty($organizer['admin'])) {
        http_response_code(404);
        flash('error', 'Page introuvable.');
        redirect('/organisateur/');
    }
    return $organizer;
}
