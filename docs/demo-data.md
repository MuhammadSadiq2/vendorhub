# VendorHub demo data

The explicit `DemoSeeder` creates six active electronics categories, 30 products, ten fictional customers, one administrator, and 25 historical orders. The products include 24 active in-stock items, three active out-of-stock items, and three inactive items. Orders include five pending, six confirmed, ten delivered, and four cancelled.

## Prepare the local development database

1. Use the existing local MySQL database `vendorhub`. Run the reset only after approval. `migrate:fresh` drops all tables and records in that database before recreating the schema. Stop the local app and its queue workers first.
2. Verify that the 36 source JPEGs are staged in `storage/app/public/demo/vendorhub-v1/`. On another checkout, copy them using the [image manifest](../database/seeders/demo/images/README.md) and stop on file conflicts. Use the existing `public/storage` junction, or run `php artisan storage:link` if the link is absent.
3. Open a fresh PowerShell session at the project root. The commands set process-scoped connection values. Use the port of your local MySQL instance. The verification stops if Laravel configuration is cached or MySQL reports a different schema.
4. Use distinct, high-entropy passwords of 20–72 bytes for demo logins. The prompts conceal input and the seeding block clears the secrets afterward. Press Enter to skip the reviewer password. Keep admin access private and use a local mail sink or log for subsequent browser actions.

```powershell
$env:APP_ENV = 'local'
$env:DB_CONNECTION = 'mysql'
$env:DB_URL = '(null)'
$env:DB_SOCKET = '(null)'
$env:DB_HOST = '127.0.0.1'
$env:DB_PORT = '3306'
$env:DB_DATABASE = 'vendorhub'
$env:DB_USERNAME = Read-Host 'Local MySQL username'
$env:DB_PASSWORD = [Net.NetworkCredential]::new('', (Read-Host 'Local MySQL password' -AsSecureString)).Password
$env:MAIL_MAILER = 'log'

# Verify the connected schema before running any migrations.
@'
<?php
try {
    require 'vendor/autoload.php';
    $app = require 'bootstrap/app.php';
    if ($app->configurationIsCached()) {
        throw new RuntimeException('Laravel configuration is cached.');
    }
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    $db = Illuminate\Support\Facades\DB::connection('mysql');
    if (!$app->environment('local') || config('database.default') !== 'mysql' ||
        $db->getDriverName() !== 'mysql' || $db->getConfig('host') !== '127.0.0.1' ||
        $db->getDatabaseName() !== 'vendorhub' ||
        $db->getPdo()->query('SELECT DATABASE()')->fetchColumn() !== 'vendorhub') {
        throw new RuntimeException('Unexpected database target.');
    }
    echo "Verified local MySQL schema vendorhub\n";
} catch (Throwable $error) {
    fwrite(STDERR, "Database verification failed. Check the Laravel config cache and local MySQL connection.\n");
    exit(1);
}
'@ | php
if ($LASTEXITCODE -ne 0) { throw 'Demo database verification failed.' }

if ((Read-Host 'Type RESET vendorhub to drop all local vendorhub tables') -cne 'RESET vendorhub') {
    throw 'Stopped before the database reset.'
}
php artisan migrate:fresh --database=mysql
if ($LASTEXITCODE -ne 0) { throw 'Local database reset failed.' }

try {
    $env:VENDORHUB_DEMO_SEED = '1'
    $env:VENDORHUB_DEMO_ADMIN_PASSWORD = (New-Object System.Net.NetworkCredential('', (Read-Host 'Private demo administrator password' -AsSecureString))).Password
    $demoCustomerSecret = Read-Host 'Optional reviewer password (Enter to skip)' -AsSecureString
    if ($demoCustomerSecret.Length -gt 0) {
        $env:VENDORHUB_DEMO_CUSTOMER_PASSWORD = (New-Object System.Net.NetworkCredential('', $demoCustomerSecret)).Password
    } else {
        Remove-Item Env:VENDORHUB_DEMO_CUSTOMER_PASSWORD -ErrorAction SilentlyContinue
    }
    php artisan db:seed --class=DemoSeeder
    if ($LASTEXITCODE -ne 0) { throw 'Demo seeding stopped. Review the message above.' }
} finally {
    Remove-Item Env:VENDORHUB_DEMO_SEED,Env:VENDORHUB_DEMO_ADMIN_PASSWORD,Env:VENDORHUB_DEMO_CUSTOMER_PASSWORD -ErrorAction SilentlyContinue
    Remove-Variable demoCustomerSecret -ErrorAction SilentlyContinue
}
```

Use the same demo database settings when launching the private application. Close the PowerShell session when finished to discard its database credentials. The administrator email is `vendorhub-v1-admin@example.invalid`. The optional reviewer email is `vendorhub-v1-avery@example.invalid`. Without a supplied reviewer password all customers receive independent random passwords. Laravel stores password hashes. Keep the administrator credentials private and out of screenshots, documentation, and source control.

## Verify after a successful run

- Verify the dataset counts above. Check that all six category images and 30 product images load from `/storage/demo/vendorhub-v1/`.
- Check that order totals equal the quantity-weighted line item snapshots. Historical sales and pending orders are already reflected in closing stock. Cancelling Avery’s pending order should restore one unit each of the laptop stand and USB-C hub.
- Confirm that calling the seeder again with the same prerequisites reports a collision and leaves row counts, stock, and account passwords unchanged.
- Fixture creation suppresses model events and bypasses checkout, registration, and explicit event dispatch. Order confirmation timestamps remain empty. Real actions taken afterward still use normal application behavior.

## Collision and recovery limits

The seeder requires the local environment, explicit opt-in, and a MySQL connection configured for `vendorhub`. A MySQL named lock serializes concurrent seeder invocations on the same server. Checks for reserved emails, category names and slugs, and product slugs run before the insert transaction makes changes. Keep the application stopped during seeding so normal application writes cannot race those checks.

Any collision stops the entire run. Existing rows and image files are preserved, including partial datasets left after manual edits. Orders have no demo identifier, so deleting or changing every reserved identifier defeats collision detection for leftover rows. The seeder does not reset, repair, or synchronize the dataset. Use a separately provisioned empty environment for another clean load. Staged images remain available after a failed run because seeding only reads them.
