#!/usr/bin/env bash
# Dot Nut server helper. Run from this folder, on the server:
#   ./dotnut.sh install                 test on http://SERVER-IP:8090
#   ./dotnut.sh install shop.example.com   with a domain and HTTPS
#   ./dotnut.sh domain dotnut.com.au    move the running site to a (new) domain
#   ./dotnut.sh backup                  save database + files to backups/ (keeps the last 14)
#   ./dotnut.sh cron                    server jobs: WordPress tasks every 5 min, backup every night
set -euo pipefail
cd "$(dirname "$0")"
PORT="${PORT:-8090}"

say() { printf '\n\033[1;32m> %s\033[0m\n' "$*"; }
die() { printf '\n\033[1;31m! %s\033[0m\n' "$*" >&2; exit 1; }
wp() { docker compose run --rm -T cli wp "$@" </dev/null; }
env_get() { [ -f .env ] && sed -n "s|^$1=||p" .env | tr -d '"' || true; }
env_set() {
  touch .env; chmod 600 .env
  { grep -v "^$1=" .env || true; } > .env.tmp
  printf '%s="%s"\n' "$1" "$2" >> .env.tmp
  chmod 600 .env.tmp; mv .env.tmp .env
}
need_docker() {
  docker compose version >/dev/null 2>&1 || die "Docker is missing. Install it with:  curl -fsSL https://get.docker.com | sh"
  docker info >/dev/null 2>&1 || die "Docker is not running, or this user may not use it. Try with sudo."
}
port_busy() { command -v ss >/dev/null && ss -ltnH "( sport = :$1 )" | grep -q .; }

# Sets URL and how the site is reached: plain port, own HTTPS, or behind an existing web server.
configure() {
  local d="${1:-}"
  if [ -z "$d" ]; then
    local ip="${SERVER_IP:-$(hostname -I 2>/dev/null | awk '{print $1}')}"
    [ -n "$ip" ] || die "Could not find the server IP. Run: SERVER_IP=1.2.3.4 ./dotnut.sh install"
    URL="http://$ip:$PORT"
    env_set WP_BIND "0.0.0.0:$PORT"; env_set COMPOSE_PROFILES ""
    return
  fi
  [[ "$d" =~ ^[A-Za-z0-9.-]+\.[A-Za-z]{2,}$ ]] || die "Give only the domain, e.g. dotnut.com.au (no https://)."
  URL="https://$d"
  env_set WP_BIND "127.0.0.1:$PORT"
  local own; own="$(docker compose ps -q caddy 2>/dev/null || true)"
  if [ -z "$own" ] && { port_busy 80 || port_busy 443; }; then
    env_set COMPOSE_PROFILES ""
    BEHIND=1
  else
    local a="https://$d"
    getent hosts "www.$d" >/dev/null 2>&1 && a="$a, https://www.$d"
    env_set SITE_ADDRESSES "$a"; env_set COMPOSE_PROFILES "https"
  fi
}
nginx_help() {
  [ -n "${BEHIND:-}" ] || return 0
  case "$(env_get COMPOSE_FILE)" in *npm.yml*) return 0 ;; esac
  cat <<TXT

