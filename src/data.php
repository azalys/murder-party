<?php
declare(strict_types=1);

/*
 * Accès aux données : soirée, personnages, inscriptions.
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

// ---------------------------------------------------------------- Soirée

function event_settings(): array
{
    return q('SELECT name, pitch, event_date, event_time, location FROM event_settings WHERE id = 1')->fetch();
}

/** Message d'erreur si la date, l'heure ou le lieu manquent, sinon null. */
function event_incomplete(array $event): ?string
{
    if (!$event['event_date'] || !$event['event_time'] || trim($event['location']) === '') {
        return 'Renseigne la date, l’heure et le lieu de la soirée avant d’envoyer les fiches.';
    }
    return null;
}

// ---------------------------------------------------------------- Personnages

function all_characters(): array
{
    return q(
        'SELECT c.*, p.id AS participant_id, p.first_name AS participant_first_name
           FROM characters c
           LEFT JOIN participants p ON p.character_id = c.id
          ORDER BY lower(c.name), c.id'
    )->fetchAll();
}

function find_character(int $id): ?array
{
    return q('SELECT * FROM characters WHERE id = ?', [$id])->fetch() ?: null;
}

// ---------------------------------------------------------------- Inscriptions

function normalize_email(string $email): string
{
    return mb_strtolower(trim($email));
}

function all_participants(): array
{
    return q(
        'SELECT p.*, c.name AS character_name
           FROM participants p
           LEFT JOIN characters c ON c.id = p.character_id
          ORDER BY p.created_at, p.id'
    )->fetchAll();
}

function find_participant(int $id): ?array
{
    return q(
        'SELECT p.*, c.name AS character_name
           FROM participants p
           LEFT JOIN characters c ON c.id = p.character_id
          WHERE p.id = ?',
        [$id]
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
