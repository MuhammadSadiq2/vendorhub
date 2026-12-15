# VendorHub

VendorHub is a Laravel e-commerce application with a public storefront, a customer account area, an administrator dashboard, and a REST API. Its backend handles stock reservation, order history, access control, and queued order confirmations.

## Screenshots

![VendorHub storefront homepage with catalog search and six product categories](docs/screenshots/storefront.webp)

![VendorHub admin dashboard showing product, category, pending order, and customer counts](docs/screenshots/admin-dashboard.webp)

- [Product catalog with search and category filters](docs/screenshots/product-catalog.webp)
- [Mechanical keyboard product details](docs/screenshots/product-details.webp)
- [Shopping cart with two products and an order summary](docs/screenshots/shopping-cart.webp)
- [Admin order management with demo orders and fulfillment statuses](docs/screenshots/order-management.webp)

## Key features

- **Storefront** — Browse active categories, search and filter the product catalog, and view product details. The homepage shows active categories and recent in-stock products.
- **Accounts and cart** — Guests can build a session-based cart. Checkout requires sign-in. Customers can manage their profile, reset their password, and view their order history.
- **Administration** — Manage products and categories, list, edit, and delete existing users, and process orders. The dashboard displays product, category, pending order, and customer counts.
- **Order lifecycle** — Checkout reserves stock and creates a pending order. Administrators can confirm and then mark it delivered. The order owner can cancel while it is pending to release the reserved stock.
- **API and notifications** — Public catalog endpoints, Sanctum token authentication, admin product writes, notification management, and an order confirmation resend endpoint. New orders create database notifications for administrators and queue an email confirmation for the customer.

## Technology stack

| Area | Technology |
| --- | --- |
| Backend | PHP 8.2+, Laravel 12, Eloquent, MySQL |
| Authentication | Laravel Breeze scaffolding for web sessions, Laravel Sanctum for API tokens |
| Frontend | Blade, Tailwind CSS 3, Alpine.js 3, Vite 7 |
| Testing | PHPUnit 11, SQLite in-memory database |

## Backend architecture

- **Catalog visibility** — The [Product model](app/Models/Product.php) defines an available product as active and either uncategorized or assigned to an active category. Stock is checked separately, so an active sold-out product can remain visible while purchase is disabled. Guests and customers see active categories. Administrators can inspect inactive records through management views.
- **Transactional checkout** — The [order controller](app/Http/Controllers/OrderController.php) reads the session cart, locks product rows, and rechecks availability and quantity before writing the order and decrementing stock. Order items snapshot product names and unit prices, so later catalog changes do not rewrite order history. The transaction persists the items, stock updates, and total together. The order event is dispatched after the transaction succeeds.
- **Order transitions** — The [order policy](app/Policies/OrderPolicy.php) restricts access to the owner and administrators. Cancellation locks the order and affected products before restoring stock for products that still exist. Admin status changes lock the order and authorize the transition against its current state.
- **Shared product writes** — The web and API controllers use [ProductService](app/Services/ProductService.php) for product persistence and image handling. It attempts to remove newly uploaded files after failed writes and removes replaced images after a successful update. Product and category cleanup preserve their shared default images.

## Security and reliability

- Web forms use CSRF protection and server-side validation. Middleware and model policies enforce roles and ownership on the server.
- Public API responses include a stock indicator. Exact stock and activity fields are reserved for administrators.
- API sign-in, registration, and confirmation resends are rate limited. API logout revokes the current token. Token expiration is configurable.
- The confirmation job uses uniqueness and overlap controls and records when a confirmation has been sent. A resend is an explicit request available to the order owner or an administrator.

## REST API

Send `Accept: application/json`. For authenticated endpoints, send the token returned by login or registration in `Authorization: Bearer <token>`. The public product endpoints also accept an optional token to identify administrators.

| Method and path | Access | Purpose |
| --- | --- | --- |
| `GET /api/products` | Public | List products, paginated |
| `GET /api/products/{product}` | Public | View a product allowed by the catalog policy |
| `POST /api/products` | Admin | Create a product |
| `PUT /api/products/{product}` | Admin | Update a product |
| `DELETE /api/products/{product}` | Admin | Delete a product |
| `POST /api/register` | Public, rate limited | Create a customer account and issue a token |
| `POST /api/login` | Public, rate limited | Validate credentials and issue a token |
| `GET /api/user` | Authenticated | Return the current user |
| `POST /api/logout` | Authenticated | Revoke the current token |
| `GET /api/notifications` | Authenticated | List the current user's notifications |
| `PATCH /api/notifications/{id}/read` | Authenticated | Mark one owned notification as read |
| `PATCH /api/notifications/read-all` | Authenticated | Mark all of the current user's notifications as read |
| `POST /api/orders/{order}/resend-conf-mail` | Order owner or admin, rate limited | Queue another confirmation email |

