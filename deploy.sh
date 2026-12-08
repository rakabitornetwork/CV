#!/usr/bin/env bash
#
# Deploy / update the CV & Portfolio CMS on the VPS.
#
# Usage (from the project folder on the VPS):
#   ./deploy.sh                 Pull the latest code and update the app
#   ./deploy.sh --skip-pull     Update without running git pull (code already copied)
#   ./deploy.sh --seed          Also run the database seeder (only for an empty database!)
#   ./deploy.sh --no-maintenance  Do not put the site in maintenance mode while updating
#   ./deploy.sh --help
#
# Safe to run repeatedly. On the first run it also creates .env, the APP_KEY,
# the SQLite database (with demo data) and the public storage link.
# It never runs npm: the app has no frontend build step.

set -Eeuo pipefail

APP_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$APP_DIR"

PULL=1
SEED=0
MAINTENANCE=1
IN_MAINTENANCE=0

for arg in "$@"; do
    case "$arg" in
        --skip-pull) PULL=0 ;;
        --seed) SEED=1 ;;
        --no-maintenance) MAINTENANCE=0 ;;
        -h|--help)
            sed -n '2,15p' "$0" | sed 's/^# \{0,1\}//'
            exit 0
            ;;
        *)
            echo "Opsi tidak dikenal: $arg (lihat ./deploy.sh --help)" >&2
            exit 1
            ;;
    esac
done

if [ -t 1 ]; then
    BOLD=$'\e[1m'; GREEN=$'\e[32m'; YELLOW=$'\e[33m'; RED=$'\e[31m'; RESET=$'\e[0m'
else
    BOLD=''; GREEN=''; YELLOW=''; RED=''; RESET=''
fi

step() { echo; echo "${BOLD}==> $*${RESET}"; }
info() { echo "    $*"; }
warn() { echo "${YELLOW}    ! $*${RESET}"; }

on_error() {
    local exit_code=$?
    echo
    echo "${RED}${BOLD}Deploy GAGAL (baris ${BASH_LINENO[0]}, kode $exit_code).${RESET}"
    if [ "$IN_MAINTENANCE" -eq 1 ]; then
        echo "${YELLOW}Situs masih dalam mode maintenance. Setelah masalah diperbaiki, jalankan ulang ./deploy.sh${RESET}"
        echo "${YELLOW}atau aktifkan kembali situs secara manual dengan: php artisan up${RESET}"
    fi
    exit "$exit_code"
}
trap on_error ERR

started_at=$(date +%s)
echo "${BOLD}Deploy CV & Portfolio CMS${RESET} — $(date '+%Y-%m-%d %H:%M:%S')"
info "Folder: $APP_DIR"

# ---------------------------------------------------------------------------
step "Memeriksa kebutuhan server"
for command in php composer git; do
    if ! command -v "$command" >/dev/null 2>&1; then
        echo "${RED}    '$command' tidak ditemukan. Pasang dulu sebelum deploy.${RESET}" >&2
        exit 1
    fi
done
info "$(php -r 'echo "PHP ".PHP_VERSION;') · $(composer --version 2>/dev/null | head -n 1)"
php -r 'exit(version_compare(PHP_VERSION, "8.3.0", ">=") ? 0 : 1);' \
    || { echo "${RED}    PHP minimal 8.3 diperlukan.${RESET}" >&2; exit 1; }
for extension in pdo_sqlite fileinfo mbstring; do
    php -m | grep -qi "^$extension\$" || warn "Ekstensi PHP '$extension' tidak aktif."
done

# ---------------------------------------------------------------------------
if [ "$MAINTENANCE" -eq 1 ] && [ -f vendor/autoload.php ] && [ -f .env ]; then
    step "Mengaktifkan mode maintenance"
    php artisan down --retry=15 >/dev/null && IN_MAINTENANCE=1 && info "Pengunjung melihat halaman maintenance sementara."
fi

