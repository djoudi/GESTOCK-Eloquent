#!/usr/bin/env bash
set -euo pipefail
ROOT=$(cd "$(dirname "$0")" && pwd)
TARGET=${1:-gestock-relations}
[[ ! -e "$TARGET" ]] || { echo 'Target already exists'; exit 1; }
composer create-project laravel/laravel "$TARGET" '^13.0'
cp -R "$ROOT/overlay/." "$TARGET/"
cd "$TARGET"
php artisan migrate --seed
php artisan test --filter=RelationshipsTest