Ports 80/443 are already used by another web server, so that server must pass the domain on.
For nginx, add this and then run: certbot --nginx -d ${URL#https://}

server {
    listen 80;
    server_name ${URL#https://};
    client_max_body_size 100m;
    location / {
        proxy_pass http://127.0.0.1:$PORT;
        proxy_set_header Host \$host;
        proxy_set_header X-Forwarded-For \$remote_addr;
        proxy_set_header X-Forwarded-Proto \$scheme;
        proxy_read_timeout 300s;
    }
}
TXT
}
wait_files() {
  for _ in $(seq 60); do
    docker compose exec -T dotnut-wp test -s /var/www/html/wp-config.php </dev/null 2>/dev/null && return
    sleep 2
  done
  die "WordPress did not start. See: docker compose logs dotnut-wp"
}

cmd_install() {
  local email="${ADMIN_EMAIL:-}"
  while [[ ! "$email" == *@*.* ]]; do read -rp "Admin email: " email || die "Admin email is needed."; done
  [ -n "$(env_get DB_PASSWORD)" ] || env_set DB_PASSWORD "$(openssl rand -hex 20)"
  configure "${1:-}"
  say "Starting containers"
  docker compose up -d
  wait_files
  # Docker creates the theme's parent folder as root on a new volume.
  docker compose exec -T dotnut-wp chown www-data:www-data wp-content wp-content/themes </dev/null
  if wp core is-installed 2>/dev/null; then die "The site is already installed. Use 'domain' to change its address."; fi
  say "Installing WordPress"
  local pass; pass="$(openssl rand -hex 10)"
  wp core install --url="$URL" --title="Dot Nut" --admin_user=dotnut --admin_password="$pass" --admin_email="$email" --skip-email
  # Test addresses: keep it out of Google.
  case "${1:-demo.}" in demo.*|test.*|staging.*) wp option update blog_public 0 ;; esac
  say "Installing theme and plugins"
  wp theme activate dotnut
  local p
  for p in woocommerce elementor fluent-smtp; do
    wp plugin install "$p" --activate
    wp plugin is-active "$p" || die "Plugin $p could not be installed. Run: docker compose run --rm cli wp plugin install $p --activate"
  done
  say "Importing pages, products and images"
  wp eval 'foreach ( dn_run_import( false ) as $m ) { echo $m, "\n"; }' --user=dotnut
  wp rewrite flush
  cmd_cron
  say "Ready"
  printf 'Site:     %s\nAdmin:    %s/wp-admin/\nUser:     dotnut\nPassword: %s\n\nSave this password now, it is not stored anywhere.\n' "$URL" "$URL" "$pass"
  nginx_help
}
cmd_domain() {
  [ -n "${1:-}" ] || die "Example: ./dotnut.sh domain dotnut.com.au"
  local old; old="$(wp option get home | tr -d '\r')"
  [ -n "$old" ] || die "No installed site found."
  configure "$1"
  [ "$old" = "$URL" ] || cmd_backup
  docker compose up -d
  say "$old -> $URL"
  if [ "$old" != "$URL" ]; then
    wp search-replace "$old" "$URL" --all-tables-with-prefix --skip-columns=guid --report-changed-only
    # Elementor stores its layouts as JSON with escaped slashes.
    # Elementor stores URLs as JSON (escaped slashes), sometimes with http:// from the command-line import.
    local host="${old#*://}"; host="${host//./\\.}"
    wp search-replace "https?:\\\\/\\\\/$host" "${URL//\//\\/}" --regex --all-tables-with-prefix --skip-columns=guid --report-changed-only
  fi
  wp option update blog_public 1
  wp elementor flush-css || true
  wp cache flush
  say "Ready: $URL"
  nginx_help
}
cmd_backup() {
  local f; f="backups/$(date +%Y%m%d-%H%M%S)"; mkdir -p "$f"; chmod 700 backups
  docker compose exec -T dotnut-db sh -c 'exec mariadb-dump --single-transaction -u"$MARIADB_USER" -p"$MARIADB_PASSWORD" "$MARIADB_DATABASE"' </dev/null | gzip > "$f/database.sql.gz"
  # tar exits with 1 when a cache file changes while it is read; only 2 is a real error.
  docker compose exec -T dotnut-wp tar czf - -C /var/www/html wp-content </dev/null > "$f/wp-content.tar.gz" || [ $? -eq 1 ] || die "Backup of the files failed."
  gzip -t "$f/database.sql.gz" "$f/wp-content.tar.gz" || die "The backup is damaged."
  ls -1d backups/2* | head -n -14 | xargs -r rm -rf
  say "Backup saved in $f"
}
cmd_cron() {
  local dir; dir="$(pwd)"
  cat > /etc/cron.d/dotnut <<CRON
*/5 * * * * root cd $dir && docker compose exec -T -u www-data dotnut-wp php wp-cron.php >/dev/null 2>&1
40 3 * * * root cd $dir && ./dotnut.sh backup >> backups/backup.log 2>&1
CRON
  chmod 644 /etc/cron.d/dotnut
  say "Server jobs installed in /etc/cron.d/dotnut"
}

need_docker
case "${1:-}" in
  install) cmd_install "${2:-}" ;;
  domain)  cmd_domain "${2:-}" ;;
  backup)  cmd_backup ;;
  cron)    cmd_cron ;;
  *) sed -n '2,7p' "$0" ;;
esac
