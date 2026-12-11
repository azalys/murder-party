#!/usr/bin/env bash
# Met en ligne « Murder party » : ./deploy.sh
# Une seule fois, pour ne plus jamais taper le mot de passe SSH : ./deploy.sh --cle
# Sans lancer les tests (déconseillé) : ./deploy.sh --sans-tests
#
# 1. lance les tests de bout en bout (si Node.js et PostgreSQL sont sur cet ordinateur)
# 2. envoie la version enregistrée (dernier commit) au serveur par SSH
# 3. écrit le .env du serveur à partir de deploy.env (mots de passe compris, jamais dans Git)
# 4. applique les migrations de la base
# 5. remplace l'ancienne version d'un coup : si une étape échoue, l'ancienne reste en ligne
# 6. vérifie que le site répond (si SITE_URL est rempli)
set -euo pipefail
cd "$(dirname "$0")"

if [ ! -f deploy.env ]; then
  echo "❌ deploy.env est introuvable."
  echo "   cp deploy.env.example deploy.env   puis complète-le (mot de passe de la base, clé Resend…)."
  exit 1
fi
chmod 600 deploy.env
# Lu sans export : les tests lancés plus bas ne doivent pas voir ces réglages.
# shellcheck disable=SC1091
. ./deploy.env

for var in DEPLOY_SSH DEPLOY_PATH DB_HOST DB_NAME DB_USER DB_PASSWORD RESEND_API_KEY MAIL_FROM; do
  if [ -z "${!var:-}" ]; then
    echo "❌ $var est vide dans deploy.env"
    exit 1
  fi
done
DB_PORT="${DB_PORT:-5432}"
DEPLOY_PHP="${DEPLOY_PHP:-php}"
MAIL_DAILY_LIMIT="${MAIL_DAILY_LIMIT:-300}"
for var in DB_PORT MAIL_DAILY_LIMIT; do
  if ! [[ "${!var}" =~ ^[0-9]+$ ]]; then
    echo "❌ $var doit être un nombre dans deploy.env"
    exit 1
  fi
done
if ! [[ "$DEPLOY_PATH" =~ ^[A-Za-z0-9._/-]+$ ]]; then
  echo "❌ DEPLOY_PATH ne doit contenir que des lettres, chiffres, . _ - /"
  exit 1
fi

# ---------- connexion SSH ----------
# Une seule connexion, réutilisée par toutes les étapes : au pire, le mot de passe est demandé une fois.
SSH_CTL="/tmp/murderparty-ssh-$$"
SSH_OPTS=(-o ControlMaster=auto -o "ControlPath=$SSH_CTL" -o ControlPersist=120 -o StrictHostKeyChecking=accept-new)
remote() { ssh "${SSH_OPTS[@]}" "$DEPLOY_SSH" "$@"; }
close_ssh() { ssh -o "ControlPath=$SSH_CTL" -O exit "$DEPLOY_SSH" >/dev/null 2>&1 || true; }
trap close_ssh EXIT

# Installe la clé SSH de cet ordinateur sur le serveur (mot de passe demandé une dernière fois).
if [ "${1:-}" = "--cle" ]; then
  KEY="$HOME/.ssh/id_ed25519"
  if [ ! -f "$KEY" ]; then
    echo "▶ Création d'une clé SSH ($KEY)"
    mkdir -p "$HOME/.ssh" && chmod 700 "$HOME/.ssh"
    ssh-keygen -q -t ed25519 -N "" -C "murder-party deploy" -f "$KEY"
  fi
  echo "▶ Installation de la clé sur $DEPLOY_SSH (ton mot de passe SSH, une dernière fois)"
  PUB="$(cat "$KEY.pub")"
  remote "mkdir -p ~/.ssh && chmod 700 ~/.ssh && touch ~/.ssh/authorized_keys && chmod 600 ~/.ssh/authorized_keys && (grep -qxF '$PUB' ~/.ssh/authorized_keys || echo '$PUB' >> ~/.ssh/authorized_keys)"
  close_ssh
  if ssh -o BatchMode=yes -o ConnectTimeout=15 -i "$KEY" "$DEPLOY_SSH" true 2>/dev/null; then
    echo "✅ C'est fait : ./deploy.sh ne te demandera plus de mot de passe."
  else
    echo "⚠ La clé est envoyée, mais la connexion sans mot de passe ne marche pas encore."
    echo "  Vérifie dans l'admin alwaysdata (Accès distant > SSH) que la connexion par clé est autorisée."
  fi
  exit 0
fi

