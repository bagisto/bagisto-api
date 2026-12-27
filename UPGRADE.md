# Upgrading to Bagisto API 3.0

This guide moves a store from the 2.4 line of `bagisto/bagisto-api` (up to `v2.4.4`) to the 3.0 line. Everything below was checked against the code difference between `v2.4.4` and this release.

## Supported Bagisto versions

This release supports **Bagisto v2.5.0, v2.5.1, v2.5.2 and v2.5.3**. Coming from 2.4, upgrade Bagisto to one of these versions first, then follow the numbered sections below.

The API has the same operations and fields on all four versions. These behaviours follow the Bagisto version underneath:

| Behaviour | v2.5.0 | v2.5.1 | v2.5.2 | v2.5.3 |
|---|---|---|---|---|
| Buy now | Replaces the basket | Separate cart | Separate cart | Separate cart |
| `storeConfig.addressAllowedCountries` | `[]` | `[]` | Channel's list | Channel's list |
| Purchased download limit counts | The order's invoiced quantity | The order item's | The order item's | The order item's |
| Image search uploads are stored in | `product-search/` | Dated folders in `search-images/` | Dated folders in `search-images/` | Dated folders in `search-images/` |

**Buy now on v2.5.0 cannot work as it does on later versions.** Bagisto v2.5.0 has no separate buy-now cart. The API deactivates the shopper's basket and puts the product in a new cart, so the basket is not kept for later. A guest receives a new `cartToken` in the response and has to use it from then on. On v2.5.1 and later the basket stays active, a guest receives a second `cartToken` for the buy-now checkout, and the original token still opens the basket.

On v2.5.3 the order note that Bagisto adds to orders is not part of the API. Bagisto v2.5.3 also places Razorpay orders from a webhook; API payment confirmation takes the same lock, so a payment places one order.

On every version, a product attribute with the code `family` is left out of the product's serialized attributes.

On every version, the storefront and admin APIs answer `422` when an address's street lines taken together, or its name, company, email, city, state, country, postcode or phone, are longer than 255 characters. Bagisto v2.5.0's own admin panel does not check these lengths, so on v2.5.0 the admin API is stricter than the panel.

The admin configuration schema endpoints (`/api/admin/configuration`, `/api/admin/configuration/slugs` and `/api/admin/configuration/menu`) report the configuration tree of the installed Bagisto, so their slugs, fields and menu entries differ between versions. A slug that only a newer version has answers `404` on an older one: `about.system_health` does so on v2.5.0 and v2.5.1. Read the slugs from the store you are connected to instead of hard-coding them.

## Status codes for missing and foreign access

This release changes how the storefront and admin APIs refuse a request. A client that reacts to `403` for a missing token, or to `404` for another customer's record, needs to be updated.

| The request | Status |
|---|---|
| Has no token, an unknown, expired or spent one, or no signed-in customer or admin where one is needed | `401` |
| Is signed in, and asks for a record that belongs to another customer or admin | `403` |
| Asks for a record that does not exist or has no owner, or carries only a guest cart token and asks for a record that token does not hold | `404` |

GraphQL answers `200` with an `errors` entry, as before. A request for another account's record now carries the message `You are not authorized to access this resource.` instead of a not-found message.

### A guest cart token is answered `404`, not `403`

This is deliberate. Anyone can obtain a guest cart token, so answering `403` to one would tell them which order and cart ids exist, one request at a time. Only a signed-in customer or admin is told that a record belongs to someone else.

### Adding to a cart with an unknown or spent guest token

`POST /api/shop/cart/items` and the `addItemCart` mutation now answer `401` when the guest token is unknown or spent, for example after its order was placed. Until now they created a new cart and returned a new `cartToken` without reporting anything, so a storefront that kept an old token carried on working.

Treat a `401` on a guest cart call as the end of that cart: discard the stored token, create a cart with `POST /api/shop/cart` or the `createCart` mutation, save its `cartToken`, and repeat the request.

### What changed

| Request | Before | Now |
|---|---|---|
| Orders, invoices, shipments, returns, reviews, wishlist, compare, purchased downloads, GDPR requests and withdrawals without a signed-in customer | `403` | `401` |
| `GET /api/shop/cart/shipping-methods` and `GET /api/shop/cart/payment-methods` without a token | `404` | `401` |
| A cart or checkout call with an unknown or spent guest token | `404` | `401` |
| Another customer's order, invoice, shipment, return, review, wishlist or compare item, download, GDPR request, withdrawal, session or payment reference | `404` | `403` |
| Another admin's API token or session, without the permission to manage it | `404` | `403` |
| A saved address that does not exist | `403` | `404` |
| An item of another customer's cart, named by a signed-in customer | `400` or ignored | `403` |
| A return for another customer's order | `400` | `403` |
| A Stripe payment confirmation for another customer's cart | `422` | `403` |
| Updating a profile other than your own | `401` | `403` |

The purchased download route adds `forbidden` to the values of `error`.

Two requests answer `403` although no other account is known to own the record, as they did before: a signed-in customer deleting a guest's review, and adding a product to a cart with a customisable-option file token that belongs to another shopper.

**The numbered sections below (1–9) cover the upgrade to Bagisto API v3.0.0.**

## 1. Before you start