# ---------------------------------------------------------------------------
if [ "$PULL" -eq 1 ]; then
    step "Mengambil kode terbaru (git pull)"
    before=$(git rev-parse --short HEAD 2>/dev/null || echo "-")
    git pull --ff-only
    after=$(git rev-parse --short HEAD)
    if [ "$before" = "$after" ]; then
        info "Tidak ada commit baru ($after)."
    else
        info "Diperbarui $before → $after:"
        git --no-pager log --oneline "$before..$after" 2>/dev/null | sed 's/^/      /' || true
    fi
else
    step "Melewati git pull (--skip-pull)"
fi

# ---------------------------------------------------------------------------
step "Memasang dependency PHP (composer install)"
composer install --no-dev --optimize-autoloader --no-interaction --no-progress --prefer-dist

# ---------------------------------------------------------------------------
step "Memeriksa konfigurasi"
FIRST_INSTALL=0
if [ ! -f .env ]; then
    cp .env.example .env
    php artisan key:generate --force --no-interaction >/dev/null
    FIRST_INSTALL=1
    warn ".env baru dibuat dari .env.example. Sesuaikan APP_URL, APP_ENV=production, dan APP_DEBUG=false!"
elif ! grep -qE '^APP_KEY=.+' .env; then
    php artisan key:generate --force --no-interaction >/dev/null
    info "APP_KEY dibuat."
else
    info ".env sudah ada."
fi

if grep -qE '^APP_DEBUG=true' .env; then
    warn "APP_DEBUG=true — matikan di produksi (APP_DEBUG=false) agar detail error tidak terlihat publik."
fi

# ---------------------------------------------------------------------------
step "Menyiapkan database"
db_connection=$(grep -E '^DB_CONNECTION=' .env | cut -d= -f2- | tr -d '"' || true)
if [ "${db_connection:-sqlite}" = "sqlite" ]; then
    db_file=$(grep -E '^DB_DATABASE=' .env | cut -d= -f2- | tr -d '"' || true)
    db_file=${db_file:-database/database.sqlite}
    if [ ! -f "$db_file" ]; then
        mkdir -p "$(dirname "$db_file")"
        touch "$db_file"
        FIRST_INSTALL=1
        info "Database SQLite baru dibuat: $db_file"
    fi
fi

if [ "$FIRST_INSTALL" -eq 1 ] || [ "$SEED" -eq 1 ]; then
    php artisan migrate --force --seed --no-interaction
    info "Migrasi + data awal (seeder) dijalankan."
    if [ "$FIRST_INSTALL" -eq 1 ]; then
        warn "Akun admin default dibuat dari seeder — segera ganti password di Admin → Profil & Akun."
    fi
else
    php artisan migrate --force --no-interaction
fi

# ---------------------------------------------------------------------------
step "Menyiapkan penyimpanan file upload"
if [ ! -e public/storage ]; then
    php artisan storage:link --no-interaction >/dev/null
    info "Link public/storage dibuat."
else
    info "Link public/storage sudah ada."
fi
for dir in storage bootstrap/cache database; do
    [ -w "$dir" ] || warn "Folder '$dir' tidak bisa ditulis oleh user $(whoami). Pastikan web server juga bisa menulis ke sana."
done

# ---------------------------------------------------------------------------
step "Membersihkan & membangun ulang cache"
php artisan optimize:clear >/dev/null
php artisan optimize >/dev/null
info "Cache config, route, event, dan view diperbarui."

php artisan queue:restart >/dev/null 2>&1 || true

# ---------------------------------------------------------------------------
if [ "$IN_MAINTENANCE" -eq 1 ]; then
    step "Menonaktifkan mode maintenance"
    php artisan up >/dev/null
    IN_MAINTENANCE=0
fi

trap - ERR
echo
echo "${GREEN}${BOLD}Deploy selesai dalam $(( $(date +%s) - started_at )) detik.${RESET}"
app_url=$(grep -E '^APP_URL=' .env | cut -d= -f2- | tr -d '"' || true)
[ -n "${app_url:-}" ] && info "Situs: $app_url"
