#!/usr/bin/env bash
set -euo pipefail

# Daily MySQL 8 backup with 30-day retention (NFR-11)
BACKUP_DIR="/var/backups/psikonusa"
TIMESTAMP=$(date +"%Y%m%d_%H%M%S")
DB_NAME="${DB_DATABASE:-psikonusa}"
DB_USER="${DB_USERNAME:-psikonusa_user}"
DB_PASS="${DB_PASSWORD:-}"

mkdir -p "$BACKUP_DIR"
mysqldump -u"$DB_USER" -p"$DB_PASS" --single-transaction --routines --triggers "$DB_NAME" | gzip > "$BACKUP_DIR/${DB_NAME}_${TIMESTAMP}.sql.gz"
find "$BACKUP_DIR" -name "*.sql.gz" -type f -mtime +30 -delete

echo "Backup saved: $BACKUP_DIR/${DB_NAME}_${TIMESTAMP}.sql.gz"