# ---------- vérifications locales ----------
if [ -n "$(git status --porcelain)" ]; then
  echo "⚠ Des modifications ne sont pas commitées : seul le dernier commit sera mis en ligne."
  git status --short
  read -r -p "Continuer quand même ? [o/N] " ok
  case "$ok" in o|O|oui|y|Y) ;; *) echo "Annulé."; exit 1 ;; esac
fi
VERSION="$(git rev-parse --short HEAD)"

echo "▶ Tests"
if [ "${1:-}" = "--sans-tests" ]; then
  echo "  ⚠ tests sautés (--sans-tests)"
elif command -v node >/dev/null 2>&1 && command -v psql >/dev/null 2>&1 && [ -d node_modules/playwright ]; then
  LOG="${TMPDIR:-/tmp}/murderparty-tests.log"
  if ! bash tests/run.sh >"$LOG" 2>&1; then
    tail -n 30 "$LOG"
    echo "❌ Des tests échouent : rien n'a été mis en ligne."
    exit 1
  fi
  echo "  ✔ $(tail -n 1 "$LOG")"
else
  echo "  ⚠ Tests non lancés : il faut Node.js, PostgreSQL et « npm install » sur cet ordinateur."
fi

if ! ssh -o BatchMode=yes -o ConnectTimeout=15 "$DEPLOY_SSH" true >/dev/null 2>&1; then
  echo "  💡 Pour ne plus taper ton mot de passe SSH : ./deploy.sh --cle (une seule fois)."
fi

# ---------- .env du serveur ----------
urlencode() {
  local s=$1 out='' c i
  for ((i = 0; i < ${#s}; i++)); do
    c=${s:i:1}
    case "$c" in
      [A-Za-z0-9._~-]) out+="$c" ;;
      *) out+=$(printf '%%%02X' "'$c") ;;
    esac
  done
  printf '%s' "$out"
}
env_line() {
  local value=$2
  if [[ "$value" == *$'\n'* || "$value" == *'"'* ]]; then
    echo "❌ $1 ne doit contenir ni retour à la ligne ni guillemet double" >&2
    exit 1
  fi
  printf '%s="%s"\n' "$1" "$value"
}
SERVER_ENV="$(
  echo "# Généré par deploy.sh à partir de deploy.env : ne pas modifier sur le serveur."
  env_line APP_ENV production
  env_line APP_URL "${SITE_URL:-}"
  env_line APP_TIMEZONE "${APP_TIMEZONE:-Europe/Paris}"
  env_line DATABASE_URL "postgres://$(urlencode "$DB_USER"):$(urlencode "$DB_PASSWORD")@$DB_HOST:$DB_PORT/$(urlencode "$DB_NAME")"
  env_line ORGANIZER_SIGNUP_CODE "${ORGANIZER_SIGNUP_CODE:-}"
  env_line MAIL_TRANSPORT resend
  env_line RESEND_API_KEY "$RESEND_API_KEY"
  env_line MAIL_FROM "$MAIL_FROM"
  env_line MAIL_REPLY_TO "${MAIL_REPLY_TO:-}"
  env_line MAIL_DAILY_LIMIT "$MAIL_DAILY_LIMIT"
  env_line SALES_NOTIFY_EMAIL "${SALES_NOTIFY_EMAIL:-}"
  env_line STRIPE_SECRET_KEY "${STRIPE_SECRET_KEY:-}"
  env_line STRIPE_WEBHOOK_SECRET "${STRIPE_WEBHOOK_SECRET:-}"
  env_line PARTY_PRICE_CENTS "${PARTY_PRICE_CENTS:-990}"
)"

# ---------- envoi, migrations, bascule ----------
# Le .env voyage dans un fichier à part de l'archive, lu sur l'entrée standard du serveur.
REMOTE_SCRIPT='
set -euo pipefail
cd ~
DIR=$1; PHP=$2; VERSION=$3; ENV_LEN=$4
NEW="$DIR.nouveau"; OLD="$DIR.ancien"
# En cas d’échec, on retire la version à moitié installée : l’ancienne reste en ligne.
trap "rm -rf \"$NEW\"" EXIT
rm -rf "$NEW"; mkdir -p "$NEW"
(umask 077 && dd bs=1 count="$ENV_LEN" status=none > "$NEW/.env")
tar -x -C "$NEW"
echo "$VERSION" > "$NEW/VERSION"
# Numéro de version dans les adresses CSS/JS : jamais de mélange avec une ancienne version en cache.
sed -i.bak "s/?v=[A-Za-z0-9-]*\"/?v=$VERSION\"/g" "$NEW/src/layout.php" && rm -f "$NEW/src/layout.php.bak"
echo "  ✔ fichiers et .env en place"
echo "▶ Base de données (migrations)"
if ! (cd "$NEW" && "$PHP" bin/migrate.php 2>&1 | sed "s/^/  /"; exit "${PIPESTATUS[0]}"); then
  echo "❌ Les migrations échouent : l’ancienne version reste en ligne." >&2
  echo "   « password authentication failed » : vérifie DB_USER et DB_PASSWORD (entre apostrophes) dans deploy.env." >&2
  echo "   « does not exist » : vérifie DB_NAME et DB_USER dans l’admin alwaysdata (Bases de données > PostgreSQL)." >&2
  exit 1
