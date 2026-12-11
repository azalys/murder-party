-- Un code acheté pour un scénario précis ne sert qu'à ce scénario (NULL = code libre, ex. code offert).
ALTER TABLE access_codes ADD COLUMN scenario text;

-- Administration globale du site (tableau de bord, aide aux organisateurs).
ALTER TABLE organizers ADD COLUMN admin boolean NOT NULL DEFAULT false;
