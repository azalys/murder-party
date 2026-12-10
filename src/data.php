<?php
declare(strict_types=1);

/*
 * Accès aux données : soirées, personnages, inscriptions.
 * Toute lecture ou écriture d'un personnage ou d'un inscrit passe par l'id de sa soirée.
 */

/**
 * Rubriques d'une fiche personnage : colonne => [libellé, aide, taille max, titre dans l'e-mail].
 * L'ordre est celui du formulaire et de l'e-mail.
 */
const CHARACTER_FIELDS = [
    'presentation'  => ['Présentation du personnage', 'Qui est-il, en quelques lignes ?', 4000, 'Qui tu es'],
    'backstory'     => ['Son histoire et ce qui l’amène à la soirée', '', 8000, 'Ton histoire et ce qui t’amène à la soirée'],
    'relationships' => ['Ses liens avec les autres personnages', 'Un lien par ligne, par exemple : « Victor : ton frère, tu lui dois de l’argent. »', 8000, 'Tes liens avec les autres personnages'],
    'secrets'       => ['Ses secrets et ce qu’il sait au début du jeu', '', 8000, 'Tes secrets et ce que tu sais au début du jeu'],
    'objectives'    => ['Ses objectifs pendant la soirée', 'Un objectif par ligne.', 4000, 'Tes objectifs pendant la soirée'],
    'outfit'        => ['Tenue conseillée', '', 2000, 'Tenue conseillée'],
    'outfit_colors' => ['Couleurs et accessoires', '', 2000, 'Couleurs et accessoires'],
    'outfit_simple' => ['Option simple avec des vêtements du quotidien', 'Pour ceux qui n’ont pas de costume.', 2000, 'Option simple avec des vêtements du quotidien'],
];

const OUTFIT_FIELDS = ['outfit', 'outfit_colors', 'outfit_simple'];

const MAX_FIRST_NAME = 60;
const MAX_EMAIL = 254;
const MIN_PASSWORD = 6;

// ---------------------------------------------------------------- Soirées

/** Soirées d'un organisateur, avec le nombre d'inscrits et de personnages. */
function organizer_parties(int $organizerId): array
{
    return q(
        'SELECT p.*,
                (SELECT count(*) FROM participants x WHERE x.party_id = p.id) AS participant_count,
                (SELECT count(*) FROM characters c WHERE c.party_id = p.id) AS character_count
           FROM parties p
          WHERE p.organizer_id = ?
          ORDER BY p.event_date DESC NULLS FIRST, p.created_at DESC',
        [$organizerId]
    )->fetchAll();
}

/** Soirée de cet organisateur, ou null (inexistante ou à quelqu'un d'autre). */
function find_party(int $organizerId, int $partyId): ?array
{
    return q('SELECT * FROM parties WHERE id = ? AND organizer_id = ?', [$partyId, $organizerId])->fetch() ?: null;
}

function find_party_by_slug(string $slug): ?array
{
    if (!preg_match('/^[a-z0-9]{6,32}$/', $slug)) {
        return null;
    }
    return q('SELECT * FROM parties WHERE slug = ?', [$slug])->fetch() ?: null;
}

/** Identifiant public aléatoire : impossible de deviner le lien d'une autre soirée. */
function new_party_slug(): string
{
    $alphabet = 'abcdefghjkmnpqrstuvwxyz23456789';
    $slug = '';
    for ($i = 0; $i < 12; $i++) {
        $slug .= $alphabet[random_int(0, strlen($alphabet) - 1)];
    }
    return $slug;
}

function public_party_path(array $party): string
{
    return '/soiree.php?s=' . rawurlencode($party['slug']);
}

/** Adresse complète d'une page du site (liens à partager, images des e-mails). */
function site_url(string $path): string
{
    $base = rtrim(env('APP_URL'), '/');
    $host = $_SERVER['HTTP_HOST'] ?? '';
    // APP_URL ne sert que s'il désigne bien le site visité : un .env copié depuis
    // l'ordinateur (APP_URL=http://localhost:8000) ne doit pas donner un lien local.
    if ($base === '' || ($host !== '' && strcasecmp((string) parse_url($base, PHP_URL_HOST) . (parse_url($base, PHP_URL_PORT) ? ':' . parse_url($base, PHP_URL_PORT) : ''), $host) !== 0)) {
        $base = (request_is_https() || is_production() ? 'https' : 'http') . '://' . ($host !== '' ? $host : 'localhost');
    }
    return $base . $path;
}

