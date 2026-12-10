-- Murder party : une seule soirée par installation.

-- Informations de la soirée (une seule ligne, id = 1).
CREATE TABLE event_settings (
    id          smallint PRIMARY KEY DEFAULT 1 CHECK (id = 1),
    name        text NOT NULL DEFAULT 'Murder party',
    pitch       text NOT NULL DEFAULT '',
    event_date  date,
    event_time  time,
    location    text NOT NULL DEFAULT '',
    updated_at  timestamptz NOT NULL DEFAULT now()
);
INSERT INTO event_settings (id) VALUES (1);

-- Comptes organisateur (créés en ligne de commande : php bin/create-organizer.php).
CREATE TABLE organizers (
    id            bigint GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    email         text NOT NULL,
    password_hash text NOT NULL,
    created_at    timestamptz NOT NULL DEFAULT now()
);
CREATE UNIQUE INDEX organizers_email_key ON organizers (lower(email));

-- Fiches personnages (privées : visibles uniquement dans l'espace organisateur).
CREATE TABLE characters (
    id              bigint GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    name            text NOT NULL CHECK (btrim(name) <> ''),
    presentation    text NOT NULL DEFAULT '',
    backstory       text NOT NULL DEFAULT '',
    relationships   text NOT NULL DEFAULT '',
    secrets         text NOT NULL DEFAULT '',
    objectives      text NOT NULL DEFAULT '',
    outfit          text NOT NULL DEFAULT '',
    outfit_colors   text NOT NULL DEFAULT '',
    outfit_simple   text NOT NULL DEFAULT '',
    created_at      timestamptz NOT NULL DEFAULT now(),
    updated_at      timestamptz NOT NULL DEFAULT now()
);

-- Inscriptions. Une seule par adresse e-mail ; un personnage par personne au plus.
CREATE TABLE participants (
    id                      bigint GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    first_name              text NOT NULL,
    email                   text NOT NULL,
    character_id            bigint REFERENCES characters (id) ON DELETE SET NULL,
    -- none : jamais envoyé pour ce personnage ; sent : envoyé ; failed : dernier essai en échec
    send_status             text NOT NULL DEFAULT 'none' CHECK (send_status IN ('none', 'sent', 'failed')),
    last_error              text,
    last_sent_at            timestamptz,
    last_sent_character_id  bigint,
    created_at              timestamptz NOT NULL DEFAULT now()
);
CREATE UNIQUE INDEX participants_email_key ON participants (lower(email));
CREATE UNIQUE INDEX participants_character_key ON participants (character_id) WHERE character_id IS NOT NULL;

-- Limitation des tentatives (connexion, inscription).
CREATE TABLE throttle (
    bucket  text NOT NULL,
    at      timestamptz NOT NULL DEFAULT now()
);
CREATE INDEX throttle_bucket_at ON throttle (bucket, at);
