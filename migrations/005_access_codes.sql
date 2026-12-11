-- Codes d'accès : 1 code payé (Stripe) ou offert = 1 murder party.
-- Un code est d'abord ajouté à un compte organisateur (redeemed_*), puis consommé à la création d'une soirée (used_*).
CREATE TABLE access_codes (
    id                bigint GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    code              text NOT NULL UNIQUE,
    email             text,
    stripe_session_id text UNIQUE,
    amount_cents      integer NOT NULL DEFAULT 0,
    created_at        timestamptz NOT NULL DEFAULT now(),
    redeemed_by       bigint REFERENCES organizers(id) ON DELETE SET NULL,
    redeemed_at       timestamptz,
    used_at           timestamptz,
    party_id          bigint REFERENCES parties(id) ON DELETE SET NULL
);
CREATE INDEX access_codes_credit_idx ON access_codes (redeemed_by) WHERE used_at IS NULL;

-- Comptes sans limite de soirées (la créatrice du site).
ALTER TABLE organizers ADD COLUMN unlimited boolean NOT NULL DEFAULT false;