Checkout and order management use web routes. See [API routes](routes/api.php) and [web routes](routes/web.php) for the complete route definitions.

## Local installation

Use PHP 8.2+ with PDO MySQL, Composer 2, MySQL, and Node.js with npm. The locked Vite release requires Node.js `^20.19.0 || >=22.12.0`. Enable PDO SQLite to run the test suite. Run commands from the repository root.

1. Install dependencies from the lock files.

   ```sh
   composer install
   npm ci
   ```

2. For a new checkout, copy `.env.example` to `.env` if the file is absent. Run `php artisan key:generate` only for a new environment without an application key.
3. Create a dedicated local MySQL database, configure the connection as described below, and confirm it points to the intended database before running migrations.

   ```sh
   php artisan migrate
   php artisan storage:link
   ```

   Run the storage command only if `public/storage` is absent.

4. Run `php artisan serve` and `npm run dev` in separate terminals. Open the URL printed by Artisan.

### Environment configuration

Keep `.env` and credentials private. The project template uses MySQL, database-backed sessions, cache and queues, and log-based mail delivery.

| Settings | What to configure |
| --- | --- |
| `APP_ENV`, `APP_DEBUG`, `APP_URL`, `APP_KEY` | Use the appropriate environment and base URL. Keep the generated key private and stable. |
| `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | Set the local MySQL connection. Check for an inherited `DB_URL` that could override it. |
| `SESSION_DRIVER`, `CACHE_STORE`, `QUEUE_CONNECTION` | The database defaults use tables created by the included migrations. |
| `MAIL_MAILER`, `MAIL_*` | Use the log mailer locally or configure a mail transport and sender for delivery. |
| `SANCTUM_TOKEN_EXPIRATION` | Token lifetime in minutes. The example sets it to 10,080 minutes (seven days). |

### Optional demo data

See the [demo data guide](docs/demo-data.md) for the explicit seeder, local images, and private credentials. The demo workflow targets the local MySQL `vendorhub` schema. Its reset command drops existing data and is only appropriate for a disposable local database. Regular installation uses the migrations above and requires no seeding.

## Queue worker and scheduler

With the default database queue, run a worker in a separate terminal to process order confirmation emails.

```sh
php artisan queue:work
```

Run `php artisan schedule:work` locally if you need to exercise scheduled tasks. In production, invoke `php artisan schedule:run` every minute and supervise the queue worker. The scheduler prunes expired Sanctum tokens daily.

## Automated testing

```sh
php artisan test
```

**Verified regression baseline:** 147 tests passed, with 547 assertions. Coverage includes account flows, product and category management, checkout and stock restoration, order status changes, queued confirmation jobs, and API authorization.

The [PHPUnit configuration](phpunit.xml) selects SQLite `:memory:`. Before running the suite, make sure Laravel configuration is uncached and inherited database variables do not override the test connection. Tests that refresh the database must run against the isolated SQLite connection.

## Production build

```sh
npm ci
npm run build
```

Deploy the generated `public/build` directory, including `manifest.json`. Keep `public/hot` out of the release so Laravel loads the production bundle.

## Known limitations and deployment requirements

- The current checkout tracks orders and inventory. Online payments, shipping integration, and account email verification are outside the implemented feature set. Notification read actions and confirmation resends are available through the API.
- Point the web server at `public/`, serve over HTTPS, set `APP_ENV=production` and `APP_DEBUG=false`, and enable secure session cookies with `SESSION_SECURE_COOKIE=true`. Supply a stable `APP_KEY` through private deployment configuration.
- Configure a production MySQL database and apply the existing migrations as part of deployment. Persist and back up `storage/app/public` for uploaded images, link it to `public/storage`, and make `storage/` and `bootstrap/cache/` writable by the application.
- Configure mail delivery for password resets and order confirmations, keep the queue worker and scheduler running, and route application logs to a protected destination. Keep demo seeding and demo administrator credentials out of public deployments.