/** Adresse complète de la page d'inscription, à partager. */
function public_party_url(array $party): string
{
    return site_url(public_party_path($party));
}

/** Identifiant de fichier d'un nom : « Dr Nour Amrani » → « dr-nour-amrani ». */
function slugify(string $value): string
{
    $ascii = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value) ?: $value;
    // Selon le système, iconv écrit « è » en « `e » : on retire ces accents isolés.
    $ascii = str_replace(['`', "'", '^', '~', '"'], '', $ascii);
    return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($ascii)), '-');
}

/** Image de couverture d'un scénario (page d'inscription, liste organisateur), si elle existe. */
function scenario_cover(?string $scenarioKey): ?string
{
    if ($scenarioKey === null || !preg_match('/^[a-z-]+$/', $scenarioKey)) {
        return null;
    }
    $path = '/covers/' . $scenarioKey . '.webp';
    return is_file(dirname(__DIR__) . '/public' . $path) ? $path : null;
}

/** Illustration de tenue fournie avec un scénario, si le fichier existe. */
function scenario_avatar(string $scenarioKey, string $characterName): ?string
{
    $path = '/avatars/' . $scenarioKey . '/' . slugify($characterName) . '.webp';
    return is_file(dirname(__DIR__) . '/public' . $path) ? $path : null;
}

/** Lien vers une page organisateur d'une soirée. */
function party_url(string $page, array $party, array $params = []): string
{
    return '/organisateur/' . $page . '?' . http_build_query(['soiree' => $party['id']] + $params);
}

/** Message d'erreur si la date, l'heure ou le lieu manquent, sinon null. */
function party_incomplete(array $party): ?string
{
    if (!$party['event_date'] || !$party['event_time'] || trim($party['location']) === '') {
        return 'Renseigne la date, l’heure et le lieu de la soirée avant d’envoyer les fiches.';
    }
    return null;
}

// ---------------------------------------------------------------- Personnages

function all_characters(int $partyId): array
{
    return q(
        'SELECT c.*, p.id AS participant_id, p.first_name AS participant_first_name
           FROM characters c
           LEFT JOIN participants p ON p.character_id = c.id
          WHERE c.party_id = ?
          ORDER BY c.position, lower(c.name), c.id',
        [$partyId]
    )->fetchAll();
}

function find_character(int $partyId, int $id): ?array
{
    return q('SELECT * FROM characters WHERE id = ? AND party_id = ?', [$id, $partyId])->fetch() ?: null;
}

// ---------------------------------------------------------------- Inscriptions

function normalize_email(string $email): string
{
    return mb_strtolower(trim($email));
}

function all_participants(int $partyId): array
{
    return q(
        'SELECT p.*, c.name AS character_name
           FROM participants p
           LEFT JOIN characters c ON c.id = p.character_id
          WHERE p.party_id = ?
          ORDER BY p.created_at, p.id',
        [$partyId]
    )->fetchAll();
}

function find_participant(int $partyId, int $id): ?array
{
    return q(
        'SELECT p.*, c.name AS character_name
           FROM participants p
           LEFT JOIN characters c ON c.id = p.character_id
          WHERE p.id = ? AND p.party_id = ?',
        [$id, $partyId]
    )->fetch() ?: null;
}

/**
 * État affiché d'une inscription : [code, libellé].
 * Un envoi ne compte que pour le personnage actuellement attribué.
 */
function participant_state(array $p): array
{
    if (!$p['character_id']) {
        return ['todo', 'À attribuer'];
    }
    if ($p['send_status'] === 'failed') {
        return ['failed', 'Échec'];
    }
    if ($p['send_status'] === 'sent') {
        return ['sent', 'Envoyé'];
    }
    return ['ready', 'Prêt à envoyer'];
}

/** Vrai si la fiche du personnage actuel a déjà été envoyée avec succès au moins une fois. */
function already_sent_current(array $p): bool
{
    return $p['last_sent_at'] !== null && $p['character_id'] !== null
        && (int) $p['last_sent_character_id'] === (int) $p['character_id'];
}

// ---------------------------------------------------------------- Scénarios prêts à jouer

