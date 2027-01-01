#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname "${BASH_SOURCE[0]}")/.."

echo '==> Toolchain check'
php --version
node --version
npm --version
composer --version

echo '==> Project dependencies'
composer install --no-interaction
npm ci

echo '==> Done'
