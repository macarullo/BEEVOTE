#!/bin/sh
# ============================================================================
# BeeVote SSL Certificate Setup Script
# ============================================================================
# Run this script on the production server to generate SSL certificates.
#
# Usage:
#   Option 1 — Self-signed (for testing):
#     ./scripts/init-ssl.sh self-signed
#
#   Option 2 — Let's Encrypt (for production):
#     ./scripts/init-ssl.sh letsencrypt yourdomain.com admin@yourdomain.com
# ============================================================================

set -e

MODE=${1:-"self-signed"}
DOMAIN=${2:-"localhost"}
EMAIL=${3:-"admin@example.com"}

SSL_DIR="./docker/nginx/ssl"
mkdir -p "$SSL_DIR"

case "$MODE" in
  self-signed)
    echo "============================================"
    echo "  Generating self-signed SSL certificate"
    echo "  (for development/testing only)"
    echo "============================================"
    
    openssl req -x509 -nodes -days 365 \
      -newkey rsa:2048 \
      -keyout "$SSL_DIR/privkey.pem" \
      -out "$SSL_DIR/fullchain.pem" \
      -subj "/C=PH/ST=CamSur/L=Naga/O=CSPC/OU=BeeVote/CN=$DOMAIN"
    
    echo ""
    echo "✅ Self-signed certificate created at:"
    echo "   $SSL_DIR/fullchain.pem"
    echo "   $SSL_DIR/privkey.pem"
    echo ""
    echo "⚠️  Browsers will show a security warning."
    echo "   For production, use: ./scripts/init-ssl.sh letsencrypt yourdomain.com"
    ;;

  letsencrypt)
    if [ "$DOMAIN" = "localhost" ]; then
      echo "❌ Cannot use Let's Encrypt with localhost."
      echo "   Usage: ./scripts/init-ssl.sh letsencrypt yourdomain.com admin@yourdomain.com"
      exit 1
    fi

    echo "============================================"
    echo "  Requesting Let's Encrypt certificate"
    echo "  Domain: $DOMAIN"
    echo "  Email:  $EMAIL"
    echo "============================================"
    
    # Start nginx temporarily for the ACME challenge
    docker compose up -d nginx
    sleep 5

    # Request the certificate
    docker compose run --rm certbot certonly \
      --webroot \
      --webroot-path=/var/www/certbot \
      -d "$DOMAIN" \
      --email "$EMAIL" \
      --agree-tos \
      --no-eff-email

    # Copy certs to the nginx ssl volume
    echo ""
    echo "✅ Let's Encrypt certificate issued for $DOMAIN"
    echo "   Certbot will auto-renew every 12 hours."
    echo ""
    echo "Restarting nginx to apply..."
    docker compose restart nginx
    ;;

  *)
    echo "Usage: ./scripts/init-ssl.sh [self-signed|letsencrypt] [domain] [email]"
    exit 1
    ;;
esac

echo ""
echo "Done. Run 'docker compose up -d' to start the full stack."