/**
 * Scénarios fournis avec le site (src/scenarios/*.php), par identifiant.
 * Chacun : theme, name, pitch, players, notes (déroulé sans spoiler), solution,
 * characters (dont 4 « essential », un seul « killer »).
 */
function scenarios(): array
{
    static $all = null;
    if ($all === null) {
        $all = [];
        foreach (['medieval', 'renaissance', 'pirates', 'western', 'annees-folles', 'polar', 'contemporain', 'futur'] as $key) {
            $all[$key] = require __DIR__ . '/scenarios/' . $key . '.php';
        }
    }
    return $all;
}

/** Crée une murder party complète (infos, notes, 10 fiches) à partir d'un scénario ; renvoie son id. */
function create_party_from_scenario(int $organizerId, string $key): int
{
    $scenario = scenarios()[$key] ?? null;
    if (!$scenario) {
        throw new InvalidArgumentException('Scénario inconnu');
    }
    return transaction(function () use ($organizerId, $key, $scenario) {
        $partyId = (int) q(
            'INSERT INTO parties (organizer_id, slug, name, pitch, organizer_notes, solution, scenario) VALUES (?, ?, ?, ?, ?, ?, ?) RETURNING id',
            [$organizerId, new_party_slug(), $scenario['name'], $scenario['pitch'], $scenario['notes'], $scenario['solution'], $key]
        )->fetchColumn();
        $columns = array_keys(CHARACTER_FIELDS);
        $sql = 'INSERT INTO characters (party_id, position, essential, avatar, name, ' . implode(', ', $columns) . ') VALUES ('
            . implode(', ', array_fill(0, count($columns) + 5, '?')) . ')';
        foreach ($scenario['characters'] as $i => $c) {
            $values = array_map(static fn ($col) => $c[$col], $columns);
            q($sql, array_merge([$partyId, $i + 1, $c['essential'] ? 'true' : 'false', scenario_avatar($key, $c['name']), $c['name']], $values));
        }
        return $partyId;
    });
}

// ---------------------------------------------------------------- L'organisateur joue aussi

/** Inscription de l'organisateur dans sa propre soirée (même adresse e-mail), ou null. */
function organizer_participant(array $party, array $organizer): ?array
{
    return q(
        'SELECT * FROM participants WHERE party_id = ? AND lower(email) = lower(?)',
        [$party['id'], $organizer['email']]
    )->fetch() ?: null;
}

/**
 * Attribue au hasard un personnage libre à chaque inscrit qui n'en a pas :
 * d'abord les indispensables, puis les autres dans l'ordre prévu.
 * Personne (pas même l'organisateur) ne choisit qui reçoit quel rôle.
 * @return array{assigned:int, missing:int}
 */
function assign_randomly(int $partyId): array
{
    return transaction(function () use ($partyId) {
        q('SELECT id FROM parties WHERE id = ? FOR UPDATE', [$partyId]);
        $waiting = q('SELECT id FROM participants WHERE party_id = ? AND character_id IS NULL', [$partyId])->fetchAll(PDO::FETCH_COLUMN);
        $free = q(
            'SELECT c.id, c.essential FROM characters c
              WHERE c.party_id = ? AND NOT EXISTS (SELECT 1 FROM participants p WHERE p.character_id = c.id)
              ORDER BY c.position, c.id',
            [$partyId]
        )->fetchAll();
        $essential = array_values(array_filter($free, static fn ($c) => $c['essential']));
        $others = array_values(array_filter($free, static fn ($c) => !$c['essential']));
        // Les rôles retenus : indispensables d'abord, puis les suivants dans l'ordre.
        $roles = array_slice(array_merge($essential, $others), 0, count($waiting));
        $roles = array_column($roles, 'id');
        for ($i = count($waiting) - 1; $i > 0; $i--) { // mélange imprévisible (random_int)
            $j = random_int(0, $i);
            [$waiting[$i], $waiting[$j]] = [$waiting[$j], $waiting[$i]];
        }
        foreach ($roles as $i => $characterId) {
            q(
                "UPDATE participants SET character_id = ?, send_status = 'none', last_error = NULL WHERE id = ? AND party_id = ?",
                [$characterId, $waiting[$i], $partyId]
            );
        }
        return ['assigned' => count($roles), 'missing' => count($waiting) - count($roles)];
    });
}
