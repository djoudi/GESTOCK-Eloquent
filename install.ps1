param([string]$Target='gestock-relations')
$ErrorActionPreference='Stop'
if(Test-Path $Target){throw 'Target already exists'}
composer create-project laravel/laravel $Target '^13.0'
if($LASTEXITCODE -ne 0){throw 'Composer failed'}
Copy-Item "$PSScriptRoot/overlay/*" $Target -Recurse -Force
Push-Location $Target
try { php artisan migrate --seed; if($LASTEXITCODE -ne 0){throw 'Migration failed'}; php artisan test --filter=RelationshipsTest; if($LASTEXITCODE -ne 0){throw 'Tests failed'} } finally { Pop-Location }

