#!/bin/sh
set -eu
src='https://raw.githubusercontent.com/alyaboolata-byte/pwaclaud/main/deploy/dragonmoney-prilozhenie-20261215.php.gz.b64'
curl -fsSL "$src" | base64 -d | gzip -d > /tmp/dm-new.php
php -l /tmp/dm-new.php
mkdir -p /root/dm-backups
cp /var/www/dragonmoney-prilozhenie.cfd/index.php "/root/dm-backups/index.php.before.$(date -u +%Y%m%dT%H%M%SZ)"
install -m 0644 /tmp/dm-new.php /var/www/dragonmoney-prilozhenie.cfd/index.php
grep -q short-answer /var/www/dragonmoney-prilozhenie.cfd/index.php
echo DEPLOY_PASS