- Upgrade Bagisto itself to **v2.5.0, v2.5.1, v2.5.2 or v2.5.3** first and run its migrations (`php artisan migrate`). See [Supported Bagisto versions](#supported-bagisto-versions).
- If you changed the published `config/api-platform.php`, keep a copy of it. The install command in step 3 writes a fresh one.

## 2. Update the package

```bash
composer require bagisto/bagisto-api:3.0.0-beta2
```

v3.0.0 is in beta. Composer installs a beta only when its version is named, as above.

The package now declares `php: ^8.4` and `illuminate/support: ^13.0`, as Bagisto 2.5 does. Its API Platform and Symfony requirements are the same as in 2.4.4, so Composer installs them for you. If you upgrade Bagisto core in the same Composer run, add `-W` so Composer can move the shared dependencies.

## 3. Run the installer

```bash
php artisan bagisto-api-platform:install
```

You can run it on a store that already has the API. On an existing install it does the following:

- Re-publishes the package assets and writes a fresh `config/api-platform.php`.
- Leaves the service provider to Composer package discovery, and adds it to `bootstrap/providers.php` only when discovery does not register it.
- Re-applies the API Platform wiring in `bootstrap/app.php` when a Bagisto upgrade replaced that file. The root `composer.json` is no longer edited: the package's own `composer.json` now turns off the package discovery of `api-platform/laravel`.
- Runs `migrate`. It creates the `admin_api_sessions`, `admin_api_refresh_tokens`, `admin_api_tokens` and `admin_api_two_factor_challenges` tables, adds `token_kind` and `channel` to `admin_api_audits` (existing rows that carry a token get `token_kind = integration`), and **drops `admin_personal_access_tokens`**, the Integration token table (see [Admin API authentication](#admin-api-authentication)).
- Creates the ES256 key pair that signs admin access tokens and API tokens (`php artisan bagisto-api:jwt-keys`), unless one exists or the keys come from the environment, and prints the admin login endpoint and the *Settings → API Tokens* screen.
- The same `migrate` adds `buy_now_cart_id` to `customer_api_sessions` and `basket_id` to `guest_cart_tokens`, which keep a buy-now checkout separate from the shopper's basket. Rolling that migration back removes both columns without deleting carts or sessions.
- Keeps an existing storefront key and the `STOREFRONT_*` values in `.env`.
- Clears the caches at the end and caches the configuration and routes again (`php artisan optimize`). After a later `.env` change, run `php artisan optimize` again.

No cache command is needed afterwards, and uploaded files stay in the folders 2.4.4 used. A store served by more than one server needs the same JWT keys on every node; see [Signing keys](#signing-keys).

## 4. Breaking changes

### Admin API permissions

In 2.4.4 most admin **read** endpoints only checked that a token was valid. They now need the same ACL key as the matching admin screen. Review every custom role: a request may do exactly what the admin's role allows, and tokens carry no permissions of their own.

| Endpoint | Key now required |
|---|---|
| Any other admin list or read endpoint | The key of the matching admin screen, for example `catalog.products`, `customers.customers`, `marketing.promotions.cart_rules`, `settings.channels`, `reporting.sales`, `dashboard` |
| Order detail, order comments | `sales.orders.view` |
| Invoice list, detail, PDF and export, and the duplicate invoice email | `sales.invoices.view` |
| Shipment list, detail and export | `sales.shipments.view` |
| Refund list, detail and export | `sales.refunds.view` |
| Transaction list, detail and export, and recording a payment | `sales.transactions.view` |
| Invoice mass status update | `sales.invoices.update` (was `sales.invoices.view`) |
| Bookings | `sales.bookings` (was `sales.bookings.view`) |
| GDPR requests | `customers.gdpr_requests` (was `customers.gdpr_requests.view`) |
| Import stats and import download | `settings.data_transfer.imports.import` |

Granting follows the core admin panel:

- A role can only be created or changed with permissions the calling admin holds. Only an all-access admin can create or edit an all-access role.
- An admin user can only be given a role whose permissions the caller holds. A caller cannot edit or delete an admin whose role is wider than their own.
- An API token can only be created for another admin with `settings.api.tokens.manage_others`, and only when every permission of that admin's role is also held by the creator.
- An admin whose role lacks the permission for an order action (cancel, invoice, ship, refund, reorder) gets `403` before any order-state rule is checked, instead of `422`.
- A resource missing from the admin permission map is refused with `403` instead of being open to any signed-in admin.

### Admin API authentication

**Integration tokens stop working at upgrade.** The `<id>|<secret>` tokens from *Settings → Integration* are removed with their screens, permission types (`all`, `custom`, `same_as_web`), per-token abilities, IP allowlist, notification emails and revoke links, and the migration drops their table. Only their hash was stored and they had no domain, so they cannot be converted. Every client has to move to one of the two new credentials before or right after the upgrade:

| Client | Before | After |
|---|---|---|
| An app a person signs in to (web, mobile, POS) | an Integration token pasted into the app | `POST /api/admin/auth/login` with the admin's email and password; send `accessToken` as the Bearer, renew it with `POST /api/admin/auth/refresh`, and log in again on `refresh_token_invalid` |
| A server integration (ERP, PIM, warehouse) | an Integration token | a new **API token** from *Settings → API Tokens* (or `php artisan bagisto-api:api-token:create`), bound to the domain the integration calls from |

Steps for each server integration:

1. Create, or pick, an admin user with a role that holds only what the integration needs. The token's permissions are that role's, read on every request.
2. Create an API token for that admin with the integration's domain. In the default `dns` binding mode the integration must call from an address the domain resolves to; restrict the trusted proxies at the edge so the client address cannot be forged with `X-Forwarded-For`. The `origin` mode (*Configuration → API → Admin Authentication*) checks the `Origin` or `Referer` host instead.
3. Replace the old token in the integration's secret store. On `401` with `api_token_expired` or `api_token_revoked`, create a new token.

The login, refresh and two-factor flow, the API token domain binding and the client implementation notes are explained step by step in [`docs/authentication.md`](docs/authentication.md).

Other changes clients notice:

- The guard answers with a code in the REST `error` field and in GraphQL `extensions.code`: `access_token_expired`, `unauthenticated`, `refresh_token_invalid`, `api_token_expired`, `api_token_revoked`, `api_token_domain_mismatch`. Logout, the sessions list and `PUT /api/admin/account` need a login session and refuse an API token with `403` and `access_token_required`.
- Rate limits apply per admin for login sessions and per API token, from *Configuration → API → Admin Authentication*; the per-token limits of Integration tokens are gone.
- `GET /api/admin/account` and `adminAccount` also return `tokenKind`, `tokenId` and `tokenExpiresAt`.
- The audit history moved from *Settings → Integration → History* to *Settings → API Audit*. Roles that held `integration.history` or `integration.history.delete` need `settings.api.audit` and `settings.api.audit.delete`; roles that managed Integration tokens need `settings.api.tokens` and its children, and `settings.api.sessions` to see and revoke login sessions. The table under [Admin panel menu and permission keys](#admin-panel-menu-and-permission-keys) lists every key.
- The Postman environment replaces `adminToken` with `adminEmail`, `adminPassword`, `adminAccessToken`, `adminRefreshToken`, `adminAccessTokenExpiresAt` and `adminApiToken`; import it again.

### Admin panel menu and permission keys

The *Integration* menu of 2.4 is gone, and the package's screens sit under *Settings → API*. A role stores its permissions by key, and a package that adds a menu item or a permission below one of the old keys has to move it to the new one. No key is converted by the migration: grant the new keys to every custom role that held an old one.

| 2.4.4 key | Nearest 3.0 key | Kind |
|---|---|---|
| `integration` | `settings.api` | Menu and permission group |
| `integration.tokens` (menu), `integration.view` | `settings.api.tokens` | Menu and permission |
| `integration.create`, `integration.edit`, `integration.generate`, `integration.regenerate` | `settings.api.tokens.create` | Permission; it also covers renaming a token |
| `integration.delete` | `settings.api.tokens.delete` | Permission |
| None | `settings.api.tokens.manage_others` | Permission |
| None | `settings.api.sessions`, `settings.api.sessions.delete` | Menu and permissions |
| `integration.history`, `integration.history.view` | `settings.api.audit` | Menu and permission |
| `integration.history.delete` | `settings.api.audit.delete` | Permission |
| None | `customers.api_sessions`, `customers.api_sessions.delete` | Menu and permissions under *Customers* |

The route names moved with them, from `admin.integration.*` to `admin.settings.api_tokens.*`, `admin.settings.api_sessions.*`, `admin.settings.api_audit.*` and `admin.customers.api_sessions.*`. The keys under *Settings → API* are dotted at every level (`settings.api.tokens`), while the route names and the customer keys keep an underscore (`api_tokens`, `customers.api_sessions`), so do not derive one from the other.

### Signing keys

Access tokens and API tokens are ES256-signed JWTs. The installer creates the key pair under `storage/app/private/bagisto-api/jwt/` (private key `0600`). That directory is per server: on several servers, or a container image rebuilt on deploy, provide the keys through the environment instead, the same on every node:

```dotenv
BAGISTO_API_JWT_PRIVATE_KEY="-----BEGIN EC PRIVATE KEY-----\n...\n-----END EC PRIVATE KEY-----"
BAGISTO_API_JWT_PUBLIC_KEY="-----BEGIN PUBLIC KEY-----\n...\n-----END PUBLIC KEY-----"
```

Both accept PEM or base64-encoded PEM, and the key must be on the P-256 curve. If the keys are lost, every access token and API token stops verifying: apps log in again and every API token has to be created again. To rotate stored keys, run `php artisan bagisto-api:jwt-keys --rotate`; issued tokens keep working, and API tokens signed by the old key are listed. `--reissue-api-tokens` signs them again and prints each new token once, for the integrations to switch to. With environment keys, set the new pair and move the old public key into `BAGISTO_API_JWT_PREVIOUS_PUBLIC_KEYS` (a JSON object of key id to PEM).

### Admin dashboard and reports

These `?type=` values were removed: dashboard `total-visitors`, customer report `customers-traffic` and product report `products-with-most-visits`. Core has no method behind them, so they always returned 500. They now answer with the invalid-type error.

### Storefront authentication and cart

- A customer is identified by the access token from login only (see [§7b](#7b-storefront-customer-tokens)). The `customers.token` and `api_token` values are no longer accepted as a bearer token. `customers.token` is core's email-verification token.
- Merging a guest cart needs the guest's `guestCartToken`. A bare `cartId` is not enough.
- Reading a cart uses the cart of the bearer token. A `cartId` without a matching token returns no other cart.
- When email verification is on, registration returns `token: null` and a `message` asking the customer to verify the email.
- Deleting a customer account needs the account password. It is refused while the customer has pending or processing orders.

### Headers, keys and limits

- An unknown `X-Channel` header returns `400` with `error: invalid_channel`. Before, it was ignored.
- A GraphQL `GET` request that carries a `query` needs the storefront key, like `POST`. Opening the playground needs no key.
- The storefront key rate limit is counted per key and per client IP. Configure trusted proxies so the real client IP reaches the application.
- On every list, `first` is limited to 1–50.

### Checkout

- The 255-character street limit counts all lines of an address and the separators between them.
- The payment method has to be one the cart is offered. `paypal_smart_button` is refused, because it captures the payment in its own client-side flow.

### Input validation

Some invalid inputs that previously reached the database now return client errors. The API checks registration, profile and address fields against their storage limits before a write can truncate a value or fail. Admin search terms must fit within 255 characters and be unique within a channel and locale. Admin product and configuration uploads that fail core validation return HTTP `422` over REST.

### Removed fields

- Product `cost`.
- Downloadable link `url` and `fileName`. Downloads go through the download endpoints.
- Channel `allowedIps`.

### Visibility

- Only approved reviews are returned, by the review list and by the single-review lookup on REST and GraphQL. A client `status` filter is ignored.
- A single product (`GET /api/shop/products/{id}`, GraphQL `product`) is returned only when the storefront would show it: assigned to the channel, enabled and visible individually. An enabled variant of such a product can still be opened by id or SKU.
- CMS pages from another channel are not returned. Disabled categories and categories outside the channel root are not listed. The category tree starts at the channel root, and `depth` is limited to 1–6.

## 5. Unchanged for clients

On Bagisto 2.5, flag fields such as customer `status`, `isVerified` and `isSuspended` keep their `0`/`1` values and `String` type, and `dateOfBirth` keeps the `Y-m-d` format. Clients written for 2.4.4 read the same shapes.

`storeConfig` adds `addressAllowedCountries`, the channel's allowed country codes on v2.5.2 and v2.5.3, with `[]` meaning all countries are allowed. It is always `[]` on v2.5.0 and v2.5.1.

## 6. Theme endpoints

On Bagisto 2.5 the theme endpoints are `/api/admin/appearance/themes`, the admin section operations under `/api/admin/appearance/sections/`, `/api/shop/sections` and `/api/shop/theme`, and they need the `appearance.*` permissions. The installer in step 3 clears the caches, so this set is picked up.

<a id="7-admin-uploads-and-rich-text"></a>

## 7. Admin uploads and rich text

- HTML sent to the admin API for CMS pages, email templates, category descriptions and WYSIWYG product attributes is now cleaned with core's `clean_content()` before it is saved. Content that was saved through the API before this change keeps its markup until it is next saved; open and save it again, through the API or the admin panel, to clean it.
- Product images uploaded through the admin API are stored as webp under a generated name in `products/{id}/`, as the admin panel stores them. Images uploaded earlier stay where they are.

<a id="7a-configuration-clean-up"></a>

## 7a. Configuration clean-up

- The `rate_limit` block of `config/api-platform.php` and the `RATE_LIMIT_*` environment variables are gone. They were read only by a middleware that no route used, so removing them changes no limit. If you set them, delete them from `.env`; the published `config/api-platform.php` may keep the block, which is now ignored.
- The `security_headers` values of `config/api-platform.php` now apply. Check `csp_header` in your published copy: a custom value replaces the default Content-Security-Policy, and `enabled => false` stops the API's own headers (Bagisto core still sends its `X-Frame-Options`, `Referrer-Policy` and `Strict-Transport-Security`).
- The audit retention moved to *Configuration → API → Admin Authentication → Data Retention*. `BAGISTO_API_AUDIT_RETENTION_DAYS` is still used while that field is empty, and `bagisto-api:prune-audits` now runs daily through the scheduler.

<a id="7b-storefront-customer-tokens"></a>

## 7b. Storefront customer tokens

Customers no longer authenticate with Laravel Sanctum tokens. The installer's `migrate` deletes the customers' rows from `personal_access_tokens`, so every signed-in customer has to log in again.

- Login, registration and social login return `accessToken` (a JWT, 15 minutes by default) and `refreshToken` (30 days by default). Send the access token as `Authorization: Bearer <accessToken>`; before it expires, or when a request answers `401 access_token_expired`, call `POST /api/shop/customer/refresh` with the refresh token and store both new tokens. A refresh token works once: sending a used one ends the session.
- `token` in the login answer is the access token, kept for one release so old clients keep working until they refresh; switch to `accessToken`.
- A refused login is now an HTTP error (`401 invalid_credentials`, `403 account_inactive` or `account_unverified`, `429 too_many_login_attempts`) instead of `201` with `success: false`.
- An access token is tied to the channel it was issued on.
- A request with an expired access token answers `401 access_token_expired` on every storefront operation, and one with a revoked session or another channel's token `401 unauthenticated`, before the operation runs. Refresh on the first, log in again on the second.
- To keep a guest's cart, send its cart token as `guest_cart_token` on the login; the answer's `cartId` is the customer's cart. `POST /api/shop/cart/merge` does the same afterwards.
- Re-import the Postman environment: `customerToken` is now `customerAccessToken`, with `customerRefreshToken` and `customerAccessTokenExpiresAt`.
- The lifetimes and limits are set under *Configuration → API → Customer Authentication*.
- `POST /api/admin/customers/{id}/impersonate` and `createAdminCustomerImpersonate` are removed. An admin views and ends a customer's sessions under *Customers → API Sessions*, or through `/api/admin/customers/api-sessions`; grant roles `customers.api_sessions` and `customers.api_sessions.delete` for it.

## 8. Admin RMA message attachments

Earlier versions saved the files an admin attached to an RMA message through `POST /api/admin/rma/messages` on the default disk, which is `public` on a standard store, under `rma-conversation/{message id}/`. Anyone with the link can download those files from `/storage/rma-conversation/...`. New uploads go to the `private` disk under `rmas/{rma id}/conversations/{message id}/`, as the admin panel stores them.

The upgrade does not move the old files. They keep working: `GET /api/admin/rma/messages/{id}/attachment` reads the private disk first and falls back to the default disk, as core does. To stop serving them publicly, move them to the private disk during a maintenance window. The stored paths stay valid when the folder keeps its relative path, so no database change is needed:

```bash
mkdir -p storage/app/private
mv storage/app/public/rma-conversation storage/app/private/
```

On a store whose disks are not local (for example S3), copy the `rma-conversation/` prefix from the default disk to the private disk the same way and delete the public copies.

The same folder also holds the files customers attached through the storefront API (`POST /api/shop/return-messages`), which this release still stores publicly. Their `attachmentUrl` in the storefront return messages is a `/storage/...` link, so a moved customer file stops opening from that link. Move the folder only if the storefront clients do not rely on those links.

<a id="9-renamed-endpoints-and-operations"></a>

## 9. Renamed endpoints and operations

This release renames REST paths and GraphQL operations so that both surfaces follow one convention. It is a clean break: the old names stop working, so update every client before you upgrade.

### Conventions

**REST**

- Paths are kebab-case nouns, and collections are plural: `/cart/items`.
- Create, read, update and delete use the HTTP method on the resource path. Any other action is a kebab-case verb after the resource it acts on, as the admin API already does: `POST /customer-orders/{id}/cancel`.
- Bulk actions are `POST /{collection}/mass-delete` and `POST /{collection}/mass-update-status`.
- Path parameters are snake_case: `{product_id}`. A record below a parent is `{parent_id}` and `{id}`.
- A `POST` answers `201` only when it creates a record, and `200` otherwise. A read of one record answers an object, a list answers 10 records by default, and a missing or invalid field answers `422`.
- The bearer's cart is `/cart`, and the signed-in customer's own account is `/customer/...`.

**GraphQL**

- Queries are nouns: singular for one item, plural for a collection.
- Mutations are `{action}{Resource}`: `create`, `update` or `delete`, or a domain action such as `addItem`, `applyCoupon` or `cancel`, followed by the resource the action applies to and returns. The admin cart already works this way (`addItemAdminCart`).
- The resource name is also the GraphQL type and the key of the mutation payload: `addItemCart(input: {...}) { cart { ... } }`.

### Exceptions to the conventions

The conventions above describe most operations, not all of them. The exceptions below remain. They are written down so that a client or a package does not have to find them by trial. v3.0.0-beta2 removed several that v3.0.0-beta1 shipped; [From v3.0.0-beta1 to v3.0.0-beta2](#from-v300-beta1-to-v300-beta2) lists what changed.

- **A qualifier after a collection.** Most kinds of record have a path of their own (`/customer-orders`, `/returnable-orders`). That holds for the whole storefront. A few admin records are served below another collection instead, because the admin paths follow the admin menu: `GET /api/admin/catalog/categories/tree`, `/configuration/menu`, `/configuration/slugs`, `/dashboard/stats` and the `/reporting/{sales,customers,products}/view` and `/export` pairs.
- **An action named by a noun.** The sign-in family keeps noun paths on both surfaces: `POST /customer/login`, `/logout`, `/logout-all`, `/refresh`, `/social-login`, `/forgot-password`, `/reset-password` and `/verification-email`, and `POST /api/admin/auth/login`, `/logout`, `/logout-all`, `/refresh`, `/two-factor`, `/forgot-password` and `/reset-password`. In the cart, `POST /cart/coupon` applies a coupon and `DELETE /cart/coupon` removes it, and `POST /cart/addresses`, `/cart/shipping-methods` and `/cart/payment-methods` save the shopper's choice; the admin cart (`/api/admin/carts/{id}/...`) has the same four. These names are settled for v3.0.0 and will not be renamed: a coupon, an address and a chosen method are sub-resources of the cart, and the sign-in names are the ones every client expects.
- **A path variable that is not `{id}` for the record itself.** A record below a parent is `{parent_id}` and `{id}`. A theme is addressed by `{code}` and a guest withdrawal by `{uuid}`. `GET` and `DELETE /api/admin/settings/users/{id}/sessions` use `{id}` for the admin user, the parent of the sessions, and `GET /api/admin/rma/messages/{id}/attachment` and `GET /api/shop/return-messages/{id}/attachment` use it for the message the file belongs to; in both, `{id}` is the record the action belongs to.
- **GraphQL query arguments.** Fields and arguments are camelCase on both surfaces. Two exceptions remain for one release: the storefront argument `product_id` on the product image, review and video queries, and the snake_case spelling of the admin filter arguments (`admin_id`, `channel_code`, `base_grand_total_from`), which the admin API still accepts beside the camelCase one and removes in v3.1.
- **Page size.** A list returns 10 records when `per_page`, `first` and `last` are left out, and never more than 50. There is no exception.
- **Validation status.** A missing or invalid field answers `422`. `400` remains for a request a rule of the store refuses (an item that is not in the cart, a product that is not saleable, a record that cannot be deleted, a feature that is switched off), and for a missing or malformed query parameter on `GET /api/shop/booking-slots`, the attribute option and country state lists and the id of a GraphQL item query, which are refused before the operation's own validation runs.

### From v3.0.0-beta1 to v3.0.0-beta2

v3.0.0-beta2 settles the exceptions that v3.0.0-beta1 shipped, so a client written against beta1 has to follow the tables below. There is no alias for a renamed path, operation or type. The older tables further down still give the names as v3.0.0-beta1 had them, so a client coming from 2.4 applies those first and this section after. The status and body changes of the same release are in [section 10](#from-beta1-to-beta2-statuses-and-bodies).

**Every breaking change in one table.** The rows below are all the changes of v3.0.0-beta2 that can break a client or a package written against v3.0.0-beta1. The paragraphs after the table, and [section 10](#from-beta1-to-beta2-statuses-and-bodies), list the operations each row covers.

| Change | beta1 | beta2 | What a client must change |
|---|---|---|---|
| Six single-record storefront reads: `GET /api/shop/gdpr-status`, `/eu-withdrawal-status`, `/store-config`, `/theme`, `/url-resolver`, `/search-redirect` | A JSON list holding one record | The record as a JSON object | Read the object; remove the `[0]` |
| Four storefront paths | `/categories/tree`, `/categories/attributes`, `/eu-withdrawals/guest`, `/eu-withdrawals/guest/{uuid}` | `/category-tree`, `/category-attributes`, `/guest-eu-withdrawals`, `/guest-eu-withdrawals/{uuid}` | Call the new paths; the old ones answer `404` |
| Three short names and their GraphQL types | `Logout`, `ProductImages`, `ProductVideos` and the `ProductImages…` and `ProductVideos…` connection types | `CustomerLogout`, `ProductImage`, `ProductVideo` and the `ProductImage…` and `ProductVideo…` connection types | Rename the types in fragments and generated GraphQL clients |
| Storefront OpenAPI tag | `Wishlist` | `Wishlists` | Regenerate SDKs and Postman folders grouped by tag |
| Path variables of two admin paths | `/carts/{id}/items/{item_id}`, `/catalog/attributes/{attribute_id}/options/{option_id}` | `/carts/{cart_id}/items/{id}`, `/catalog/attributes/{attribute_id}/options/{id}` | Nothing in the URL; rename the parameters where a client fills paths by name |
| A missing or invalid field | `400` (`404` on `GET /api/shop/return-messages` without `return_id`) | `422` | Treat `422` as the validation refusal on every operation |
| A coupon already applied to an admin draft cart | `400` | `409` | Treat `409` as "already applied" |
| `title` of a problem document thrown as `InvalidInputException` | `Bad Request` for every status | The reason phrase of the status | Do not match on `title`; read `status` |
| `Exception\ValidationException` | A class answering `400` | Removed | In a package, throw `InvalidInputException` with the status |
| Body of a refusal by the key, token, throttle and channel checks | `message` and `error`; extras `header_name`, `key_type`, `retry_after` | The same plus `type`, `title`, `status`, `detail`; extras `headerName`, `keyType`, `retryAfter` | Read the camelCase extras; the problem fields need no change |
| GraphQL `extensions.code` of the storefront key check | `UNAUTHENTICATED`, `RATE_LIMITED` | `missing_key`, `invalid_key`, `rate_limit_exceeded` | Compare against the lowercase codes |
| Unknown, inactive, deleted or expired storefront key over REST | `403 invalid_key` | `401 invalid_key` | Treat `401` as "send a usable key" |
| Storefront key lookup that failed | `403` (REST) or `401` (GraphQL) `invalid_key` | `503 key_unverifiable` with `Retry-After` | Retry later; do not discard the key |
| Success status of an action `POST` | `201` on 52 actions that create no record; `200` on the two `copy` actions | `200`; `201` on the two `copy` actions | Accept any `2xx`, or follow the table in section 10 |
| Default page size of the product, review, product picker and EU withdrawal lists and seven GraphQL lists | 30 | 10 | Send `per_page=30` or `first: 30` to keep the old page |
| A cart, checkout or wishlist write that core refuses | `500` | `422` with a translated message | Treat `422` as a refusal; stop retrying it as a server error |
| A refused logout, password reset, account verification, verification email and social login | `2xx` with `success: false`; social login `code` in upper case | `401`, `403`, `422` or `500`; social login code in lower case in `error` (`extensions.code` over GraphQL) | Read the status, or `errors[]` over GraphQL, instead of `success` |
| GraphQL error of a missing record, a record of another account or a refused permission | No `extensions.code`; `extensions.status` `400` on the storefront item queries, absent elsewhere | `extensions.code` `not_found` or `forbidden`; `extensions.status` `404` or `403` | Read `extensions.code`; do not expect `status: 400` for a missing record |
| Schema served by `POST /api/graphql` | The storefront and the admin schema: admin types answered introspection, and an admin operation was validated and then refused | The storefront schema only; an admin type or operation is unknown there | Introspect and call `POST /api/admin/graphql` for the admin schema; a client generated from `/api/graphql` loses its admin types |

Not breaking in this release: the admin GraphQL filter arguments gained a camelCase spelling and keep the snake_case one until v3.1.

**Single records answer an object.** Six storefront reads answered a JSON list that held one record, and now answer the record itself, as `GET /api/shop/cart` and `/customer/profile` do. Remove the `[0]`. Their GraphQL queries always returned the record and are unchanged.

| Operation | beta1 answer | beta2 answer |
|---|---|---|
| `GET /api/shop/gdpr-status` | `[{ id, channel, enabled }]` | `{ id, channel, enabled }` |
| `GET /api/shop/eu-withdrawal-status` | `[{ id, channel, enabled }]` | `{ id, channel, enabled }` |
| `GET /api/shop/store-config` | `[{ ... }]` | `{ ... }` |
| `GET /api/shop/theme` | `[{ code, name, sectionTypes }]` | `{ code, name, sectionTypes }` |
| `GET /api/shop/url-resolver?path=` | `[{ path, type, entityId, targetPath, redirectType }]` | `{ path, type, entityId, targetPath, redirectType }` |
| `GET /api/shop/search-redirect?query=` | `[{ query, redirectUrl, suggestion }]` | `{ query, redirectUrl, suggestion }` |

**Storefront paths.** A kind of record has a path of its own instead of a qualifier below another collection. The admin paths are unchanged.

| beta1 | beta2 |
|---|---|
| `GET /api/shop/categories/tree` | `GET /api/shop/category-tree` |
| `GET /api/shop/categories/attributes` | `GET /api/shop/category-attributes` |
| `POST /api/shop/eu-withdrawals/guest` | `POST /api/shop/guest-eu-withdrawals` |
| `GET /api/shop/eu-withdrawals/guest/{uuid}` | `GET /api/shop/guest-eu-withdrawals/{uuid}` |

**GraphQL type names.** Three resources had a short name that broke the pattern of their neighbours. The short name is the GraphQL type name, so fragments and generated GraphQL clients have to follow. Paths, query names and fields are unchanged, and the exported OpenAPI documents hold no schema under these names.

| Kind | beta1 | beta2 |
|---|---|---|
| Short name of `POST /api/shop/customer/logout` (it has no GraphQL type) | `Logout` | `CustomerLogout` |
| GraphQL type of a product image | `ProductImages` | `ProductImage` |
| GraphQL connection types of `productImages` and `Product.images` | `ProductImagesCursorConnection`, `ProductImagesEdge`, `ProductImagesPageInfo` | `ProductImageCursorConnection`, `ProductImageEdge`, `ProductImagePageInfo` |
| GraphQL type of a product video | `ProductVideos` | `ProductVideo` |
| GraphQL connection types of `productVideos` and `Product.videos` | `ProductVideosCursorConnection`, `ProductVideosEdge`, `ProductVideosPageInfo` | `ProductVideoCursorConnection`, `ProductVideoEdge`, `ProductVideoPageInfo` |

The collection queries keep their names, `productImages` and `productVideos`. The singular names add the item queries `productImage(id:)` and `productVideo(id:)`, which the plural short name had hidden behind the collection query of the same name.

**OpenAPI tags.** A tag is plural where its noun names records. `Wishlist` was the one tag that named records in the singular; the tag is also the Postman folder and the group of a generated SDK. `Cart`, `Checkout`, `Theme`, `Search`, `Newsletter`, `GDPR`, `Contact Us`, `Customer Profile`, `Store Configuration`, `URL Resolver` and `Customer Authentication` name one thing or an activity and stay singular.

| beta1 | beta2 |
|---|---|
| `Wishlist` | `Wishlists` |

**Admin GraphQL filter arguments.** Every snake_case argument of an admin query now has a camelCase spelling, which is the documented one. The snake_case spelling still works in v3.0 and is marked `@deprecated` in the schema; it is removed in v3.1. `adminSettingsUserSessions(admin_id: Int!)` was the one required argument: `adminId` and `admin_id` are both `Int` now, because GraphQL cannot require either of two, and a query that sends neither answers not found. When a request sends both, the snake_case value is used. Nothing breaks in this release: rename at your own pace before v3.1.

| beta1 | beta2 (preferred) | Still accepted until v3.1 |
|---|---|---|
| `adminOrders(date_from:, grand_total_from:, order_id:)` | `adminOrders(dateFrom:, grandTotalFrom:, orderId:)` | `date_from`, `grand_total_from`, `order_id` |
| `channel_code`, `admin_id`, `category_id`, `base_grand_total_from` and every other snake_case argument | `channelCode`, `adminId`, `categoryId`, `baseGrandTotalFrom`, each the camelCase form of its name | the snake_case name |

The arguments that were camelCase already (`cartId`, `customerId`, `orderId`, `productId` on the queries that declared them so) are unchanged. The REST query parameters stay snake_case, as section 9 "Conventions" says for paths and parameters.

**Path variables.** Two admin paths named the record itself `{item_id}` and `{option_id}` where every other nested record is `{id}` below `{parent_id}`. The URLs do not change; a client that fills a path from the parameter names, such as a generated SDK or a Postman request, has to use the new names.

| beta1 | beta2 |
|---|---|
| `DELETE /api/admin/carts/{id}/items/{item_id}` | `DELETE /api/admin/carts/{cart_id}/items/{id}` |
| `PUT`, `DELETE /api/admin/catalog/attributes/{attribute_id}/options/{option_id}` | `PUT`, `DELETE /api/admin/catalog/attributes/{attribute_id}/options/{id}` |

### Generated paths

API Platform builds the path of any operation that declares no `uriTemplate` from the resource name. Those paths change from snake_case to kebab-case.

Most of them belong to resources with no item GET of their own. Their path is used only to build resource IDs: the `id` field in GraphQL, and `@id` in JSON-LD. So any stored `id` value changes:

| Before | After |
|---|---|
| `/api/shop/booking_slots/1` | `/api/shop/booking-slots/1` |
| `/api/shop/page_translations/1` | `/api/shop/page-translations/1` |
| `/api/admin/admin_order_list_dtos/1` | `/api/admin/admin-order-list-dtos/1` |

Seventeen storefront resources are served on a generated path, so their REST URLs change too:

| Methods | Before | After |
|---|---|---|
| `GET` | `/api/shop/attribute_translations`, `/{id}` | `/api/shop/attribute-translations`, `/{id}` |
| `GET` | `/api/shop/booking_product_appointment_slots`, `/{id}` | `/api/shop/booking-product-appointment-slots`, `/{id}` |
| `GET` | `/api/shop/booking_product_default_slots`, `/{id}` | `/api/shop/booking-product-default-slots`, `/{id}` |
| `GET` | `/api/shop/booking_product_event_tickets`, `/{id}` | `/api/shop/booking-product-event-tickets`, `/{id}` |
| `GET` | `/api/shop/booking_product_rental_slots`, `/{id}` | `/api/shop/booking-product-rental-slots`, `/{id}` |
| `GET` | `/api/shop/booking_product_table_slots`, `/{id}` | `/api/shop/booking-product-table-slots`, `/{id}` |
| `GET` | `/api/shop/channel_translations`, `/{id}` | `/api/shop/channel-translations`, `/{id}` |
| `GET`, `POST`, `DELETE` | `/api/shop/compare_items`, `/{id}` | `/api/shop/compare-items`, `/{id}` |
| `GET` | `/api/shop/page_translations`, `/{id}` | `/api/shop/page-translations`, `/{id}` |
| `GET` | `/api/shop/product_bundle_option_translations`, `/{id}` | `/api/shop/product-bundle-option-translations`, `/{id}` |
| `GET` | `/api/shop/product_bundle_options/{id}` | `/api/shop/product-bundle-options/{id}` |
| `GET` | `/api/shop/product_customizable_option_prices`, `/{id}` | `/api/shop/product-customizable-option-prices`, `/{id}` |
| `GET` | `/api/shop/product_customizable_option_translations`, `/{id}` | `/api/shop/product-customizable-option-translations`, `/{id}` |
| `GET` | `/api/shop/product_customizable_options/{id}` | `/api/shop/product-customizable-options/{id}` |
| `GET` | `/api/shop/product_downloadable_link_translations`, `/{id}` | `/api/shop/product-downloadable-link-translations`, `/{id}` |
| `GET` | `/api/shop/product_downloadable_sample_translations`, `/{id}` | `/api/shop/product-downloadable-sample-translations`, `/{id}` |
| `GET` | `/api/shop/product_grouped_products/{id}` | `/api/shop/product-grouped-products/{id}` |

The setting lives in `config/api-platform.php`, and the copy the installer published into your application overrides the package's. Change it there, or the old paths stay:

```php
use ApiPlatform\Metadata\Operation\DashPathSegmentNameGenerator;

'path_segment_name_generator' => DashPathSegmentNameGenerator::class,
```

Then rebuild the caches with `php artisan bagisto-api-platform:optimize`.

### Path parameters

Path parameter names change from camelCase to snake_case in the OpenAPI document and the Postman collections. The URLs themselves do not change, but a client that fills a path from the parameter names, such as a generated SDK or a Postman request, has to use the new names.

| Before | After |
|---|---|
| `{productId}` | `{product_id}` |
| `{customerId}` | `{customer_id}` |
| `{orderId}` | `{order_id}` |
| `{attributeId}` | `{attribute_id}` |
| `{optionId}` | `{option_id}` |
| `{cartRuleId}` | `{cart_rule_id}` |
| `{reviewId}` | `{review_id}` |

Two admin paths also name their variable after the resource the operation acts on, as the rest of their resource does. Their URLs do not change:

| Before | After |
|---|---|
| `GET /api/admin/carts/{cartId}/payment-methods`, `/shipping-methods` | `GET /api/admin/carts/{id}/payment-methods`, `/shipping-methods` |
| `POST /api/admin/catalog/products/{sourceId}/copy` | `POST /api/admin/catalog/products/{id}/copy` |

### Storefront REST

The cart and checkout mirror the admin cart (`/api/admin/carts/{id}/...`). They are implemented.

| Before | After |
|---|---|
| `POST /api/shop/cart-tokens` | `POST /api/shop/cart` |
| `POST /api/shop/cart` (reads the cart) | `GET /api/shop/cart` |
| `POST /api/shop/add-product-in-cart` | `POST /api/shop/cart/items` |
| `POST /api/shop/update-cart-item` | `PUT /api/shop/cart/items/{id}` |
| `POST /api/shop/remove-cart-item` | `DELETE /api/shop/cart/items/{id}` |
| `POST /api/shop/remove-cart-items` | `POST /api/shop/cart/items/mass-delete` |
| `POST /api/shop/move-to-wishlists` | `POST /api/shop/cart/items/move-to-wishlist` |
| `POST /api/shop/apply-coupon` | `POST /api/shop/cart/coupon` |
| `POST /api/shop/remove-coupon` | `DELETE /api/shop/cart/coupon` |
| `POST /api/shop/merge-carts` | `POST /api/shop/cart/merge` |
| `POST /api/shop/estimate-shippings` | `POST /api/shop/cart/estimate-shipping` |
| `GET`, `POST /api/shop/checkout-addresses` | `GET`, `POST /api/shop/cart/addresses` |
| `GET`, `POST /api/shop/checkout-shipping-methods` | `GET`, `POST /api/shop/cart/shipping-methods` |
| `GET /api/shop/payment-methods`, `POST /api/shop/checkout-payment-methods` | `GET`, `POST /api/shop/cart/payment-methods` |
| `POST /api/shop/checkout-orders` | `POST /api/shop/cart/place-order` |
| `POST /api/shop/checkout-payments/initiate` | `POST /api/shop/cart/payments/initiate` |
| `POST /api/shop/checkout-payments/confirm` | `POST /api/shop/cart/payments/confirm` |

Within the cart:

- `GET /api/shop/cart` answers `200`. `POST /cart`, `POST /cart/items` and `POST /cart/place-order` answer `201`, because they create a cart, an item and an order. Every other cart call answers `200` with the cart or the result. (v3.0.0-beta1 answered `201` for every cart `POST`.)
- `PUT` and `DELETE /api/shop/cart/items/{id}` take the cart item id in the path, so the body of `PUT` carries only `quantity`.
- Moving items to the wishlist still takes `itemIds` and `quantities` in the body, so several items move in one call, as on the storefront.
- `GET /api/shop/cart/addresses` returns the saved billing and shipping addresses as one object, in the shape `POST /api/shop/cart/addresses` returns, instead of the list of cart address rows.
- `POST /api/shop/cart/payment-methods`, `/cart/payments/initiate` and `/cart/payments/confirm` also return the cart id as `id`.

The rest of the storefront moves onto the resource each call acts on. It is implemented too.

| Before | After |
|---|---|
| `POST /api/shop/move-wishlist-to-carts` | `POST /api/shop/wishlists/{id}/move-to-cart` |
| `POST /api/shop/delete-all-wishlists` | `DELETE /api/shop/wishlists` |
| `POST /api/shop/delete-all-compare-items` | `DELETE /api/shop/compare-items` |
| `POST /api/shop/cancel-order` | `POST /api/shop/customer-orders/{id}/cancel` |
| `POST /api/shop/reorder` | `POST /api/shop/customer-orders/{id}/reorder` |
| `GET /api/shop/customer-profile` | `GET /api/shop/customer/profile` |
| `PUT /api/shop/customer-profile-updates/{id}` | `PUT /api/shop/customer/profile` |
| `POST /api/shop/customer-profile-deletes/{id}` | `DELETE /api/shop/customer/profile` |
| `POST /api/shop/customers/social-login` | `POST /api/shop/customer/social-login` |
| `POST /api/shop/forgot-passwords` | `POST /api/shop/customer/forgot-password` |
| `POST /api/shop/reset-passwords` | `POST /api/shop/customer/reset-password` |
| `POST /api/shop/verification-emails` | `POST /api/shop/customer/verification-email` |
| `POST /api/shop/verify-accounts` | `POST /api/shop/customer/verify-account` |
| `POST /api/shop/verify-tokens` | `POST /api/shop/customer/verify-token` |
| `GET /api/shop/category-trees` | `GET /api/shop/categories/tree` |

Within these:

- The wishlist item and the order are the `{id}` in the path. `POST /wishlists/{id}/move-to-cart` takes only `quantity` in the body, `1` when it is left out, and `POST /customer-orders/{id}/cancel` and `/reorder` take no body. All three answer `200`. (v3.0.0-beta1 answered `201`.)
- `DELETE /api/shop/wishlists` and `DELETE /api/shop/compare-items` empty the bearer's list and answer `200` with `message` and `deletedCount`.
- `GET /api/shop/customer/profile` returns the profile as one object instead of a list holding it. `PUT` takes the same fields as before, and `DELETE` takes `password` in the body and answers `200`.
- A refused social login answers `id: 0`, as a refused token check does.
- `GET /api/shop/customers/{id}` is unchanged: it only builds resource IDs and answers `404`.

Unchanged: `/api/shop/customer/login`, `/logout`, `/logout-all`, `/refresh` and `/sessions`, registration (`POST /api/shop/customers`), the `customer-*` account listings, and the catalog, CMS, GDPR, EU withdrawal and return paths.

### Admin REST

| Before | After |
|---|---|
| `GET /api/admin/get` | `GET /api/admin/account` |
| `POST /api/admin/settings/users/delete-self` | `DELETE /api/admin/account` |
| `POST /api/admin/orders/place/{cartId}` | `POST /api/admin/carts/{id}/place-order` |
| `POST /api/admin/customers/{customerId}/revoke-api-sessions` | `DELETE /api/admin/customers/{customer_id}/api-sessions` |
| `POST /api/admin/settings/users/{id}/revoke-sessions` | `DELETE /api/admin/settings/users/{id}/sessions` |

Within these:

- `GET /api/admin/account` returns the profile as one object instead of a list holding it.
- `DELETE /api/admin/account` takes `password` in the body, as the old call did, and answers `200`.
- `POST /api/admin/carts/{id}/place-order` takes the draft cart id in the path. Its body stays empty.
- The two `DELETE …/sessions` calls take no body and answer `200`, with `revoked` or `message` as before.

### Storefront GraphQL: duplicates folded into one operation

Each pair below did the same thing. One name remains.

| Before | After |
|---|---|
| `createReadCart`, `readGetCartToken` | `cart` (query, no arguments) |
| `customer`, `readCustomerProfile` | `customerProfile` (query) |
| `createCustomerAddressToken`, `createAddUpdateCustomerAddress` | `createCustomerAddress` and `updateCustomerAddress` |
| `createDeleteCustomerAddressToken`, `createDeleteCustomerAddress` | `deleteCustomerAddress` |
| `readCustomerAddressToken`, `readGetCustomerAddress` | `customerAddress` (query) |
| `getCustomerAddresses` | `customerAddresses` (query) |
| `createCheckoutAddress`, `createMutationCheckoutAddress` | `saveAddressCart` |
| `readCheckoutAddress`, `collectionGetCheckoutAddresses` | `cartAddress` (query, no arguments) |

### Storefront GraphQL: renamed

| Before | After |
|---|---|
| `createCartToken` | `createCart` |
| `createAddProductInCart` | `addItemCart` |
| `createUpdateCartItem` | `updateItemCart` |
| `createRemoveCartItem` | `removeItemCart` |
| `createRemoveCartItems` | `removeItemsCart` |
| `createMoveToWishlist` | `moveItemsToWishlistCart` |
| `createApplyCoupon` | `applyCouponCart` |
| `createRemoveCoupon` | `removeCouponCart` |
| `createMergeCart` | `mergeCart` |
| `createEstimateShipping` | `estimateShippingCart` |
| `createCheckoutShippingMethod` | `setShippingMethodCart` |
| `createCheckoutPaymentMethod` | `setPaymentMethodCart` |
| `createCheckoutOrder` | `placeOrderCart` |
| `createCheckoutPaymentSession` | `initiatePaymentCart` |
| `createCheckoutPaymentConfirmation` | `confirmPaymentCart` |
| `collectionShippingRates` | `shippingRates` |
| `collectionPaymentMethods` | `paymentMethods` |
| `moveWishlistToCart` | `moveToCartWishlist` |
| `createDeleteAllWishlists` | `deleteAllWishlist` |
| `createDeleteAllCompareItems` | `deleteAllCompareItem` |
| `createCancelOrder` | `cancelCustomerOrder` |
| `createReorderOrder` | `reorderCustomerOrder` |
| `createCustomerProfileUpdate` | `updateCustomerProfile` |
| `createCustomerProfileDelete` | `deleteCustomerProfile` |
| `createCustomerLogin` | `createCustomerSession` |
| `createSocialLogin` | `createSocialCustomerSession` |
| `createCustomerTokenRefresh` | `refreshCustomerSession` |
| `createLogout` | `deleteCurrentCustomerSession` |
| `createCustomerLogoutAll` | `deleteAllCustomerSession` |
| `createVerifyToken` | `verifyCustomerSession` |
| `createForgotPassword` | `requestResetCustomerPassword` |
| `createResetPassword` | `resetCustomerPassword` |
| `createVerifyAccount` | `confirmCustomerVerification` |
| `createResendVerificationEmail` | `resendCustomerVerification` |
| `createNewsletter` | `createNewsletterSubscription` |
| `createNewsletterUnsubscription` | `unsubscribeNewsletterSubscription` |
| `createContactUs` | `sendContactMessage` |
| `collectionDefaultChannels` | `defaultChannel` |
| `pageByUrlKeypages` | `page(urlKey:)`, the way `product(urlKey:)` already works |

The GraphQL type of the page resource also changes from `page` to `Page`.

Every operation in both tables is implemented:

- A mutation answers under the payload key of its resource: `cart`, `wishlist`, `compareItem`, `customerOrder`, `customerProfile`, `customerAddress`, `customerSession`, `customerPassword`, `customerVerification`, `newsletterSubscription` or `contactMessage`. For example `addItemCart(input: {...}) { cart { ... } }`.
- Each mutation's input lists only the fields that mutation reads. A field it does not read is now a validation error instead of being ignored.
- The ids a mutation acts on are required: `wishlistItemId` of `moveToCartWishlist`, `orderId` of `cancelCustomerOrder` and `reorderCustomerOrder`, and `addressId` of `updateCustomerAddress` and `deleteCustomerAddress`. Leaving one out is a GraphQL validation error.
- `deleteCustomerProfile` and `deleteCustomerAddress` return only `id`, the way every `delete` mutation does.
- The newsletter unsubscribe is `unsubscribeNewsletterSubscription`, not `deleteNewsletterSubscription`: it takes the token from the email instead of an id, and it answers with success for a token it does not know.
- `page(urlKey:)` answers a not-found error when no page has the key, instead of an empty list.
- `defaultChannel` returns the channel itself instead of a connection holding it.
- The `cart` query returns the `Cart` type and `cartAddress` returns `CartAddress`.
- The shipping rate and payment method types are `ShippingRate` and `PaymentMethod` instead of `ShippingRates` and `PaymentMethods`.

### Admin GraphQL: renamed

| Before | After |
|---|---|
| `create{Resource}MassDelete`, e.g. `createAdminAttributeMassDelete` | `massDelete{Resource}`, e.g. `massDeleteAdminAttribute` (21 resources) |
| `create{Resource}MassUpdateStatus`, e.g. `createAdminCustomerMassUpdateStatus` | `massUpdateStatus{Resource}`, e.g. `massUpdateStatusAdminCustomer` (9 resources) |
| `createAdminCatalogProductCopy` | `copyAdminCatalogProduct` |
| `createAdminMarketingCampaignSend` | `sendAdminMarketingCampaign` |
| `createAdminInvoiceSendDuplicate` | `sendDuplicateAdminInvoice` |
| `createAdminMarketingCartRuleCouponGenerate` | `generateAdminMarketingCartRuleCoupon` |
| `createAdminMarketingSitemapGenerate` | `generateAdminMarketingSitemap` |
| `createAdminSettingsExchangeRateUpdateRates` | `updateRatesAdminSettingsExchangeRate` |
| `createAdminAppearanceSectionDraft` | `saveDraftAdminAppearanceSection` |
| `createAdminAppearanceSectionDuplicate` | `duplicateAdminAppearanceSection` |
| `createAdminAppearanceSectionReorder` | `reorderAdminAppearanceSection` |
| `createAdminAppearanceSectionStatus` | `updateStatusAdminAppearanceSection` |
| `createAdminAppearanceSectionDiscard` | `discardSectionsAdminAppearanceTheme` |
| `createAdminAppearanceSectionPublish` | `publishSectionsAdminAppearanceTheme` |
| `createAdminAppearanceThemeActivate` | `activateAdminAppearanceTheme` |
| `createAdminCancelOrder` | `cancelAdminOrder` |
| `createAdminReorder` | `reorderAdminOrder` |
| `createAdminPlaceOrder` | `placeOrderAdminCart` |
| `createAdminDraftCart` | `createAdminCart` |
| `createAdminCustomerApiSessionRevoke` | `revokeSessionsAdminCustomer` |
| `createAdminCustomerGdprProcess` | `processAdminCustomerGdprRequest` |
| `createAdminCustomerGdprDownloadData` | `downloadGdprDataAdminCustomer` |
| `createAdminConfigurationUpdate` | `updateAdminConfiguration` |
| `createAdminAccountUpdate` | `updateAdminAccount` |
| `createAdminSettingsUserDeleteSelf` | `deleteAdminAccount` |
| `cancelAdminSettingsDataTransferImportCancel` | `cancelAdminSettingsDataTransferImport` |
| `indexAdminSettingsDataTransferImportIndex` | `indexAdminSettingsDataTransferImport` |
| `linkAdminSettingsDataTransferImportLink` | `linkAdminSettingsDataTransferImport` |
| `startAdminSettingsDataTransferImportStart` | `startAdminSettingsDataTransferImport` |
| `validateAdminSettingsDataTransferImportValidate` | `validateAdminSettingsDataTransferImport` |
| `createAdminLogin` | `createAdminApiSession` |
| `createAdminTwoFactorVerify` | `verifyTwoFactorAdminApiSession` |
| `createAdminTokenRefresh` | `refreshAdminApiSession` |
| `createAdminLogout` | `deleteCurrentAdminApiSession` |
| `createAdminLogoutAll` | `deleteAllAdminApiSession` |
| `createAdminForgotPassword` | `requestResetAdminPassword` |
| `createAdminResetPassword` | `resetAdminPassword` |
| `getAdminMenu` | `adminMenu` |
| `getAdminPermissions` | `adminPermissions` |
| `readAdminProfile` | `adminAccount` |
| `listAdminConfigurationSlug` | `adminConfigurationSlugs` |
| `menuAdminConfigurationMenu` | `adminConfigurationMenu` |
| `valuesAdminConfigurationValues` | `adminConfigurationValues` |

Unchanged: plain `create`, `update` and `delete` mutations, the admin cart actions (`addItemAdminCart` and the rest), and the actions already named `{action}{Resource}` (`copyAdminMarketingCartRule`, `declineAdminEuWithdrawal`, `reopenAdminReturn`, `setDefaultAdminCustomerAddress`, `revokeSessionsAdminSettingsUser`, `previewAdminRefund`).

Every operation in this table is implemented:

- A mutation answers under the payload key of the resource it acts on, the same way the storefront does: `massDeleteAdminAttribute(input: {...}) { adminAttribute { deleted message } }`, `createAdminApiSession(input: {...}) { adminApiSession { accessToken refreshToken } }`. The fields inside the key are unchanged.
- The payload `id` is the IRI of that resource: `createAdminCart` returns `/api/admin/carts/{id}`, the id `addItemAdminCart` and the other cart mutations take, and `revokeSessionsAdminCustomer` returns `/api/admin/customers/{id}`. A mass action acts on several records, so its `id` ends in `0`, as its REST answer's `id` now does.
- Each mutation's input lists only the fields it reads. The data transfer actions (`validate`, `start`, `link`, `index` and `cancel` on `AdminSettingsDataTransferImport`) take `importId` only; they no longer require an `id`.
- `deleteAdminAccount` returns only `id`, the way every `delete` mutation does.
- The GraphQL types `AdminProfile` and `AdminConfigurationSlug` are renamed `AdminAccount` and `AdminConfigurationSlugs`.
- The admin GraphQL endpoint lets five mutations through without a token: `createAdminApiSession`, `verifyTwoFactorAdminApiSession`, `refreshAdminApiSession`, `requestResetAdminPassword` and `resetAdminPassword`.
- The sign-in and sign-out payloads carry the session's IRI as `id`: `createAdminApiSession`, `verifyTwoFactorAdminApiSession` (`0` while a two-factor challenge is open), `refreshAdminApiSession`, `deleteCurrentAdminApiSession` and `deleteAllAdminApiSession`.

### Removed

- Registration (`POST /api/shop/customers`, `createCustomer`), the customer login and the social login no longer return `apiToken`, the legacy `api_token` column of the customer. Nothing in the API reads it, and it gave the client a second long-lived secret.
- The `Customer` type no longer has `rememberToken`, core's *remember me* secret for the web session.

### Documentation

- Every operation title is in Title Case and starts with what it does, such as *Get a Channel* or *Export the Sales Report*. Descriptions no longer repeat what the **security** section shows.
- The OpenAPI tags, which are also the Postman folders, are consistent: plural where the noun names records. On the storefront, `Attribute` and `AttributeTranslation` become `Attributes`, `CategoryTree` joins `Categories`, `CountryState` joins `Countries`, `Customer` becomes `Customer Profile`, `GDPR Requests` joins `GDPR`, `Catalog` becomes `URL Resolver`, and the other singular tags become plural. In the admin API, `Admin: Customer Order creation` and `Admin Products` become `Admin Sales: Order Creation`, and the customer tags move under `Admin Customers:` (`Groups`, `Reviews`, `GDPR Requests`).
- Opening `/api/graphql` in a browser shows the storefront playground, which ships with the package, instead of API Platform's GraphiQL, which loaded its scripts from a CDN that the Content-Security-Policy blocked and stayed on *Loading*.

## 10. Everything breaking in v3.0.0, in one place

This section gathers every v3.0.0 change that can break a client, starting from the endpoint rename. The earlier
sections hold the per-operation tables; this one says what to act on and where to look.

### The endpoint rename is the large one

Every REST path and GraphQL operation was renamed to one convention. **Section 9** carries the full tables; the scale is:

| Surface | Renamed |
|---|---:|
| Storefront REST paths | 33 |
| Admin REST paths | 5 |
| Storefront GraphQL operations | 39 |
| Admin GraphQL operations | 43 |
| Storefront GraphQL duplicates folded into one operation | 8 |

Every path segment is now lowercase kebab-case, and no exceptions remain. There is **no alias and no deprecation
window**: the old names are gone, so a client pinned to v2.4 names stops working the moment the package is updated.
Re-generate your client from `schema/generated/` or re-import the Postman collections rather than renaming by hand.

### Refusals now answer 401, 403 or 404 by who is asking

A missing or unusable token answers `401`, a signed-in caller asking for another account's record `403`, and a record that does not exist, or one a guest cart token does not hold, `404`. See [Status codes for missing and foreign access](#status-codes-for-missing-and-foreign-access).

### An unknown or spent guest cart token is refused

Adding to a cart with such a token answers `401` instead of creating a new cart. See [Adding to a cart with an unknown or spent guest token](#adding-to-a-cart-with-an-unknown-or-spent-guest-token).

### Buy now differs on Bagisto v2.5.0

On v2.5.0 buy now replaces the basket and gives a guest a new `cartToken`. See [Supported Bagisto versions](#supported-bagisto-versions).

### Deleting a customer address returns a typed payload

`deleteCustomerAddress` (GraphQL) now declares `CustomerAddressInput` as its output, the same payload its create and
update siblings return. Before this, the mutation declared the whole Eloquent resource while the processor returned the
smaller input shape, so a selection set could ask for fields the answer never carried. Check any selection set on this
mutation against `schema/generated/shop.graphql`.

### Removing a draft-cart item takes the item in the path

See **Draft cart item removal** in section 4. `DELETE /api/admin/carts/{id}/items` became
`DELETE /api/admin/carts/{cart_id}/items/{id}` (`{id}/items/{item_id}` in v3.0.0-beta1; the URL is the same), and the body is no longer read.

### Private downloadable files no longer advertise a storage URL

The admin API returns an empty string for a private downloadable file's URL, and the storefront returns `null`. The old
value was a `/storage/...` URL that served nothing — the file lives on the `private` disk, which defines no public URL —
and it disclosed the private storage path. Fetch a sample through `GET /api/downloadable/download-sample/{type}/{id}`.
A client that rendered the URL as a link must stop doing so; nothing was ever downloadable there.
Paid files without a public URL answer the same way, and existing files stay where they are.

### Some invalid input is now refused instead of reaching the database

Customer and address fields longer than their column are refused with `422` naming the field. They previously reached a
`varchar(255)` column and produced a database error or a silently truncated value. A client that relied on truncation
needs to shorten the value itself.

A street address is limited to 255 characters across all its lines. Admin search terms must fit within 255 characters and be unique within a channel and locale, and admin product and configuration uploads that fail core validation answer `422` over REST.

### The Bagisto 2.4 compatibility path is gone

The package requires **Bagisto 2.5**. The 2.4-only admin theme resources were removed; the 2.5 theme endpoints described
in section 6 are unchanged. If a store is still on 2.4, keep the package at its 2.4-compatible release.

### From beta1 to beta2: statuses and bodies

v3.0.0-beta2 changes the statuses and error bodies below. The renames of the same release are in [section 9](#from-v300-beta1-to-v300-beta2).

**Answer shapes**

| Operation | beta1 | beta2 |
|---|---|---|
| `GET /api/shop/gdpr-status`, `/eu-withdrawal-status`, `/store-config`, `/theme`, `/url-resolver`, `/search-redirect` | `200` with a list of one record | `200` with the record |

**Refused fields answer `422`**

A missing or invalid field answered `400` on the operations below and now answers `422`, as the rest of the API does. The `detail` text is unchanged. A refusal by a rule of the store keeps `400`.

| Operation | Refusal | beta1 | beta2 |
|---|---|---|---|
| `POST /api/shop/contact-us` | Any missing or invalid field | `400` | `422` |
| `POST /api/shop/customers` | Missing or invalid field, password mismatch, email already registered | `400` | `422` |
| `POST /api/shop/customer/login` | Missing or malformed email or password | `400` | `422` |
| `PUT /api/shop/customer/profile` | Invalid or taken email, missing or wrong current password, password mismatch, invalid phone, gender or image | `400` | `422` |
| `POST`, `PUT`, `DELETE /api/shop/customer-addresses` | Missing required field or address id | `400` | `422` |
| `POST /api/shop/cart/items` | Missing `productId`, invalid quantity, missing or invalid grouped, booking or customizable option, invalid file token | `400` | `422` |
| `PUT /api/shop/cart/items/{id}` | Missing or zero quantity | `400` | `422` |
| `POST /api/shop/cart/items/mass-delete`, `/cart/items/move-to-wishlist` | Missing item ids | `400` | `422` |
| `POST /api/shop/cart/coupon` | Missing `couponCode` | `400` | `422` |
| `POST /api/shop/cart/estimate-shipping` | Incomplete address | `400` | `422` |
| `POST /api/shop/customizable-option-files` | Option that takes no file, or a refused file | `400` | `422` |
| `POST /api/shop/compare-items`, `POST /api/shop/wishlists`, `/wishlists/toggle` | Missing `productId` | `400` | `422` |
| `POST /api/shop/wishlists/{id}/move-to-cart` | Quantity below one | `400` | `422` |
| `POST /api/shop/reviews`, `PATCH /api/shop/reviews/{id}` | Missing title, comment or product, invalid rating or attachment | `400` | `422` |
| `POST /api/shop/gdpr-requests` | Missing or invalid type, missing message | `400` | `422` |
| `POST /api/shop/newsletters`, `/newsletters/unsubscribe` | Missing or invalid email or token | `400` | `422` |
| `POST /api/shop/returns` | Missing agreement, invalid field, package condition, order, item, quantity, custom field or image | `400` | `422` |
| `POST /api/shop/return-messages` | Missing return id, invalid image | `400` | `422` |
| `GET /api/shop/return-messages` | Missing `return_id` | `404` | `422` |
| `GET /api/shop/return-reasons` | Unknown `resolution_type` | `400` | `422` |
| `POST /api/admin/carts/{id}/items`, `PUT /items`, `/addresses`, `/shipping-methods`, `/payment-methods`, `/coupon` | Missing product, quantities, address, method or coupon code | `400` | `422` |
| `POST /api/admin/carts/{id}/coupon` | The coupon is already applied to the cart | `400` | `409` |
| `POST /api/admin/catalog/products/mass-delete`, `/mass-update-status` | Empty `indices`, `value` not 0 or 1 | `400` | `422` |
| `GET /api/admin/dashboard/stats`, `/reporting/*` | Unknown `type` | `400` | `422` |
| `POST /api/admin/transactions` | Amount of zero or less, or above the invoice total | `400` | `422` |
| `POST /api/admin/rma/messages` | Invalid image | `400` | `422` |

The GraphQL mutations of the same operations report the same messages in `errors[]` as before; GraphQL carries no HTTP status for them.

**Problem titles**

`title` is now the reason phrase of the status. Every `InvalidInputException` answer carried `Bad Request` before, whatever its status.

| Status | beta1 `title` | beta2 `title` |
|---|---|---|
| `400` | `Bad Request` | `Bad Request` |
| `404` | `Bad Request` | `Not Found` |
| `409` | `Bad Request` | `Conflict` |
| `422` | `Bad Request` | `Unprocessable Content` |
| `429` | `Bad Request` | `Too Many Requests` |
| `500` | `Bad Request` | `Internal Server Error` |

**Removed class**

`Webkul\BagistoApi\Exception\ValidationException` is removed. It was thrown once and mapped to `400`. Throw `InvalidInputException` with the status the refusal needs. A published `config/api-platform.php` that still lists the class under `exception_to_status` keeps working, because the entry is only a class name; republish the config to drop it.

**Error bodies of the storefront key, token, throttle and channel checks**

These refusals are answered by middleware, before any operation runs. They carried `message` and `error` only; they now also carry `type`, `title`, `status` and `detail`, so one parser reads every error. `message` and `error` are unchanged. Three extra keys were snake_case and are camelCase now, as every other field of the API is.

| Body key | beta1 | beta2 |
|---|---|---|
| The header to send, with `missing_key` and `invalid_channel` | `header_name` | `headerName` |
| The kind of key expected, with `missing_key` | `key_type` | `keyType` |
| Seconds to wait, with the storefront key's `rate_limit_exceeded` | `retry_after` | `retryAfter` |
| Problem fields on a middleware refusal | absent | `type`, `title`, `status`, `detail` |

The `Retry-After` header is unchanged; read the wait from it and no body key is needed.

**GraphQL codes of the storefront key check**

`errors[].extensions.code` on `POST /api/graphql` now carries the same lowercase code as the top-level `error`, as every other error of the API does. The top-level `error` is unchanged.

| Refusal | beta1 `extensions.code` | beta2 `extensions.code` |
|---|---|---|
| The `X-STOREFRONT-KEY` header is missing | `UNAUTHENTICATED` | `missing_key` |
| The key is unknown, inactive, expired or not allowed from the address | `UNAUTHENTICATED` | `invalid_key` |
| The key's rate limit is exceeded | `RATE_LIMITED` | `rate_limit_exceeded` |

**GraphQL codes of a missing or forbidden record**

A GraphQL answer is `200` whatever went wrong, so the status is in `errors[].extensions.status` and a machine-readable code in `errors[].extensions.code`. beta1 sent both for a token or key refusal only. A missing record, a record of another account and a read the admin role does not allow now carry them too, with the lowercase codes below. The storefront item queries resolved by id (`product`, `category`, `country`, `channel`, `currency`, `locale`, `attribute`, `wishlist`, `gdprRequest` and the others) reported a missing record with `extensions.status` `400`; read `404`, or better the code. Messages and `data` are unchanged.

| Refusal | Where | beta1 `extensions` | beta2 `extensions` |
|---|---|---|---|
| The record does not exist | Storefront item queries resolved by id | `status: 400`, no `code` | `code: not_found`, `status: 404` |
| The record does not exist | Every other storefront and admin operation | no `code`, no `status` | `code: not_found`, `status: 404` |
| The record belongs to another account, or the admin role lacks the permission | Both surfaces | no `code`, no `status` | `code: forbidden`, `status: 403` |
| The operation needs a customer or cart token and none was sent | Storefront operations that check the caller themselves | no `code`, no `status` | `code: unauthenticated`, `status: 401` |

**Status of a refused storefront key**

An invalid key answered `403` over REST and `401` over GraphQL. Both transports answer `401` now, so `401` means "send a usable key" on either. A key that could not be checked because the lookup itself failed, during a database outage for example, was refused as invalid; it now answers `503` with `Retry-After`, because the key may be perfectly valid. Do not discard a key on `503`.

| Refusal | Transport | beta1 | beta2 |
|---|---|---|---|
| Key unknown, inactive, deleted or expired | REST | `403 invalid_key` | `401 invalid_key` |
| Key unknown, inactive, deleted or expired | GraphQL | `401 invalid_key` | `401 invalid_key` |
| The key lookup failed | REST | `403 invalid_key` | `503 key_unverifiable`, `Retry-After: 30`, `retryAfter: 30` |
| The key lookup failed | GraphQL | `401 invalid_key` | `503 key_unverifiable`, `Retry-After: 30`, `retryAfter: 30` |
| Key used from an address outside its allowed list | REST | `403 invalid_key` | `403 invalid_key` |
| Key used from an address outside its allowed list | GraphQL | `401 invalid_key` | `401 invalid_key` |

The last two rows are unchanged and still differ between the transports.

**Success status of an action `POST`**

A `POST` answers `201` only when it creates a record, and `200` otherwise. beta1 had no rule: the storefront answered `201` for almost every action and the admin API `200` for most. A client that checks for `201` exactly has to follow the table; one that accepts any `2xx` needs no change. Bodies are unchanged.

| Operation | beta1 | beta2 |
|---|---|---|
| `POST /api/shop/customer/login`, `/logout`, `/social-login`, `/forgot-password`, `/reset-password`, `/verification-email`, `/verify-account`, `/verify-token` | `201` | `200` |
| `POST /api/shop/cart/addresses`, `/cart/shipping-methods`, `/cart/payment-methods`, `/cart/coupon`, `/cart/estimate-shipping`, `/cart/merge` | `201` | `200` |
| `POST /api/shop/cart/items/mass-delete`, `/cart/items/move-to-wishlist` | `201` | `200` |
| `POST /api/shop/cart/payments/initiate`, `/cart/payments/confirm` | `201` | `200` |
| `POST /api/shop/customer-orders/{id}/cancel`, `/customer-orders/{id}/reorder` | `201` | `200` |
| `POST /api/shop/returns/{id}/cancel`, `/close`, `/reopen` | `201` | `200` |
| `POST /api/shop/wishlists/toggle`, `/wishlists/{id}/move-to-cart` | `201` | `200` |
| `POST /api/shop/contact-us`, `/newsletters/unsubscribe` | `201` | `200` |
| `POST /api/admin/carts/{id}/addresses`, `/shipping-methods`, `/payment-methods`, `/coupon` | `201` | `200` |
| `POST /api/admin/orders/{id}/cancel`, `/orders/{order_id}/refunds/preview` | `201` | `200` |
| `POST /api/admin/eu-withdrawals/{id}/decline`, `/mark-refunded`, `/resend-confirmation` | `201` | `200` |
| `POST /api/admin/rma/requests/{id}/reopen`, `/update-status` | `201` | `200` |
| `POST /api/admin/rma/{reasons,statuses,rules,custom-fields}/mass-delete`, `/mass-update-status` | `201` | `200` |
| `POST /api/admin/appearance/sections/reorder`, `/sections/{id}/draft`, `/sections/{id}/status` | `201` | `200` |
| `POST /api/admin/appearance/themes/{code}/activate`, `/sections/publish`, `/sections/discard` | `201` | `200` |
| `POST /api/admin/catalog/products/{id}/copy`, `/marketing/cart-rules/{id}/copy` | `200` | `201` |

Unchanged at `201`, because the answer is a new record: every `POST` to a collection (`/customers`, `/cart`, `/cart/items`, `/reviews`, `/returns`, `/return-messages`, `/gdpr-requests`, `/newsletters`, `/eu-withdrawals`, `/guest-eu-withdrawals`, `/customizable-option-files` and the admin collections), `POST /cart/place-order`, and in the admin API `/carts/{id}/items`, `/carts/{id}/place-order`, `/orders/{id}/reorder`, `/customers/{customer_id}/draft-carts`, `/appearance/sections/{id}/duplicate`, `/appearance/sections/{id}/media`, the downloadable uploads and coupon `generate`. Unchanged at `200`: the admin `/auth/*` calls (`/auth/login` answers `202` with a two-factor challenge), the other mass actions, `send`, `send-duplicate`, sitemap `generate`, `set-default`, `process`, `gdpr-download-data`, `update-rates`, `POST /configuration`, the data transfer actions, and on the storefront `/customer/logout-all`, `/customer/refresh`, `/gdpr-requests/{id}/revoke` and `/image-searches`.

**Default page size**

Every list returns 10 records when the page size is left out. The lists below returned 30. A client that relied on the first 30 has to send `per_page=30` or `first: 30`; the cap stays 50.

| List | beta1 default | beta2 default |
|---|---|---|
| `GET /api/shop/products`, GraphQL `products` | 30 | 10 |
| `GET /api/shop/reviews`, `GET /api/shop/products/{product_id}/reviews`, GraphQL `productReviews` and the reviews of a product | 30 | 10 |
| `GET /api/admin/products` (the product picker), GraphQL `adminProducts` | 30 | 10 |
| `GET /api/shop/eu-withdrawals`, GraphQL `euWithdrawals` | 30 | 10 |
| GraphQL `compareItems`, `wishlists`, `gdprRequests`, `customerOrderShipmentItems` | 30 | 10 |
| GraphQL `attributes`, `categoryAttributeFilters` and the related, up-sell and cross-sell products of a product | 30 | 10 |

**Refused cart, checkout and wishlist writes**

A write that core refused, or that failed while the totals were collected, was thrown as `OperationFailedException`, which carries no status, so REST answered `500` and monitoring counted a refused request as a server error. These paths answer `422` now. Over GraphQL the message is unchanged; the category of the error, where the server exposes it, is `invalid_input` instead of `operation_failed`.

| Operation | Refusal | beta1 | beta2 |
|---|---|---|---|
| `POST /api/shop/cart/items` | Core did not add the product | `500` | `422` |
| `DELETE /api/shop/cart/items/{id}` | Core did not remove the item, or the removal failed | `500` with the exception message | `422` with "Failed to remove cart item" |
| `POST /api/shop/cart/items/mass-delete`, `/cart/items/move-to-wishlist` | The removal or the move failed | `500` | `422` |
| `POST`, `DELETE /api/shop/cart/coupon` | Applying or removing the coupon failed | `500` | `422` |
| `POST /api/shop/cart/estimate-shipping` | The estimate failed | `500` | `422` |
| `POST /api/shop/cart/addresses`, `/cart/shipping-methods`, `/cart/payment-methods`, `/cart/place-order` | The step failed for a reason that is not already a `4xx` | `500` | `422` |
| GraphQL `toggleWishlist` on a product already listed | The item is removed and reported as an error | `operation_failed` | `invalid_input` |

On these paths an unexpected exception is reported to the log and answered with a translated message ("Failed to save address", "Failed to create order", "Coupon code can't be applied." and so on); beta1 sent the text of the exception. A refusal that the API raises with its own status and message, such as a coupon that is invalid or a minimum order amount that is not met, is unchanged.

`Webkul\BagistoApi\Exception\OperationFailedException` stays in the package and still answers `500`, for a package that throws it for a failure of the server's own.

**Results that carried `success: false`**

Thirteen results answered `200` (or `201`) with `success: false` and a message, so a client had to check a field as well as the status. They are HTTP errors now, as a refused login became in section 7b, and over GraphQL they are entries in `errors[]` with `data` null instead of a payload. A successful answer is unchanged and still carries `success: true`.

| Operation | Refusal | beta1 | beta2 |
|---|---|---|---|
| `POST /api/shop/customer/logout`, `deleteCurrentCustomerSession` | No customer token, or its session has ended | `201`, `success: false` | `401` |
| `POST /api/shop/customer/logout`, `deleteCurrentCustomerSession` | The logout itself failed | `201`, `success: false` | `500` |
| `POST /api/shop/customer/reset-password`, `resetCustomerPassword` | A field is missing or invalid, the passwords differ | `201`, `success: false` | `422` |
| `POST /api/shop/customer/reset-password`, `resetCustomerPassword` | The token is invalid or expired, or no customer has the email | `201`, `success: false` | `422` |
| `POST /api/shop/customer/reset-password`, `resetCustomerPassword` | The reset itself failed | `201`, `success: false` | `500` |
| `POST /api/shop/customer/verify-account`, `confirmCustomerVerification` | The token is missing, unknown or already used | `201`, `success: false` | `422` |
| `POST /api/shop/customer/verification-email`, `resendCustomerVerification` | The email is missing or invalid | `201`, `success: false` | `422` |
| `POST /api/shop/customer/verification-email`, `resendCustomerVerification` | The email could not be sent | `201`, `success: false` | `500` |
| `POST /api/shop/customer/social-login`, `createSocialCustomerSession` | See the codes below | `201`, `success: false`, `code` | `401`, `403` or `422` with `error` |

A refused social login carried an upper-case `code` in the payload. The code is now lowercase, in `error` over REST and in `errors[].extensions.code` over GraphQL:

| beta1 `code` | beta2 `error` | beta2 status |
|---|---|---|
| `SOCIAL_TOKEN_REQUIRED` | `social_token_required` | `422` |
| `PROVIDER_NOT_SUPPORTED` | `provider_not_supported` | `422` |
| `PROVIDER_DISABLED` | `provider_disabled` | `403` |
| `SOCIAL_PROVIDER_NOT_CONFIGURED` | `social_provider_not_configured` | `403` |
| `ACCOUNT_INACTIVE` | `account_inactive` | `403` |
| `SOCIAL_TOKEN_INVALID` | `social_token_invalid` | `401` |
| `SOCIAL_TOKEN_AUDIENCE` | `social_token_audience` | `401` |
| `SOCIAL_EMAIL_REQUIRED` | `social_email_required` | `401` |

Two results keep `success: false`, because they are an answer and not a refusal: `POST /api/shop/cart/payments/confirm` while the payment is still pending (`paymentStatus: pending`, no order yet), which a client polls, and `POST /api/shop/customer-orders/{id}/cancel` when core declines to cancel the order.
