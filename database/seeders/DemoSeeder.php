<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\QueryException;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class DemoSeeder extends Seeder
{
    use WithoutModelEvents;

    private const IMAGE_ROOT = 'demo/vendorhub-v1';

    private const LOCK_NAME = 'vendorhub:demo-seed:v1';

    public function run(): void
    {
        $connection = DB::connection();
        if (!app()->environment('local') || getenv('VENDORHUB_DEMO_SEED') !== '1' ||
            $connection->getDriverName() !== 'mysql' || $connection->getDatabaseName() !== 'vendorhub') {
            throw new RuntimeException('Demo seeding requires APP_ENV=local, VENDORHUB_DEMO_SEED=1, and the vendorhub MySQL database.');
        }

        $fixtures = require __DIR__.'/demo/fixtures.php';
        $products = $this->prepareProducts($fixtures);
        $this->checkImages(array_keys($fixtures['catalog']), array_keys($products));

        $adminPassword = $this->readPassword('VENDORHUB_DEMO_ADMIN_PASSWORD', required: true);
        $reviewerPassword = $this->readPassword('VENDORHUB_DEMO_CUSTOMER_PASSWORD', required: false);
        if ($adminPassword === $reviewerPassword) {
            throw new RuntimeException('Use different passwords for the demo administrator and reviewer.');
        }

        // A named lock serializes explicit demo runs even before the first fixture row exists.
        $lock = $connection->selectOne('SELECT GET_LOCK(?, 0) AS acquired', [self::LOCK_NAME], false);
        if ((int) ($lock->acquired ?? 0) !== 1) {
            throw new RuntimeException('Another demo seed run holds the MySQL lock, or the lock is unavailable.');
        }

        try {
            $connection->transaction(function () use ($fixtures, $products, $adminPassword, $reviewerPassword) {
                $this->checkCollisions($fixtures, $products);
                $this->insertFixtures($fixtures, $products, $adminPassword, $reviewerPassword);
            });
        } catch (QueryException) {
            // QueryException can contain bound values. Avoid printing account hashes in the console.
            throw new RuntimeException('The demo database operation failed. Check the schema, permissions, and connection before retrying.');
        } finally {
            $connection->selectOne('SELECT RELEASE_LOCK(?) AS released', [self::LOCK_NAME], false);
        }
    }

    private function prepareProducts(array $fixtures): array
    {
        $products = [];
        $availability = ['in_stock' => 0, 'out_of_stock' => 0, 'inactive' => 0];

        foreach ($fixtures['catalog'] as $categoryKey => $category) {
            $this->checkKey($categoryKey);
            foreach ($category as $key => $row) {
                if ($key === 'name' || $key === 'description') {
                    continue;
                }

                $this->checkKey($key);
                [$name, $description, $cents, $stock, $active] = $row;
                if (isset($products[$key]) || !is_int($cents) || $cents < 1 ||
                    !is_int($stock) || $stock < 0 || !is_bool($active)) {
                    throw new RuntimeException("Invalid or duplicate product fixture: {$key}.");
                }

                $products[$key] = compact('name', 'description', 'cents', 'stock', 'active', 'categoryKey');
                $availability[!$active ? 'inactive' : ($stock === 0 ? 'out_of_stock' : 'in_stock')]++;
            }
        }

        if (count($fixtures['catalog']) !== 6 || count($fixtures['customers']) !== 10 ||
            $availability !== ['in_stock' => 24, 'out_of_stock' => 3, 'inactive' => 3]) {
            throw new RuntimeException('The demo catalog or customer counts do not match the planned dataset.');
        }

        foreach (array_keys($fixtures['customers']) as $customerKey) {
            $this->checkKey($customerKey);
        }

        $remaining = array_map(static fn (array $product) => $product['stock'], $products);
        $statuses = ['pending' => 0, 'confirmed' => 0, 'delivered' => 0, 'cancelled' => 0];
        $previousAge = PHP_INT_MAX;

        foreach ($fixtures['orders'] as [$age, $customer, $status, $items]) {
            if (!is_int($age) || $age < 1 || $age >= $previousAge || !isset($fixtures['customers'][$customer], $statuses[$status]) || $items === []) {
                throw new RuntimeException('Invalid demo order date, customer, status, or empty order.');
            }
            $previousAge = $age;
            $statuses[$status]++;
            $totalCents = 0;

            foreach ($items as $key => $quantity) {
                if (!isset($products[$key]) || !$products[$key]['active'] || !is_int($quantity) || $quantity < 1 || $quantity > 100) {
                    throw new RuntimeException("Invalid demo order item: {$key}.");
                }
                $totalCents += $products[$key]['cents'] * $quantity;
                if ($status !== 'cancelled') {
                    $remaining[$key] += $quantity;
                }
            }
            if ($totalCents > 9_999_999_999) {
                throw new RuntimeException('A demo order exceeds the database total precision.');
            }
        }

        if ($statuses !== ['pending' => 5, 'confirmed' => 6, 'delivered' => 10, 'cancelled' => 4]) {
            throw new RuntimeException('The demo order counts do not match the planned dataset.');
        }

        // Replay from derived opening stock. Cancelled orders release their units before the next order.
        foreach ($fixtures['orders'] as [, , $status, $items]) {
            foreach ($items as $key => $quantity) {
                if ($remaining[$key] < $quantity) {
                    throw new RuntimeException("Insufficient historical stock for demo product: {$key}.");
                }
                $remaining[$key] -= $quantity;
                if ($status === 'cancelled') {
                    $remaining[$key] += $quantity;
                }
            }
        }

        foreach ($products as $key => $product) {
            if ($remaining[$key] !== $product['stock']) {
                throw new RuntimeException("Closing stock does not reconcile for demo product: {$key}.");
            }
        }

        return $products;
    }

    private function checkKey(string $key): void
    {
        if (!preg_match('/\A[a-z0-9]+(?:-[a-z0-9]+)*\z/', $key)) {
            throw new RuntimeException('A demo fixture key is not a valid lowercase slug.');
        }
    }

    private function imagePath(string $group, string $key): string
    {
        return self::IMAGE_ROOT."/{$group}/{$key}.jpg";
    }

    private function checkImages(array $categories, array $products): void
    {
        $disk = Storage::disk('public');
        $invalid = [];
        foreach (['categories' => $categories, 'products' => $products] as $group => $keys) {
            foreach ($keys as $key) {
                $path = $this->imagePath($group, $key);
                if (!$disk->exists($path) || $disk->size($path) > 2_097_152 ||
                    (@getimagesize($disk->path($path))[2] ?? null) !== IMAGETYPE_JPEG) {
                    $invalid[] = $path;
                }
            }
        }

        if ($invalid !== []) {
            throw new RuntimeException("Missing or invalid demo JPEGs on the public disk (2 MiB maximum):\n".implode("\n", $invalid));
        }
    }

    private function readPassword(string $key, bool $required): ?string
    {
        $password = getenv($key);
        if ($password === false && !$required) {
            return null;
        }

        if ($password === false || strlen($password) < 20 || strlen($password) > 72 ||
            trim($password) === '' || str_contains($password, "\0")) {
            throw new RuntimeException("Set {$key} to a strong, unique secret of 20–72 bytes.");
        }

        return $password;
    }

    private function email(string $key): string
    {
        return "vendorhub-v1-{$key}@example.invalid";
    }

    private function slug(string $key): string
    {
        return "demo-v1-{$key}";
    }

    private function checkCollisions(array $fixtures, array $products): void
    {
        $emails = array_map($this->email(...), array_keys($fixtures['customers']));
        $emails[] = $this->email('admin');
        $categorySlugs = array_map($this->slug(...), array_keys($fixtures['catalog']));
        $categoryNames = array_column($fixtures['catalog'], 'name');
        $productSlugs = array_map($this->slug(...), array_keys($products));

        if (User::whereIn('email', $emails)->exists() ||
            Category::whereIn('slug', $categorySlugs)->orWhereIn('name', $categoryNames)->exists() ||
            Product::whereIn('slug', $productSlugs)->exists()) {
            throw new RuntimeException('Demo fixture identifiers already exist. No existing records were changed.');
        }
    }

    private function insertFixtures(array $fixtures, array $products, string $adminPassword, ?string $reviewerPassword): void
    {
        User::create([
            'name' => 'VendorHub Demo Administrator',
            'email' => $this->email('admin'),
            'role' => 'admin',
            'password' => $adminPassword,
        ]);

        $users = [];
        foreach ($fixtures['customers'] as $key => $name) {
            $users[$key] = User::create([
                'name' => $name,
                'email' => $this->email($key),
                'role' => 'user',
                'password' => ($key === 'avery' ? $reviewerPassword : null) ?? Str::random(48),
            ]);
        }

        $categories = [];
        foreach ($fixtures['catalog'] as $key => $category) {
            $categories[$key] = Category::create([
                'name' => $category['name'],
                'description' => $category['description'],
                'slug' => $this->slug($key),
                'is_active' => true,
                'image' => $this->imagePath('categories', $key),
            ]);
        }

        $models = [];
        foreach ($products as $key => $product) {
            $models[$key] = Product::create([
                'name' => $product['name'],
                'description' => $product['description'],
                'slug' => $this->slug($key),
                'price' => $this->decimal($product['cents']),
                'stock' => $product['stock'],
                'is_active' => $product['active'],
                'category_id' => $categories[$product['categoryKey']]->id,
                'image' => $this->imagePath('products', $key),
            ]);
        }

        $today = now();
        foreach ($fixtures['orders'] as [$age, $customer, $status, $items]) {
            $placedAt = $today->copy()->subDays($age);
            $total = 0;
            foreach ($items as $key => $quantity) {
                $total += $products[$key]['cents'] * $quantity;
            }

            $order = new Order([
                'user_id' => $users[$customer]->id,
                'status' => $status,
                'total' => $this->decimal($total),
            ]);
            $order->created_at = $placedAt;
            $order->updated_at = match ($status) {
                'confirmed', 'cancelled' => $placedAt->copy()->addHours(4),
                'delivered' => $placedAt->copy()->addDay(),
                default => $placedAt,
            };
            $order->save();

            foreach ($items as $key => $quantity) {
                $item = $order->items()->make([
                    'product_id' => $models[$key]->id,
                    'product_name' => $products[$key]['name'],
                    'price' => $this->decimal($products[$key]['cents']),
                    'quantity' => $quantity,
                ]);
                $item->created_at = $placedAt;
                $item->updated_at = $placedAt;
                $item->save();
            }
        }
    }

    private function decimal(int $cents): string
    {
        return sprintf('%d.%02d', intdiv($cents, 100), $cents % 100);
    }
}