fi
rm -rf "$OLD"
if [ -d "$DIR" ]; then mv "$DIR" "$OLD"; fi
mv "$NEW" "$DIR"
rm -rf "$OLD"
echo "  ✔ version $VERSION en place dans ~/$DIR"
'
ENV_BYTES="$(printf '%s' "$SERVER_ENV" | wc -c | tr -d ' ')"
printf -v REMOTE_CMD 'bash -c %q deploy %q %q %q %q' "$REMOTE_SCRIPT" "$DEPLOY_PATH" "$DEPLOY_PHP" "$VERSION" "$ENV_BYTES"

echo "▶ Envoi de la version $VERSION vers $DEPLOY_SSH:$DEPLOY_PATH"
{ printf '%s' "$SERVER_ENV"; git archive --format=tar HEAD; } | remote "$REMOTE_CMD"

# ---------- vérification du site ----------
if [ -n "${SITE_URL:-}" ] && command -v curl >/dev/null 2>&1; then
  echo "▶ Vérification de $SITE_URL"
  # Fichier témoin : le site sert-il bien le dossier qu'on vient d'envoyer ?
  TOKEN="$(date +%s)-$RANDOM"
  remote "echo '$TOKEN' > '$DEPLOY_PATH/public/deploy-check.txt'"
  SEEN="$(curl -fsS --max-time 15 "${SITE_URL%/}/deploy-check.txt?t=$TOKEN" 2>/dev/null || true)"
  remote "rm -f '$DEPLOY_PATH/public/deploy-check.txt'"
  if [ "$SEEN" != "$TOKEN" ]; then
    echo "  ❌ $SITE_URL ne sert PAS le dossier où la version vient d'être mise ($DEPLOY_PATH/public)."
    echo "     Dans l'admin alwaysdata (Web > Sites), mets le répertoire racine du site sur /$DEPLOY_PATH/public/"
    exit 1
  fi
  # Le cache PHP du serveur peut mettre quelques secondes à voir les nouveaux fichiers.
  for _ in 1 2 3 4 5 6; do
    PAGE="$(curl -fsS --max-time 15 "${SITE_URL%/}/?t=$RANDOM" 2>/dev/null || true)"
    [[ "$PAGE" == *"app.css?v=$VERSION"* ]] && break
    sleep 3
  done
  if [[ "$PAGE" == *"app.css?v=$VERSION"* ]]; then
    echo "  ✔ le site répond avec la version $VERSION (PHP et base OK)"
  else
    echo "  ❌ le site sert bien le dossier, mais la page d'accueil ne répond pas correctement."
    echo "     Vérifie que le site est de type PHP (8.1 ou plus) dans l'admin alwaysdata, puis ouvre $SITE_URL."
    exit 1
  fi
fi

# Prévient Bing (et donc ChatGPT, Copilot), Yandex, Seznam… que les pages publiques ont changé (IndexNow).
if [[ -n "${SITE_URL:-}" && "$SITE_URL" == https://* ]]; then
  INDEXNOW_KEY="1f7075b36c7cf7f49064c8ee86ddd3b1"
  HOST="${SITE_URL#https://}"; HOST="${HOST%%/*}"
  URLS="$(curl -fsS --max-time 15 "${SITE_URL%/}/sitemap.php" | grep -o '<loc>[^<]*' | sed 's/<loc>//; s/&amp;/\&/g' | sed 's/.*/"&"/' | paste -sd, -)"
  if [[ -n "$URLS" ]] && curl -fsS --max-time 15 -o /dev/null -H 'Content-Type: application/json; charset=utf-8' \
      -d "{\"host\":\"$HOST\",\"key\":\"$INDEXNOW_KEY\",\"keyLocation\":\"${SITE_URL%/}/$INDEXNOW_KEY.txt\",\"urlList\":[$URLS]}" \
      https://api.indexnow.org/indexnow; then
    echo "  ✔ moteurs prévenus (IndexNow)"
  else
    echo "  ⚠ IndexNow n'a pas répondu (sans gravité)"
  fi
fi

echo "✅ Mise en ligne terminée."
