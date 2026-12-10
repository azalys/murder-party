-- Scénarios prêts à jouer :
--  - notes de l'organisateur sans spoiler (déroulé) et solution séparée, cachée par défaut,
--    pour que l'organisateur puisse jouer ;
--  - personnages indispensables (à attribuer même avec peu de joueurs) et ordre d'ajout.

ALTER TABLE parties ADD COLUMN organizer_notes text NOT NULL DEFAULT '';
ALTER TABLE parties ADD COLUMN solution text NOT NULL DEFAULT '';
ALTER TABLE parties ADD COLUMN scenario text;

ALTER TABLE characters ADD COLUMN essential boolean NOT NULL DEFAULT false;
ALTER TABLE characters ADD COLUMN position integer NOT NULL DEFAULT 0;
