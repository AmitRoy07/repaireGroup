$env:Path="E:\programme\xammpp\php;$env:Path"
$env:PHP_INI_SCAN_DIR='D:\rg-tools'
$env:COMPOSER_HOME='D:\rg-tools\composer'
$env:npm_config_cache='D:\rg-tools\npm'
$env:TEMP=$env:TMP='D:\rg-tools'
Set-Location $PSScriptRoot
php artisan serve --host=127.0.0.1 --port=8000 --no-reload
