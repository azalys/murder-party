-- Plusieurs murder parties : chaque organisateur crée autant de soirées qu'il veut.
-- Personnages et inscriptions appartiennent désormais à une soirée.

CREATE TABLE parties (
    id            bigint GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    organizer_id  bigint NOT NULL REFERENCES organizers (id) ON DELETE CASCADE,
    -- Identifiant public, aléatoire, utilisé dans le lien d'inscription.
    slug          text NOT NULL UNIQUE,
    name          text NOT NULL CHECK (btrim(name) <> ''),
    pitch         text NOT NULL DEFAULT '',
    event_date    date,
    event_time    time,
    location      text NOT NULL DEFAULT '',
    created_at    timestamptz NOT NULL DEFAULT now(),
    updated_at    timestamptz NOT NULL DEFAULT now()
);
CREATE INDEX parties_organizer ON parties (organizer_id);

ALTER TABLE characters ADD COLUMN party_id bigint;
ALTER TABLE participants ADD COLUMN party_id bigint;

-- Données existantes (installation à une seule soirée) : rattachées à une soirée
-- reprise de event_settings, au nom du premier organisateur.
DO $$
DECLARE
    org bigint;
    pid bigint;
BEGIN
    IF EXISTS (SELECT 1 FROM characters) OR EXISTS (SELECT 1 FROM participants) THEN
        SELECT min(id) INTO org FROM organizers;
        IF org IS NULL THEN
            RAISE EXCEPTION 'Des données existent sans organisateur : crée un compte (php bin/create-organizer.php) puis relance les migrations.';
        END IF;
        INSERT INTO parties (organizer_id, slug, name, pitch, event_date, event_time, location)
        SELECT org, substr(md5(random()::text || clock_timestamp()::text), 1, 12), name, pitch, event_date, event_time, location
          FROM event_settings WHERE id = 1
        RETURNING id INTO pid;
        UPDATE characters SET party_id = pid;
        UPDATE participants SET party_id = pid;
    END IF;
END $$;

DROP TABLE event_settings;

ALTER TABLE characters
    ALTER COLUMN party_id SET NOT NULL,
    ADD FOREIGN KEY (party_id) REFERENCES parties (id) ON DELETE CASCADE,
    ADD CONSTRAINT characters_id_party_key UNIQUE (id, party_id);
CREATE INDEX characters_party ON characters (party_id);

-- Un inscrit ne peut recevoir qu'un personnage de SA soirée (vérifié par la base).
ALTER TABLE participants DROP CONSTRAINT participants_character_id_fkey;
ALTER TABLE participants
    ALTER COLUMN party_id SET NOT NULL,
    ADD FOREIGN KEY (party_id) REFERENCES parties (id) ON DELETE CASCADE,
    ADD CONSTRAINT participants_character_same_party
        FOREIGN KEY (character_id, party_id) REFERENCES characters (id, party_id);

-- Une seule inscription par adresse e-mail et par soirée.
DROP INDEX participants_email_key;
CREATE UNIQUE INDEX participants_party_email_key ON participants (party_id, lower(email));
