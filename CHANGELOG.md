# CHANGELOG for v3.0

This changelog consists of the bug & security fixes and new features being included in the releases listed below.

## **v3.0.0-beta2 (27th of December 2026)** - *Release*

- The package version is `3.0.0-beta2`: the OpenAPI documents report it in `info.version`, and the install command in the README, `AGENTS.md` and `UPGRADE.md` names it. `UPGRADE.md` gathers every breaking change since v3.0.0-beta1 in one table, with what a client has to change. The authentication guide shows the error body the token checks answer since this release, a problem document, where it still showed the two-field body of v3.0.0-beta1.

- **Not breaking.** A package can now add an API surface of its own beside the storefront and the admin API. `OpenApi\ApiSurfaces::register('pos', '/api/pos', 'Bagisto POS API')` keeps the paths below that prefix out of the storefront document, gives the surface a document of its own (`OpenApiFactoryInterface` with `['endpoint' => 'pos']`), and makes `bagisto-api-platform:export-schema` write `openapi-pos.json` beside the two it wrote. Until now every path outside `/api/admin` was folded into the storefront document, and a package that removed its own paths from that document made the export stop with "schema(s) not reachable from any path — the surface filter leaked". The API's own documents are unchanged. The GraphQL export still writes the storefront and admin schemas only.

- **Not breaking.** `GET /api/admin/rma/requests/images/{id}` serves the image to a client that asks for an image. The operation declared `application/octet-stream` as its only format, so `Accept: image/png`, `image/*` (what an image loader sends) and `application/json` were answered `406 Not Acceptable`, and a refusal on the route was a `406` as well instead of its `401`, `403` or `404`. The route now also accepts the image types, `image/*` and `application/json`; the answer is still the stored file with its own content type. `Accept: application/octet-stream` and `*/*` work as before.

- **Not breaking.** `php artisan bagisto-api-platform:optimize` no longer stops with a stack trace when one of Laravel's caches cannot be built. On a store whose configuration holds a closure, as Bagisto SaaS v2.5.1 and later does, `config:cache` threw and the command ended before the routes and the API metadata were cached. Each cache is now built on its own: one that fails is named with the reason and the command to run for the full error, the others are built, and the command ends successfully once the route cache exists and the metadata is warm. A missing route cache still fails the command.

- **Breaking for a GraphQL client that reads `extensions.status`.** A GraphQL error for a missing record, a record of another account, a read the admin role does not allow or a missing token now carries `extensions.code` and `extensions.status`: `not_found` and `404`, `forbidden` and `403`, `unauthenticated` and `401`. They carried neither, so a client had to match the message. The storefront item queries (`product`, `category`, `country`, `wishlist`, `gdprRequest` and the others resolved by id) reported a missing record with `extensions.status` `400`; it is `404` now. Messages are unchanged.

- **Not breaking.** A refusal the API answers with a status below `500` is no longer written to the log. `AuthenticationException`, `AuthorizationException`, `ResourceNotFoundException` and `InvalidInputException` implement API Platform's HTTP exception interface, which Laravel's handler does not know, so every `401`, `403`, `404`, `409` and `422` was logged at `ERROR` level with a stack trace. A `500` and any exception that is not an HTTP refusal are reported as before.

- **Not breaking.** A package can substitute its own attribute model again. The API registered `Models\CoreAttribute` for the attribute contract once every provider had booted, whatever was registered before, so the tenant-aware model of a multi-tenant layer such as Bagisto SaaS was replaced and every tenant read every attribute. The API model is now registered only while the contract still resolves to core's `Webkul\Attribute\Models\Attribute`; a model registered through Concord (`registerModel()` or a module's `$models`) is kept. Extend `CoreAttribute` in such a model to keep the API's locale memo.

- **Security.** `POST /api/graphql` now serves the storefront schema only. The package bound its scoped storefront entrypoint before API Platform registered its own, which replaced it, so the storefront endpoint served the admin schema as well: admin types answered introspection (`__type(name: "AdminCustomer")`), admin queries were validated, and an unknown field was answered with admin names ("Did you mean createAdminCmsPage"). The admin operations still refused a caller without an admin token, so no admin data was read this way. The entrypoint is now decorated, which holds whatever the order of the providers, and the tests run against the scoped schema too. A client or code generator that introspected `/api/graphql` for the admin types has to use `POST /api/admin/graphql`, the endpoint that authenticates them.

- The remaining cart and checkout catch blocks no longer send the text of an unexpected exception to the client. Applying or removing a coupon, moving items to the wishlist, the shipping estimate, saving the checkout address, shipping method and payment method, placing the order and removing several cart items report the exception and answer `422` with a translated message. A refusal the API or core raises as an HTTP error keeps its own status and message.

- A request body that cannot be read answers `422` with the title `Unprocessable Content`, the title every other `422` carries. It read `Unprocessable Entity`.

- **Breaking for generated clients and Postman requests.** Two admin paths name their variables as every other nested record does: `DELETE /api/admin/carts/{cart_id}/items/{id}` (was `{id}` and `{item_id}`) and `PUT`, `DELETE /api/admin/catalog/attributes/{attribute_id}/options/{id}` (was `{option_id}`). The URLs are unchanged.

- The admin GraphQL queries accept their filter arguments in camelCase: `adminOrders(dateFrom:, grandTotalFrom:)`, `channelCode`, `adminId` and every other argument that was snake_case only. camelCase is the documented spelling. The snake_case spelling keeps working in v3.0, is marked `@deprecated` in the schema and is removed in v3.1, so nothing breaks in this release. `adminSettingsUserSessions(admin_id:)` is no longer required by the schema, since either spelling may carry it; a query without it answers not found.

- **Breaking.** A refused logout, password reset, account verification, verification email and social login is an HTTP error instead of a `2xx` answer with `success: false`: `401` for a logout without a customer token, `422` for a missing or invalid field or an invalid or expired token, `500` when the operation itself failed, and `401`, `403` or `422` for a social login. Over GraphQL the refusal is in `errors[]`. The social login codes are lowercase and move from `code` in the payload to `error` (`extensions.code` over GraphQL): `PROVIDER_DISABLED` is `provider_disabled`, and so on.

- **Breaking.** A cart, checkout or wishlist write that core refuses answers `422` instead of `500`: adding, removing and moving cart items, applying and removing a coupon, the shipping estimate and the checkout steps. The 14 places that threw `OperationFailedException` throw `InvalidInputException` with `422`; the class remains for packages and still answers `500`.

- Removing a cart item that fails no longer sends the text of the exception to the client. The failure is reported to the log and the answer carries the translated "Failed to remove cart item".

- **Breaking.** Every list returns 10 records when `per_page`, `first` and `last` are left out. The product and product review lists over REST and GraphQL, the admin product picker (`GET /api/admin/products`), the EU withdrawal list and the GraphQL lists `compareItems`, `wishlists`, `gdprRequests`, `customerOrderShipmentItems`, `attributes`, `categoryAttributeFilters` and a product's related products returned 30. Send `per_page=30` or `first: 30` to keep the old page; the cap of 50 is unchanged.

- **Breaking for generated clients and saved Postman folders.** The storefront OpenAPI tag `Wishlist` is `Wishlists`. The rule for tags now reads "plural where the noun names records", which the other tags already satisfy, so `Cart`, `Checkout`, `Search` and the rest keep their names.

- **Breaking.** Three resource short names follow their neighbours: `Logout` is `CustomerLogout`, `ProductImages` is `ProductImage` and `ProductVideos` is `ProductVideo`. The GraphQL types `ProductImages`, `ProductVideos` and their `CursorConnection`, `Edge` and `PageInfo` types are renamed with them, and the item queries `productImage(id:)` and `productVideo(id:)` appear, which the plural name had hidden. The REST paths and the `productImages` and `productVideos` queries keep their names.

- **Breaking.** An action `POST` answers `201` only when it creates a record and `200` otherwise. 52 actions that answered `201` now answer `200`: the storefront sign-in family, the cart's address, method, coupon, estimate, merge, mass-delete, move and payment calls, order cancel and reorder, the return and wishlist actions, contact us and newsletter unsubscribe, and in the admin API the draft cart's address, method and coupon calls, order cancel, refund preview, the EU withdrawal, RMA and appearance actions. `POST /api/admin/catalog/products/{id}/copy` and `/marketing/cart-rules/{id}/copy`, which return a new record, answer `201` instead of `200`. Bodies are unchanged. `UPGRADE.md` section 10 lists every operation.

- **Breaking.** An unknown, inactive, deleted or expired storefront key answers `401 invalid_key` over REST, as it already did over GraphQL. It answered `403`. A key used from an address outside its allowed list still answers `403` over REST.

- **Breaking.** A storefront key that could not be checked because the lookup failed answers `503` with the code `key_unverifiable`, a `Retry-After` header and `retryAfter` in the body, over REST and GraphQL. It was refused as an invalid key (`403` over REST, `401` over GraphQL), which told a client to discard a key that may be valid.

- **Breaking.** The storefront key check on `POST /api/graphql` sends the lowercase codes `missing_key`, `invalid_key` and `rate_limit_exceeded` in `errors[].extensions.code`, the values the top-level `error` already carried. It sent `UNAUTHENTICATED` and `RATE_LIMITED` there, the only upper-case codes in the API.

- **Breaking.** The refusals answered before an operation runs, by the storefront key check, the admin and customer token checks, the request throttles and the `X-Channel` check, now carry the problem fields `type`, `title`, `status` and `detail` beside `message` and `error`, so a client needs one error parser. Their extra keys `header_name`, `key_type` and `retry_after` are renamed `headerName`, `keyType` and `retryAfter`. `Support\ProblemBody::make()` and `ApiAuthException::toProblemBody()` build the body for a package's own middleware.

- **Breaking.** A missing or invalid field now answers `422` on every operation. Contact us, registration, login, the profile, addresses, the cart, wishlist, compare, reviews, GDPR requests, the newsletter and returns on the storefront, and the draft cart, product mass actions, dashboard and report types and transactions in the admin API, answered `400` for it. `GET /api/shop/return-messages` without `return_id` answers `422` instead of `404`. `400` remains for a request a rule of the store refuses. `UPGRADE.md` section 10 lists the operations.

- **Breaking.** Applying a coupon that is already on an admin draft cart answers `409` instead of `400`, and `Exception\ValidationException`, which only that refusal used, is removed along with its `exception_to_status` entry.

- **Breaking.** The `title` of a problem document thrown as `InvalidInputException` is the reason phrase of its status, so a `422` reads `Unprocessable Content` and a `409` `Conflict`. It read `Bad Request` for every status.

- The action paths named by a noun, `/cart/coupon`, `/cart/addresses`, `/cart/shipping-methods`, `/cart/payment-methods` and the sign-in family on both surfaces, stay as they are in v3.0.0. `UPGRADE.md` section 9 lists them as settled exceptions to the verb rule.

- **Breaking.** Four storefront paths are renamed so that a kind of record has a path of its own: `GET /api/shop/categories/tree` is `/category-tree`, `GET /api/shop/categories/attributes` is `/category-attributes`, and `POST /api/shop/eu-withdrawals/guest` and `GET /api/shop/eu-withdrawals/guest/{uuid}` are `/guest-eu-withdrawals` and `/guest-eu-withdrawals/{uuid}`. The old paths are gone. The admin paths and the GraphQL operations are unchanged.

- **Breaking.** `GET /api/shop/gdpr-status`, `/eu-withdrawal-status`, `/store-config`, `/theme`, `/url-resolver` and `/search-redirect` now answer the record as a JSON object. They answered a list that held one record, so a client had to read `[0]` on these six reads and on no other single record. The GraphQL queries are unchanged.

- `UPGRADE.md` now names the admin panel permission keys as the code has them, `settings.api.tokens`, `settings.api.sessions` and `settings.api.audit` with their children. It gave them as `settings.api_tokens`, `settings.api_sessions` and `settings.api_audit`, which no role can be granted. A new table lists the 2.4 `integration.*` menu and permission keys beside the keys that replace them.

- `UPGRADE.md` section 9 lists the operations that do not follow the naming conventions: single records answered as a list, qualifier paths, actions named by a noun, actions that answer `200`, path variables, GraphQL argument casing, the lists that return 30 records by default and the operations that answer `400` for a refused field.

- `AGENTS.md` is corrected where it disagreed with the code: `ValidationException` answers `400`, not `422`; the install command names the beta version; the provider concerns are `Registers*`; the page size and action status exceptions are stated; and the two REST error bodies, the namespace rule that decides a resource's surface and the handling of a bearer the API did not issue are written down.

- The package now ships a `LICENSE` file with the MIT licence its `composer.json` and README declare.

- The storefront key refusals (`missing_key`, `invalid_key`, `rate_limit_exceeded`) are translated, over REST and GraphQL, in all 23 locales. The English messages, the statuses and the bodies are unchanged.

- A storefront key that cannot be checked because the lookup failed is now refused with a fixed message, and the failure is reported to the log. The answer used to carry the text of the exception, which could name the database host or a table.

- A package can now state who may call its storefront operations in the OpenAPI document. `OperationAccess::registerShopPaths()` and `registerShopOperations()` give a path or an operation one of the API's access levels, and `defineShopAccess()` adds a level with a security scheme of the package's own, such as a till agent token. Until now every path the API did not know was documented as needing the storefront key only. The API's own documents are unchanged.

- `OwnedResourceRefusal::forOwner()` and `ownerIsAnother()` build the `403` or `404` refusal from an owner id, so a package that reads through repositories answers a foreign record as the API does. `make()` needed an Eloquent builder, which left such a package only `forbidden()`.

- `AcceptsCamelCaseWrites` now lives in `Webkul\BagistoApi\Dto\Concerns`, where storefront classes can use it without importing from the admin tree. `Webkul\BagistoApi\Admin\Dto\Concerns\AcceptsCamelCaseWrites` stays and uses it, so a class that imports the old name keeps working.

- Removed `Serializer\InvalidInputExceptionNormalizer` and `Serializer\BagistoApiExceptionSerializer`. Nothing registered or called either class, so no response changes; the first described a `400` body with an `error` field that the API never sent.

## **v3.0.0-beta1 (25th of December 2026)** - *Release*

- **Breaking.** `DELETE /api/admin/carts/{id}/items` now takes the item in the path, as `DELETE /api/admin/carts/{id}/items/{item_id}`, and no longer reads `cartItemId` from the request body. RFC 9110 gives a DELETE body no defined semantics, so proxies and clients are free to drop it. The GraphQL `removeItemAdminCart` mutation is unchanged and still takes `cartItemId`.

- **Breaking.** A request without a usable token now answers `401`, over REST and GraphQL, on every storefront and admin operation that needs one. Orders, invoices, shipments, returns, reviews, wishlist, compare, purchased downloads, GDPR requests and withdrawals answered `403` before; the cart's shipping methods, its payment methods and an unknown cart token answered `404`.

- **Breaking.** A signed-in customer asking for another customer's record, and an admin asking for another admin's API token or session without the permission for it, now receives `403` where the API answered `404`. A record that does not exist stays `404`, and so does a saved address that does not exist, which answered `403` before.

- A guest cart token asking for an order or a payment it does not hold still receives `404`, not `403`. A guest token is free to obtain, so a `403` would tell anyone which ids exist.

- **Breaking.** Adding to a cart with an unknown or spent guest token now answers `401`. It used to create a new cart without saying so. Create a cart with `POST /api/shop/cart` or the `createCart` mutation and use its `cartToken`.

- A signed-in customer naming an item of another customer's cart now receives `403`, where the request was refused with `400` or did nothing. Returns and Stripe payment confirmations that name another customer's order or cart also answer `403`.

- Updating a profile other than your own answers `403` instead of `401`.

- The purchased download refusal has a new `error` value, `forbidden`, for another customer's purchase.

- LinkedIn social login can now be switched on. The token verifier read `enable_linkedin-openid`, a setting that does not exist, so `linkedin` always answered `PROVIDER_DISABLED`; it now reads `enable_linkedin`, the field the admin panel writes.

- A downloadable product's private file and sample no longer report a `/storage/...` URL that serves nothing and discloses the private storage path. The admin `fileUrl` is empty and the shop one is `null`; a sample is fetched through `GET /api/downloadable/download-sample/{type}/{id}`.

- A downloadable file uploaded through the admin API is now stored where the panel reads it, `products/{id}/downloadable-links` and `downloadable-samples`, instead of a directory of its own that the panel never looks in.

- A review attachment uploaded through the API is now stored in `reviews/{id}`, the directory the admin panel reads, instead of `review/{id}`.

- Updating a review that does not exist now answers through the API error envelope instead of a bare 404, and a review and its attachments are saved in one transaction, so a failed attachment no longer leaves the review saved.

- Checkout, the coupon paths and the shipping estimate now answer 422 when collecting the totals empties the cart, instead of failing on a cart that is no longer there. The estimate response again carries the address it was quoted for.

- Attribute values written through the API are stored against the store's default channel. They were written against the literal code `default`, read from a setting that does not exist, so a store whose default channel is named anything else read them back empty.

- Customer and address fields are refused with 422 when they are longer than the column, instead of reaching the database and failing there.

- A configuration file uploaded through the admin API is stored once, in `configurations`, instead of being stored twice and leaving the first copy behind.

- An external downloadable sample no longer leaves a temporary file behind after every download, and a sample with no URL answers 404 instead of failing.

- `createCustomerReturn` (GraphQL) and a JSON `POST /api/shop/returns` now accept `images`, a list of base64 data URIs, as evidence for the return. The file types allowed in the return settings apply.

- Added `customerImageUrl` to `ProductReview` (GraphQL `productReviews`), the reviewer's profile image URL, or `null` for a guest review or a customer without an image.

- `customerSessions` (GraphQL) and `GET /api/shop/customer/sessions` now also list the customer's logins on the storefront site, after the app sessions, when the store keeps its sessions in the database. Each session has a `source`, `api` or `web`. A web session is listed only: it has a negative `id` and cannot be revoked through the API.

- `storeConfig` now also returns every other setting the 2.4 API exposed: admin reorder, backorders, order number generator and retries, search query lengths, category view, breadcrumbs, footer copyright, weight unit, custom CSS and JavaScript, speculation rules, sitemap, contact details, rich snippets, Magic AI switches, captcha site key, sign up newsletter, address requirements, tax calculation and default destination, store information, GDPR agreement and cookie consent, and the return settings. `productsPerPage` now returns the store's default page size instead of `null`, and `listingMode` and `defaultSortBy` fall back to `grid` and `price-desc`.

- `storeConfig` now returns these settings the 2.4 API exposed: `cartSummary`, `cartPageEnabled`, `miniCartEnabled`, `miniCartOfferInfo`, `buyNowButtonEnabled`, `relatedProductsLimit`, `upSellProductsLimit`, `crossSellProductsLimit`, `socialShareProviders`, `socialShareMessage`, `loginRedirectTo`, `headerOfferTitle`, `headerOfferLinkTitle`, `headerOfferLink`, `orderNumberPrefix`, `orderNumberLength` and `orderNumberSuffix`. `buyNowEnabled` stays and carries the same value as `buyNowButtonEnabled`.

- `storeConfig` now returns `addressAllowedCountries`, the channel's allowed country codes on v2.5.2 and v2.5.3 and an empty list on v2.5.0 and v2.5.1.

- Added `GET /api/shop/url-resolver?path=` (GraphQL `urlResolver(path:)`), which tells a headless storefront what a path is, as the storefront's catch-all route decides it: a category slug, a product URL key, the last segment of a nested category path (a 301) or a URL rewrite with its 301 or 302 target. `type` is `category`, `product`, `redirect` or `home`; a path nothing matches answers `404`, and a category or product outside the channel is not resolved.

- Added `GET /api/shop/search-redirect?query=` (GraphQL `searchRedirect`), which returns the redirect URL set on a search term in *Marketing → Search Terms* for the current channel and locale, and the storefront search engine's "did you mean" `suggestion`; send `suggest=0` (GraphQL `suggest: false`) to skip the suggestion.

- Added `GET /api/shop/compare-attributes` (GraphQL `compareAttributes`), which lists the attributes the storefront compare page shows as rows: the comparable attributes of the attribute families, without name and price.

- Added REST `GET /api/shop/categories/attributes`, which returns the storefront filter panel of a category (`category_id` or `category_slug`), or every filterable attribute when no category is given, with options and the price range. GraphQL `categoryAttributeFilters` gains a `categoryId` argument. An unknown category id answers `404`, and the price range is converted to the requested currency.

- GraphQL `product { configurableConfig }` now returns the option configuration the storefront's option picker reads, as REST `GET /api/shop/products/{id}` does; it was always `null` over GraphQL.

- Checkout now takes the billing VAT id, as the storefront's address step does: `billingVatId` on REST `POST /api/shop/cart/addresses` and on GraphQL `saveAddressCart`. It is validated against the billing country with core's VAT rule (`422` when the format does not match), saved on the cart's billing address only and returned as `billingVatId` by the address step, REST `GET /api/shop/cart/addresses` and GraphQL `cartAddress`.

- The customer order list and detail (REST `GET /api/shop/customer-orders`, `/customer-orders/{id}`, GraphQL `customerOrders`, `customerOrder`) now carry `hasNonCancelableBooking`, true when the order holds an item the customer may not cancel, such as a booking product sold without cancellation. It follows core's own rule, so an app can show the notice the storefront order page shows next to the disabled cancel button. The list reads it for the whole page at once.

- Mobile and headless clients can now pay with every online payment method core ships: Stripe, PhonePe, PayGlocal, PayU, PayPal Standard, Razorpay and PayPal Smart Button. `POST /api/shop/cart/payments/initiate` (GraphQL `initiatePaymentCart`) starts the payment for the method saved on the cart and says how to hand the customer to the gateway: `type: redirect` with `redirectUrl` (Stripe, PhonePe, PayGlocal), `type: form` with `formAction` and `formFields` (PayU, PayPal Standard) or `type: sdk` with `sdkData` (Razorpay, PayPal Smart Button). It also returns a `reference` and, for redirect and form payments, the `successUrl` and `failureUrl` the WebView lands on when the gateway returns. An unsupported store currency or missing gateway credentials answer `422` before the customer pays. Cash on delivery and money transfer keep using `POST /api/shop/cart/place-order`.

- Added `POST /api/shop/cart/payments/confirm` (GraphQL `confirmPaymentCart`), which returns the order of any started payment. Send `reference` after a Stripe, PhonePe, PayGlocal, PayU or PayPal Standard payment: the answer carries the order the gateway's own return placed with `paymentStatus: success`, or `paymentStatus: pending` while no order exists yet. Send `razorpayOrderId`, `razorpayPaymentId` and `razorpaySignature` (or Razorpay's own snake_case names) after a Razorpay payment, or `paypalOrderId` after a PayPal Smart Button payment, and the order is placed paid and invoiced through core's own settlement. The server verifies every payment with the gateway, so nothing the app reports is trusted: a Razorpay order made for another cart, a payment that does not cover the cart, a reused payment, or a PayPal order of another cart or total is refused with `422`. The answer also carries `orderIncrementId`, `status` and `paymentStatus`. Confirming twice returns the same order and never places a second one. A Stripe payment may also be confirmed with its `sessionId`.

- PayPal Standard now returns an API customer to signed API pages instead of core's return page, which reads the cart from a browser session a WebView does not have. The return places the order pending, as the storefront does, and redirects to `successUrl`; the confirmation reports `paymentStatus: pending` until PayPal's IPN records the payment, then `success`. A cancelled payment places no order and redirects to `failureUrl`.

- Storefront product cards (REST `GET /api/shop/products`, GraphQL `products`, and the product embedded in wishlist and compare items) now carry `isSaleable`, `onSale`, `averageRating`, `totalRating` and `reviewsCount`, as the storefront card shows them; GraphQL `product` resolves the same fields. The review figures are loaded with the page, not per product.

- REST `GET /api/shop/products/{id}` now carries `guestCheckout`, `visibleIndividually`, `onSale`, the review summary, `additionalAttributes` (the attributes shown in the storefront's specification table), `customerGroupOffers` (the customer group's quantity offers) and, for a configurable product, `configurableConfig` (the option configuration the storefront's option picker reads).

- REST `GET /api/shop/customer/profile` and GraphQL `customerProfile` now return the customer's group: `customerGroupId`, `customerGroupCode` and `customerGroupName`.

- Customer downloadable products now carry `orderNumber`, the increment ID of the order they were bought with, as the storefront's downloads grid shows it.

- Returnable items (REST `GET /api/shop/returnable-items`, GraphQL) now carry `qtyShipped`, `qtyInvoiced`, `qtyRefunded`, `qtyCanceled` and `orderStatus`.

- Admin customer cart, compare and wishlist items now carry what core's customer panels show: `type`, `isSaleable`, `qtyAvailable` and `isOptionsRequired` on each, and on cart items `cartId`, the incl-tax unit price and row total, `options` and `productImage`.

- Admin order detail (REST `GET /api/admin/orders/{id}`) now carries the totals core's order view shows: `subTotalInclTax`, `shippingAmountInclTax` (each also formatted), `baseShippingAmount`, `baseTaxAmount`, `baseDiscountAmount`, `baseGrandTotalInvoiced` and `baseGrandTotalRefunded`. GraphQL `adminOrderDetail` already exposed the columns.

- Admin GDPR requests now carry `typeLabel` (`Delete` or `Edit`), the label core's GDPR grid shows next to the raw `type`.

- Added RMA file downloads to the admin API, as the admin panel serves them: REST `GET /api/admin/rma/requests/images/{id}` streams a return image inline and REST `GET /api/admin/rma/messages/{id}/attachment` downloads a message attachment under its original name. Both need `sales.rma.requests`, are REST-only binary responses (`Accept: application/octet-stream`), and also serve files stored on the public disk by earlier versions. The `images[].url` of `GET /api/admin/rma/requests/{id}` (GraphQL `adminReturn`) and the `attachmentUrl` of the RMA messages now point at these endpoints instead of a `/storage/...` link that returned 404 for privately stored files; the field names are unchanged.

- Added the RMA create form's order picker through REST `GET /api/admin/rma/requests/orders` and GraphQL `adminReturnableOrders`, reusing core's `OrderRMADataGrid` query: orders that can still have a return opened, with id, increment id, customer name, status, payment method, grand total and date filters. Needs `sales.rma.requests.create`, as core's create route does.

- Added storage for admin API login sessions and API tokens: the `admin_api_sessions`, `admin_api_refresh_tokens`, `admin_api_tokens` and `admin_api_two_factor_challenges` tables, and `token_kind` and `channel` columns on `admin_api_audits` (existing rows that carry a token get `token_kind = integration`). Access tokens and API tokens are ES256-signed JWTs with a `kid` header; `php artisan bagisto-api:jwt-keys` creates the key pair under `storage/app/private/bagisto-api/jwt/` (or reads `BAGISTO_API_JWT_PRIVATE_KEY` / `BAGISTO_API_JWT_PUBLIC_KEY`), `--rotate` makes a new signing key while keeping the old public key for verification, and `--reissue-api-tokens` signs active API tokens again with the current key. `php artisan bagisto-api:prune-admin-tokens`, scheduled hourly, deletes expired refresh tokens, sessions ended more than 30 days ago and retired keys nothing valid is signed with. *Configuration → API → Admin Authentication* sets the access token (5–60 minutes, default 15), refresh token (1–90 days, default 30) and absolute session (1–365 days, default 90) lifetimes, the per-admin and per-API-token rate limits, the password-change revocation switches, no-expiry API tokens and the domain binding mode (`dns` or `origin`).

- Added admin API login with access and refresh tokens, over REST and GraphQL alike: `POST /api/admin/auth/login` (GraphQL `createAdminApiSession`) checks the email and password through core's `admins` provider and returns an ES256 JWT access token, an opaque refresh token, the session, the admin and the role's permissions; `POST /api/admin/auth/refresh` (`refreshAdminApiSession`) rotates both tokens, and a refresh token that was already used revokes the whole session; `POST /api/admin/auth/logout` (`deleteCurrentAdminApiSession`) and `POST /api/admin/auth/logout-all` (`deleteAllAdminApiSession`) end the current session or every session. Login takes an optional `device_name` and `client_type` (`web`, `mobile`, `pos`, `desktop` or `other`). Five failed logins per email and address in a minute lock the login for that minute (429 with `Retry-After`); wrong credentials and inactive admins get core's messages, and Laravel's `Attempting`, `Failed`, `Lockout`, `Login` and `Logout` events fire for the `admin-api` guard. When the admin has two-factor authentication enabled (and set up), login answers `202` with `twoFactorRequired: true` and a single-use `challengeToken` valid for 5 minutes instead of tokens.

- Added admin API two-factor login: `POST /api/admin/auth/two-factor` (GraphQL `verifyTwoFactorAdminApiSession`) exchanges the challenge token and the 6-digit authenticator `code`, or a `backupCode`, for the token pair, through core's `two_factor_authentication()` helper. A code from an already used time window is refused, a backup code is used up, five wrong codes revoke the challenge (`two_factor_challenge_invalid`), and five wrong codes a minute for the same admin are answered with `429`. Expired challenges are deleted by `bagisto-api:prune-admin-tokens`.

- Added admin API password reset: `POST /api/admin/auth/forgot-password` (`requestResetAdminPassword`) sends core's admin reset email and gives the same answer whether or not the email exists; `POST /api/admin/auth/reset-password` (`resetAdminPassword`) sets the new password with the emailed token through core's `admins` password broker, drops the admin's web sessions as core does, and revokes every API session (and every API token when *Revoke API Tokens on Password Change* is on). Each allows five requests a minute per client address (`429` with `too_many_password_requests`).

- Added `PUT /api/admin/account` (GraphQL `updateAdminAccount`), which updates the signed-in admin's name, email and password as the *My Account* screen does, requires `current_password` (`422` with `invalid_current_password` when it is wrong), fires core's `admin.password.update.after` on a password change and answers with `revokedSessions` and `revokedApiTokens`. It needs a login session's access token.

- API sessions are now revoked automatically, whichever screen or endpoint made the change: a password change ends the admin's other sessions when *Revoke Sessions on Password Change* is on (the default) and their API tokens when *Revoke API Tokens on Password Change* is on (off by default); deactivating an admin ends their sessions, while their API tokens are refused until the admin is active again; deleting an admin deletes both. Pending two-factor challenges are revoked by each of these.

- Added admin API sessions: `GET /api/admin/auth/sessions` (`adminSessions`) and `DELETE /api/admin/auth/sessions/{id}` (`deleteAdminSession`) list and revoke the caller's own sessions; `GET /api/admin/settings/users/{id}/sessions` (`adminSettingsUserSessions`) and `GET /api/admin/settings/api-sessions` (`adminApiSessions`) list another admin's or every admin's sessions under the new `settings.api.sessions` ACL key, and `DELETE /api/admin/settings/users/{id}/sessions` (`revokeSessionsAdminSettingsUser`) revokes all of an admin's sessions under `settings.api.sessions.delete`. Each session records its last address, user agent, channel (`rest` or `graphql`) and use, written at most once a minute unless the address changes.

- Added *Settings → API Tokens* to the admin panel: API tokens for server integrations, each acting as one admin user with that admin's role permissions and bound to one domain. The create form takes a name, the admin user (yourself by default), the domain (a URL is reduced to its lower-case host, international names become punycode, IP addresses and wildcards are refused) and an expiry date or, after a confirmation, no expiry (unless *Allow API Tokens Without Expiry* is off). The token is shown once, with a copy button; afterwards only its last characters are kept. The listing shows the admin, domain, expiry, last use, address and channel, status and creator, filterable by each; a token can be renamed and revoked, and revoked tokens stay listed. New ACL keys `settings.api.tokens`, `settings.api.tokens.create` (which also covers renaming), `settings.api.tokens.delete` and `settings.api.tokens.manage_others`; without the last one an admin sees and manages only their own tokens. `php artisan bagisto-api:api-token:create --admin= --name= --domain= [--expires=YYYY-MM-DD|never] [--only-token]` creates one from the console and prints it once. Creating, renaming and revoking fire `bagistoapi.admin.api-token.{create,update,revoke}.before/after` and are written to the audit trail, with the channel `panel` or `cli`.

- Added API token management to the admin API, limited to list, read and revoke (creation stays in the panel and the console): `GET /api/admin/settings/api-tokens` (GraphQL `adminApiTokens`, filters `admin_id`, `status`, `domain`), `GET /api/admin/settings/api-tokens/{id}` (`adminApiToken`) and `DELETE /api/admin/settings/api-tokens/{id}` (`deleteAdminApiToken`; `409` when already revoked), under `settings.api.tokens` / `settings.api.tokens.delete`, and another admin's tokens only with `settings.api.tokens.manage_others`. The token string is never returned.

- Added *Settings → API Sessions* to the admin panel, which lists every admin's login sessions with device name, client type, login and last address and user agent, last use and channel, refresh and absolute expiry and status, filterable by admin, client type and status, and revokes one session or every session of an admin (`settings.api.sessions`, `settings.api.sessions.delete`).

- `GET /api/admin/account` and `adminAccount` now return `tokenKind` (`session` or `api_token`), `tokenId` and `tokenExpiresAt`.

- The Postman admin collection gains an **Auth** folder, in the order a client uses it (login, two-factor, refresh, profile, sessions, revoke a session, logout, logout of every session, forgot and reset password, account update), and **Settings → API Tokens** and **Settings → API Sessions** folders. The login, two-factor and refresh requests, REST and GraphQL, store the tokens in the environment; a login that needs a second factor stores its challenge token in the collection variable `adminChallengeToken`, which the two-factor request sends. A collection-level pre-request script refreshes the access token when its `exp` is less than a minute away, unless `adminApiToken` is set, in which case that token is sent instead.

- Authentication events (login, failed login, lockout, two-factor challenge and wrong code, refresh, refresh token reuse, logout, logout of every session, session revocation, automatic revocation, password reset request and reset, account update and API token domain mismatches) are now written to the admin API audit trail with their token kind and channel, and audited writes now record the token kind and channel of the request.

- *Configuration → API → Admin Authentication* gains a **Login Protection** group (failed logins before the lockout, 3–20, default 5; lockout time, 60–3600 seconds, default 60; two-factor challenge lifetime, 1–15 minutes, default 5; wrong two-factor codes per admin per minute, 3–20, default 5; forgot and reset password requests per address per minute, 1–20, default 5), a **Data Retention** group (days ended sessions are kept, 1–365, default 30; days the API audit history is kept, 0–3650, empty or 0 keeps it forever, falling back to `BAGISTO_API_AUDIT_RETENTION_DAYS`) and, under **Rate Limits**, the requests per minute allowed without a token per address (10–1000, default 60). Each value replaces one that was hard-coded or set only in the package config file, and keeps that value as its default. `bagisto-api:prune-audits` reads the retention setting and is now scheduled daily.

- Added storage for storefront customer login sessions, the groundwork for customer access and refresh tokens: the `customer_api_sessions` and `customer_api_refresh_tokens` tables (sessions belong to one customer and one channel and are deleted with either), ES256 customer access tokens (`typ: customer_access`, `aud: bagisto-shop-api`) signed with the same keys as the admin API's and refused on the admin surface, as admin tokens are refused on the storefront, and rotating refresh tokens with reuse detection. `php artisan bagisto-api:prune-customer-tokens`, scheduled hourly, deletes expired refresh tokens and long-ended sessions. *Configuration → API → Customer Authentication* sets the access token (5–60 minutes, default 15), refresh token (1–90 days, default 30) and absolute session (1–365 days, default 90) lifetimes, the most live sessions per customer (0–100, default 0 for no limit), the login attempts and lockout, the token refreshes per session, the requests per signed-in customer, whether a password change ends the other sessions, and how long ended sessions are kept. Customer login, registration and social login issue these tokens (see below).

- A new migration adds `buy_now_cart_id` to `customer_api_sessions` and `basket_id` to `guest_cart_tokens` so buy-now checkout preserves the shopper's basket on v2.5.1 and later.

- Added storefront customer sessions over REST and GraphQL: `POST /api/shop/customer/refresh` (`refreshCustomerSession`) exchanges a refresh token for a new pair, and a refresh token presented twice ends its whole session; `POST /api/shop/customer/logout-all` (`deleteAllCustomerSession`) ends every session; `GET /api/shop/customer/sessions` (`customerSessions`) lists the customer's live sessions with `isCurrent`, and `DELETE /api/shop/customer/sessions/{id}` (`deleteCustomerSession`) ends one. Login takes an optional `device_name` and `client_type`. Failed logins are limited per email and address, refreshes per session and requests per signed-in customer, each answered with `429` and `Retry-After`. A customer's sessions end when their password changes (unless *Revoke Sessions on Password Change* is off), when it is reset, and when the customer is deactivated or deleted, from any screen.

- Added *Customers → API Sessions* to the admin panel, which lists every customer's storefront login sessions with the customer, device name, client type, channel, login and last address and user agent, last use, refresh and absolute expiry and status, filterable by each, and ends one session or every session of a customer; the customer page shows a card with that customer's live sessions and a button to end them all. Over the API, `GET /api/admin/customers/api-sessions` (GraphQL `adminCustomerApiSessions`, filters `customer_id`, `client_type`, `channel_id`), `GET /api/admin/customers/{id}/api-sessions`, `DELETE /api/admin/customers/api-sessions/{id}` (`deleteAdminCustomerApiSession`) and `DELETE /api/admin/customers/{id}/api-sessions` (`revokeSessionsAdminCustomer`, answering with `revoked`). New ACL keys `customers.api_sessions` and `customers.api_sessions.delete`.

- Storefront authentication events (login, failed login including inactive and unverified accounts, lockout, refresh, refresh token reuse, logout, logout of every session, session revocation by the customer or an admin, and automatic revocation on a password change, reset or deactivation) are now written to the admin API audit trail with the token kind `customer_session`, the customer as the user and, when an admin ended the session, the admin's name.

- Customer login now merges a guest cart: `POST /api/shop/customer/login` takes an optional `guest_cart_token` (GraphQL `guestCartToken`) and, when it still names an open guest cart, merges that cart into the customer's cart in the same transaction as the session, as `POST /api/shop/cart/merge` does, and returns the customer's cart id in the new `cartId` field. A token that names no open guest cart is ignored and `cartId` is `null`. Core's `customer.after.login` fires once afterwards without merging the cart a second time.

- A storefront request whose bearer is a customer access token that is expired, revoked, of another channel or forged is now answered before the operation runs with `401` and `access_token_expired` or `unauthenticated` (REST `error`, GraphQL `extensions.code`), on every storefront operation. Before, these answered `401` or `403` without a code, or ran as a guest. The login, registration, social login, refresh and password operations never refuse a stale bearer.

- The storefront sign-in operations (login, registration, social login, refresh, token verification, logout, logout of every session, sessions, password reset and account verification) now have their own **Customer Authentication** tag in Swagger and a **Customer Auth** folder in the Postman shop collection, in the order a client uses them. The shop collection stores the customer token pair from the login, registration, social login and refresh requests, REST and GraphQL, and a collection-level pre-request script refreshes the access token when its `exp` is less than a minute away.

- Documented the customer flow in `docs/authentication.md`: login, refresh and reuse detection, logout and sessions, the guest cart merge, the error codes, the configuration fields, client notes, and the steps for apps that used the Sanctum token. The README summarises it.

- Added product image search via REST multipart `POST /api/shop/image-searches`, using core image storage and optional Magic AI analysis with TensorFlow fallback. The uploaded file is checked against core's rules (`image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048`) by its real content, so a file of another type is refused whatever name or MIME type it is sent with.

- Added approved product review translation via REST `GET /api/shop/products/{product_id}/reviews/{review_id}/translation` and GraphQL `productReviewTranslation`, gated by both Magic AI settings and limited to 10 requests per minute per IP, as core's route is.

- Added the AI checkout success message on demand through REST `GET /api/shop/checkout-messages/{order_id}` and GraphQL `checkoutMessage(orderId)`, for an order placed with the bearer token. It is generated only when asked for, so placing an order never waits on Magic AI or fails because of it; the message is null when the Magic AI checkout-message feature is off or generation fails, and requests are limited to 10 per minute per IP.

- Added public download of file and image product attributes via REST `GET /api/shop/products/{product_id}/attribute-files/{attribute_id}`, limited to storefront-visible products.

- Added REST `GET /api/shop/pages?url_key=` filtering, which matches pages by URL key across translations while keeping the current-channel scope.

- Added newsletter unsubscribe via REST `POST /api/shop/newsletters/unsubscribe` and GraphQL `unsubscribeNewsletterSubscription`, using the email token and returning generic success for unknown tokens.

- Added customer GDPR data export via REST/GraphQL `gdprData` and authenticated PDF download at `GET /api/shop/gdpr-data/pdf`; both require GDPR to be enabled and return only the authenticated customer's data. The JSON export carries each saved address (street, city, state, country and the rest) and each order with its items.

- Added GraphQL twins of the four binary shop endpoints: `createImageSearch` (upload, base64 image), `createCustomizableOptionFile` (upload, base64 file), `productAttributeFile(productId, attributeId)` (download, base64 content) and `gdprDataPdf` (download, base64 PDF). File bytes travel as base64 text so either transport handles them, and the REST upload and download responses are unchanged. The GDPR PDF download now shares one service method between its REST controller and its GraphQL query.

- Added guest EU withdrawal confirmation lookup via REST `GET /api/shop/eu-withdrawals/guest/{uuid}?email=` and GraphQL `guestEuWithdrawalConfirmation`. Matching guest-order email is required; mismatch, missing withdrawal, and disabled feature return a generic not-found response, with per-IP/UUID throttling.

- Added REST `POST /api/shop/cart/estimate-shipping`, which mirrors the GraphQL shipping estimate using the bearer cart, address fields, and optional shipping method.

- Added REST `POST /api/shop/cart/items/move-to-wishlist`, which mirrors the GraphQL cart-to-wishlist mutation, with cart-scoped item IDs and optional per-item quantities.

- Added resending the account verification email through REST `POST /api/shop/customer/verification-email` and GraphQL `resendCustomerVerification`. A fresh 64-character token is written and core's `EmailVerificationNotification` is queued; unknown addresses get the same success response so the endpoint cannot be used to discover registered emails. Limited to 6 requests per minute per IP, as core's route is.

- Added resetting a customer password with the emailed token through REST `POST /api/shop/customer/reset-password` and GraphQL `resetCustomerPassword` (`password_confirmation`, `passwordConfirmation` in GraphQL). The reset is scoped to the current channel as core's is, and it ends every API session of the customer and signs out their storefront sessions.

- Added verifying a customer account with the emailed token through REST `POST /api/shop/customer/verify-account` and GraphQL `confirmCustomerVerification`, as core's verify link does, sending the registration email when that setting is on.

- Added cart cross-sells through REST `GET /api/shop/cart/cross-sells` and GraphQL `cartCrossSells`, using the current bearer cart and the storefront's configured cross-sell rules.

- Cart payload (REST `POST /api/shop/cart` and every cart mutation, GraphQL `cart` and the cart mutations) now carries `miniCartOfferInfoEnabled` and `miniCartOfferInfo`, the offer text set under Sales, Checkout, Mini Cart. `miniCartOfferInfoEnabled` is true only when the mini cart is shown and the text is not empty. The text follows the request locale.

- Added store settings for storefronts and apps: `GET /api/shop/store-config` and the GraphQL query `storeConfig` return the public settings of the current channel — guest checkout, minimum order amount and message, review rules, compare, wishlist, buy now and image search switches, listing defaults, email verification, newsletter, enabled social login providers, tax display, and the GDPR and EU withdrawal switches. Only a fixed list of non-secret settings is returned.

- Added Bagisto 2.5.0 support (Laravel 13, PHP 8.4): the package now declares `php: ^8.4` and `illuminate/support: ^13.0`.

- Bagisto API now supports Bagisto v2.5.0, v2.5.1, v2.5.2 and v2.5.3 from one release.

- On v2.5.0, which has no separate buy-now cart, buy now deactivates the basket and starts a new cart, and a guest receives a new `cartToken` for it.

- Razorpay payment confirmation now takes the same lock as the webhook Bagisto v2.5.3 added, so the two cannot both place an order for one cart.

- The order note Bagisto v2.5.3 added to orders is not part of the API.

- A product attribute with the code `family` is no longer included in the product's serialized attributes.

- Added PostgreSQL support. Every list, search, sort and export that relied on MySQL-only SQL now works on PostgreSQL 16 as well, and the full suite passes on both databases with identical results.

- Added attribute translations through GraphQL `attributeTranslations` and `attributeTranslation`, mirroring the REST `/api/shop/attribute-translations` collection and item endpoints.

- Added Romanian (`ro`) translations, and the new admin and installer messages in every shipped locale.

- Added a Swahili (`sw`) translation catalogue to match the 23rd locale introduced in Bagisto v2.5.1.

- API Tokens, API Sessions and API Audit sit under a *Settings → API* menu in the admin panel, with the permission keys `settings.api.tokens*`, `settings.api.sessions*` and `settings.api.audit*`.

- The admin API Tokens, API Sessions, API Audit and Customer API Sessions listings show only their main columns; the rest stays available on each record's view page, which both session listings now have.

- The PayPal Smart Button can now be saved as the cart's payment method. Placing its order with `POST /api/shop/cart/place-order` is refused with `422`, as the payment has to be captured through the initiation and the confirmation first.

- GraphQL now types numeric and boolean fields by their real type instead of `String`. A field backed by a model accessor that returns an integer, a float or a boolean is now `Int`, `Float` or `Boolean`, so `featured` answers `false` instead of `""`, `price` answers `24.99` instead of `"24.99"`, and the `0`/`1` flags (`isInWishlist`, `isInCompare`, `onSale`, `hasDraft`, `isPinned`) answer numbers. 83 fields change across the storefront and admin schemas (for example `Product.price`, `Product.status`, `Product.isSaleable`, `Category.maxPrice`). REST already returned these values typed and is unchanged. A client that compared against the old strings must compare against the typed values.

- The API no longer fires `order.created.after`, `cart.before.add` and `cart.after.add`, events core never fires and nothing in core listens to. Placing an order and adding to the cart fire core's own events (`checkout.order.save.before/after`, `checkout.cart.add.before/after`), so a listener should use those.

- Applying a coupon (REST `POST /api/shop/cart/coupon`, GraphQL `applyCouponCart`) now answers as the storefront does: an unknown code, the code the cart already carries, and a code that does not apply to the cart are refused with `422` and core's coupon message (GraphQL reports them in `errors[]`), instead of `201` with `success: false`.

- Reading one admin product, its inventories, one category or one review (REST `GET /api/admin/catalog/products/{id}`, `/catalog/products/{product_id}/inventories`, `/catalog/categories/{id}`, `/customers/reviews/{id}`, GraphQL `adminCatalogProduct`, `adminCatalogProductInventories`, `adminCategory`, `adminCustomerReview`) now needs `catalog.products.edit`, `catalog.categories.edit` or `customers.reviews.edit`, as core opens them only on the edit screen. The listings keep the list permission. The GraphQL product detail checked no permission at all before.

- Cart and checkout client errors now answer with a 4xx instead of `500` (the REST status; GraphQL reports them in `errors[]` as before): a refused add-to-cart or quantity update (missing options, not enough stock) answers `400`, as the storefront's cart does; a missing or invalid checkout address, shipping method or payment method, an empty cart, an unmet minimum order amount and a missing email answer `422`; and a suspended or inactive account, and guest checkout on a cart that does not allow it, answer `403`. Only real server failures still answer `500`.

- Storefront customers now authenticate with ES256 JWT access tokens instead of Laravel Sanctum tokens. `POST /api/shop/customer/login` (`createCustomerSession`), `POST /api/shop/customers` and `POST /api/shop/customer/social-login` return `tokenType`, `accessToken`, `expiresIn`, `accessTokenExpiresAt`, `refreshToken`, `refreshTokenExpiresAt`, `session` and `customer`; `token` still carries the access token for one release. A migration deletes the customers' Sanctum tokens, so every customer logs in again after the upgrade. An access token works only on the channel it was issued on, and admin tokens and customer tokens are refused on each other's surface.

- A refused customer login is now an error instead of `201` with `success: false`: `401 invalid_credentials` for a wrong email or password, `403 account_inactive`, `403 account_unverified`, and `429 too_many_login_attempts`. REST bodies carry the code in `error`, GraphQL errors in `extensions.code`.

- `POST /api/shop/customer/logout` now ends only the session of the access token sent. `POST /api/shop/customer/verify-token` (`verifyCustomerSession`) also returns `sessionId` and `sessionExpiresAt`.

- The per-minute request limits for signed-in admins and API tokens now have an upper bound of 100000; a saved value above it is used as 100000.

- The security headers the API adds now follow `api-platform.security_headers`: `enabled` turns them off and `csp_header` sets the Content-Security-Policy. The middleware read these keys from the wrong place, so the configured values never applied. Core's own security headers (`X-Frame-Options`, `Referrer-Policy`, `Strict-Transport-Security`) are sent by Bagisto on every response either way, so `force_https` has no visible effect.

- Updated the README, [`docs/authentication.md`](docs/authentication.md) and the test suite overview to the renamed endpoints and operations, and `AGENTS.md` now states the naming convention a new endpoint follows.

- Added an authentication guide, [`docs/authentication.md`](docs/authentication.md), which covers both surfaces as they work today — the admin login, two-factor, refresh and refresh token reuse detection, logout and sessions, password reset and account update, API tokens with their domain binding and the trusted-proxy caveat, the configuration fields, every error code, and the storefront key, customer token and guest cart token — with sequence diagrams, curl and GraphQL examples and client notes (secure storage, single-flight refresh, retry on `access_token_expired`). The README links to it and its admin authentication section now lists every error code; the Postman collection descriptions carry the same flow guide and link, and the storefront key is documented as coming from `.env` or `bagisto-api:generate-key`, not from an admin screen.

- Every REST operation in the OpenAPI documents now has a summary and a description of its own; about a hundred operations only repeated their summary, and the storefront customer order, invoice, shipment and downloadable-product reads showed API Platform's generated text. `GET /api/shop/cart/payment-methods` now documents that a missing or unknown cart token answers `404`, not `401`.

- The admin API now accepts only JWT access tokens from a login and JWT API tokens; Integration tokens (`<id>|<secret>`) no longer authenticate. Every request is authorised by the admin's role permissions alone. An expired access token is answered with `401` and `access_token_expired`, an invalid token or revoked session with `401` and `unauthenticated`, an unusable refresh token with `401` and `refresh_token_invalid`, an expired or revoked API token with `401` and `api_token_expired` / `api_token_revoked`, and an API token used from a domain it is not bound to (by DNS or, when configured, by `Origin`) with `403` and `api_token_domain_mismatch`. REST bodies carry the code in `error`, GraphQL errors in `extensions.code`. The login, two-factor, refresh, forgot-password and reset-password operations are the only admin operations reachable without a token.

- The admin API audit history now stores the request URL without its query string, so a secret passed there never reaches the audit table.

- Admin API rate limits now apply per admin for login sessions and per API token for API tokens, from *Configuration → API → Admin Authentication*.

- The Postman environment replaces `adminToken` with `adminEmail`, `adminPassword`, `adminAccessToken`, `adminRefreshToken`, `adminAccessTokenExpiresAt` and `adminApiToken`; import it again.

- The admin API change history moved from *Settings → Integration → History* to *Settings → API Audit* (`admin/settings/api-audit`), under the new ACL keys `settings.api.audit` (list and detail) and `settings.api.audit.delete` (mass delete and clean-up). Roles that held `integration.history` or `integration.history.delete` need the new keys. The listing gains the admin, token kind (`session`, `api_token`, or `integration` for rows written by the removed tokens), token, channel (`rest`, `graphql`, `panel`, `cli`), method and address columns with filters, and the detail page shows the token kind and channel.

- An admin whose role lacks the permission for an order action gets `403` before any order-state rule is checked, instead of `422` after them: cancel (`sales.orders.cancel`), invoice (`sales.invoices.create`), ship (`sales.shipments.create`), refund and refund preview (`sales.refunds.create`) and reorder (`sales.orders.create`, now checked before the order is looked up). The messages are unchanged.

- Admin read permissions now fail closed: a resource class with no entry in the admin permission map is refused with `403` instead of being open to any signed-in admin, and the RMA reason, status, rule and custom field processors and the return and return message processors refuse an operation they do not handle with `403` instead of handing it to the default persist processor.

- `php artisan bagisto-api-platform:install` now creates the JWT signing keys (`bagisto-api:jwt-keys`) and prints the admin login endpoint (`/api/admin/auth/login`) and the *Settings → API Tokens* screen.

- On MySQL and MariaDB, model properties that the model does not cast now have the type PostgreSQL gives them and the published schema documents: `int`/`int unsigned` columns are `Int`/`integer` (they were `String` for unsigned columns), `tinyint(1)` columns are `Boolean`/`boolean` (they were `String`), and `decimal`, `timestamp`/`datetime`, `bigint` and `double` columns are `String`/`string` (decimals were `Float`/`number` and timestamps `date-time`). REST bodies are unchanged; GraphQL now serialises these fields by the declared type, so on MySQL a flag that came back as `"1"` comes back as `true`.

- Flag fields on attributes (`isRequired`, `isUnique`, `isFilterable`, `isConfigurable`, `isVisibleOnFront`, `isComparable`, `isUserDefined`, `valuePerLocale`, `valuePerChannel`, `enableWysiwyg`), categories (`status`, and `position` as an integer), bundle options (`isRequired`), bundle option products (`isUserDefined`, `isDefault`) and customizable options (`isRequired`) are cast as core casts them, so they are `true`/`false` on every database. On MySQL the GraphQL `Boolean!` fields returned the string `"1"` and REST returned `1`/`0`; PostgreSQL already returned booleans.

- The Postman environment replaces `customerToken` with `customerAccessToken`, `customerRefreshToken` and `customerAccessTokenExpiresAt`; import it again.

- The storefront product listing without a sort (REST `GET /api/shop/products` with no `sort`, GraphQL `products` with no `sortKey`) is now ordered by *Configuration → Catalog → Products → Storefront → Sort By*, as the storefront category page is, falling back to `price-desc`. Before, it was ordered by `id`.

- The paths API Platform generates are now kebab-case instead of snake_case, as the declared paths already were. Seventeen storefront REST paths move, such as `/api/shop/attribute_translations` to `/api/shop/attribute-translations` and `/api/shop/compare_items` to `/api/shop/compare-items`, and so does the `id` of every resource without a declared item path (`/api/shop/booking_slots/1` becomes `/api/shop/booking-slots/1`). Set `path_segment_name_generator` in the published `config/api-platform.php`, as [UPGRADE.md](UPGRADE.md) describes.

- Path parameters are now snake_case in the OpenAPI document and the Postman collections (`{product_id}`, `{customer_id}`, `{cart_rule_id}`) instead of camelCase. The URLs do not change.

- The storefront cart and checkout are now one `Cart` resource under `/api/shop/cart`, which mirrors the admin cart. REST uses the HTTP method on the resource path: `GET /api/shop/cart` reads the cart and `POST` creates it, `POST`, `PUT` and `DELETE` on `/cart/items` and `/cart/items/{id}` add, change and remove items, and `POST` and `DELETE` on `/cart/coupon` apply and remove the coupon. The checkout steps follow under `/cart/addresses`, `/cart/shipping-methods`, `/cart/payment-methods`, `/cart/place-order` and `/cart/payments/{initiate,confirm}`. GraphQL reads the cart with the `cart` query and changes it with `{action}Cart` mutations whose payload key is `cart`, such as `addItemCart` and `placeOrderCart`, and each mutation's input lists only the fields it reads. `GET /api/shop/cart/addresses` and the GraphQL `cartAddress` query return the saved billing and shipping addresses as one object, the shape saving them returns. See [UPGRADE.md](UPGRADE.md#9-renamed-endpoints-and-operations) for every old and new name.

- The rest of the storefront now follows the same convention: an action is a verb after the resource it acts on, and the signed-in customer's own account is under `/api/shop/customer`. REST: `POST /api/shop/wishlists/{id}/move-to-cart`, `DELETE /api/shop/wishlists` and `DELETE /api/shop/compare-items` (each answering `200` with `deletedCount`), `POST /api/shop/customer-orders/{id}/cancel` and `/reorder`, `GET`, `PUT` and `DELETE /api/shop/customer/profile` (the `GET` returns one object instead of a list), `POST /api/shop/customer/social-login`, `/forgot-password`, `/reset-password`, `/verify-account`, `/verification-email` and `/verify-token`, and `GET /api/shop/categories/tree`. GraphQL mutations are `{action}{Resource}` and answer under their resource's payload key: `moveToCartWishlist`, `deleteAllWishlist`, `deleteAllCompareItem`, `cancelCustomerOrder`, `reorderCustomerOrder`, `updateCustomerProfile`, `deleteCustomerProfile`, `createCustomerAddress`, `updateCustomerAddress`, `deleteCustomerAddress`, `createCustomerSession`, `createSocialCustomerSession`, `refreshCustomerSession`, `deleteCurrentCustomerSession`, `deleteAllCustomerSession`, `verifyCustomerSession`, `requestResetCustomerPassword`, `resetCustomerPassword`, `confirmCustomerVerification`, `resendCustomerVerification`, `createNewsletterSubscription`, `unsubscribeNewsletterSubscription` and `sendContactMessage`. Each input lists only the fields the mutation reads and requires the id it acts on, and the `delete` mutations return only `id`. The duplicate reads fold into `customerProfile`, `customerAddress` and `customerAddresses`, so the `customer` query and the address token operations are gone. `defaultChannel` returns the channel itself instead of a connection, and `page(urlKey:)` replaces `pageByUrlKeypages` and reports a missing page as not found. A refused social login answers `id: 0`. See [UPGRADE.md](UPGRADE.md#9-renamed-endpoints-and-operations) for every old and new name.

- The admin API now follows the same convention. GraphQL actions are `{action}{Resource}` on the resource they act on and answer under its payload key: `massDelete{Resource}` and `massUpdateStatus{Resource}` replace `create{Resource}MassDelete` and `create{Resource}MassUpdateStatus` (`massDeleteAdminAttribute(input: {...}) { adminAttribute { deleted message } }`), and `copyAdminCatalogProduct`, `sendAdminMarketingCampaign`, `sendDuplicateAdminInvoice`, `generateAdminMarketingCartRuleCoupon`, `generateAdminMarketingSitemap`, `updateRatesAdminSettingsExchangeRate`, `saveDraftAdminAppearanceSection`, `duplicateAdminAppearanceSection`, `reorderAdminAppearanceSection`, `updateStatusAdminAppearanceSection`, `discardSectionsAdminAppearanceTheme`, `publishSectionsAdminAppearanceTheme`, `activateAdminAppearanceTheme`, `cancelAdminOrder`, `reorderAdminOrder`, `createAdminCart`, `placeOrderAdminCart`, `revokeSessionsAdminCustomer`, `downloadGdprDataAdminCustomer`, `processAdminCustomerGdprRequest`, `updateAdminConfiguration`, and `validate`, `start`, `link`, `index` and `cancelAdminSettingsDataTransferImport`, which take `importId` without an `id`. Sign-in is `createAdminApiSession`, `verifyTwoFactorAdminApiSession`, `refreshAdminApiSession`, `deleteCurrentAdminApiSession` and `deleteAllAdminApiSession`, with `requestResetAdminPassword` and `resetAdminPassword`; the account is `adminAccount`, `updateAdminAccount` and `deleteAdminAccount`. The queries `adminMenu`, `adminPermissions`, `adminConfigurationSlugs`, `adminConfigurationMenu` and `adminConfigurationValues` replace their `get`, `list`, `menu` and `values` forms. A mutation's payload `id` is the IRI of the resource it acts on, so `createAdminCart` returns the cart's `/api/admin/carts/{id}`; a mass action's `id`, in GraphQL and REST, is now `0`. REST: `GET /api/admin/account` replaces `GET /api/admin/get` and returns one object, `DELETE /api/admin/account` replaces `POST /api/admin/settings/users/delete-self`, `POST /api/admin/carts/{id}/place-order` replaces `POST /api/admin/orders/place/{cartId}`, and `DELETE /api/admin/customers/{customer_id}/api-sessions` and `DELETE /api/admin/settings/users/{id}/sessions` replace their `POST …/revoke-…` forms. See [UPGRADE.md](UPGRADE.md#9-renamed-endpoints-and-operations) for every old and new name.

- Registration (`POST /api/shop/customers`, `createCustomer`), the customer login and the social login no longer return `apiToken`, the customer's legacy `api_token` column, which nothing in the API reads, and the `Customer` type no longer exposes `rememberToken`, core's *remember me* secret.

- `GET /api/admin/carts/{id}/payment-methods` and `/shipping-methods` now name their path variable `id` instead of `cart_id`, and `POST /api/admin/catalog/products/{id}/copy` names it `id` instead of `source_id`. The URLs are unchanged.

- Every operation title in the OpenAPI documents is now in Title Case and starts with what it does, descriptions no longer repeat the **security** section and use one wording for permissions, envelopes and missing records, and the guides at the top of both OpenAPI documents are shorter and share one structure. The OpenAPI tags, which are also the Postman folders, are plural and consistent; [UPGRADE.md](UPGRADE.md#9-renamed-endpoints-and-operations) lists the renamed ones.

- The default Content-Security-Policy now allows `data:` fonts, which GraphiQL's stylesheet embeds. A published `config/api-platform.php` keeps its own `csp_header`; add `data:` to its `font-src` to match.

- Deleting a customer account now needs the account password and is refused while the customer has pending or processing orders, as the storefront does.

- Registering with email verification on no longer returns a token for the unverified account. The response carries `token: null` and a `message` asking the customer to verify the email.

- Guest EU withdrawal lookups are now limited to five attempts per minute for each address and order number.

- The public review list and single-review lookup now return approved reviews only. A `status` filter from the client is ignored.

- A newsletter address that unsubscribed earlier can now subscribe again.

- Google social login is now refused when no Google client id is configured, instead of skipping the audience check.

- Cart `taxAmount`, `baseTaxAmount` and `formattedTaxAmount` returned 0 and now carry the cart's tax.

- A coupon that reached its usage limit is now removed from the cart and reported when the order is placed.

- Cancelling, closing or reopening a return now follows the same rules as the storefront, including the return window.

- A role or admin update can no longer remove the last all-access administrator, and changing an admin password now fires the same event as the admin panel.

- Import stats and download now use the `settings.data_transfer.imports.import` permission, as core does.

- Configuration values saved through the API are no longer written in clear text to the audit log, and any audited field whose name contains secret, password, key or token is redacted.

- The installer now reports when it could not register the service provider instead of printing success.

- Request logging now honours its configuration, uploaded multipart temp files are removed after the request, and query logging no longer records bindings or logs on local environments by default.

- Static customer `api_token` and `token` values are no longer accepted by the download mutation. Use the access token.

- A `first` above 50 is capped at 50 on every list.

- Pages assigned to another channel are no longer returned, and categories that are disabled or outside the channel root are no longer listed. The category tree starts at the channel's root category, and `depth` is limited to 1–6.

- The channel `allowedIps` field is no longer exposed.

- The product `cost` field and the downloadable link `url` and `fileName` fields are no longer exposed.

- A single product (REST `GET /api/shop/products/{id}`, GraphQL `product(id:)`, `product(sku:)`, `product(urlKey:)`) is now returned only when the storefront would show it: assigned to the channel, enabled, and visible individually. A product that is hidden from the catalog answers 404 and `product not found`. An enabled variant of a product that passes these checks can still be opened by id or SKU, so clients that fetch variants keep working. Variants are never listed.

- Sorting products by name now works when a channel is passed.

- Cleaned up the internals with no change to any response: variables use full words, deeply nested methods were split, and the largest classes (cart processor, service provider, product model) were divided into focused parts.

- Removed an unused product provider that no endpoint called.

- Removed the storefront GraphQL query `categoryTrees`. It could only return each root's `id`; `treeCategories` returns the same nested tree with every category field. REST keeps the tree, at `GET /api/shop/categories/tree`.

- Removed the unused `RateLimitApi` middleware (alias `api.rate-limit`, attached to no route), the `api-platform.rate_limit` configuration block and its `RATE_LIMIT_SKIP_LOCALHOST`, `RATE_LIMIT_AUTH`, `RATE_LIMIT_ADMIN`, `RATE_LIMIT_SHOP`, `RATE_LIMIT_GRAPHQL` and `RATE_LIMIT_CACHE` environment variables, none of which limited any request. The admin limits are set under *Configuration → API → Admin Authentication*, the storefront limit per storefront key. The unread `use_whitelist`, `protected_operations` and `messages` keys are removed from `config/graphql-auth.php`.

- Removed the Integration token flow: the *Settings → Integration* screens, the opaque `<id>|<secret>` tokens with their permission types (`all`, `custom`, `same_as_web`), per-token abilities and per-token rate limits, the IP allowlist, the token notification emails and their signed revoke links, the `admin.integration.*` routes, the `integration.*` ACL keys and menu entries, and the *Configuration → API → Integration* module switch. A migration drops the `admin_personal_access_tokens` table (its `down()` recreates it empty). Apps log in through `POST /api/admin/auth/login`; server integrations use an API token from *Settings → API Tokens*.

- Removed admin customer impersonation: REST `POST /api/admin/customers/{id}/impersonate` and GraphQL `createAdminCustomerImpersonate`, which issued a Sanctum token for the customer. Customer tokens are now login sessions bound to the customer's own credentials, and an admin acting with them would bypass the session, audit and revocation rules; there is no replacement.

- Removed the report types dashboard `total-visitors`, customer report `customers-traffic` and product report `products-with-most-visits`, which have no method behind them in core and returned 500. They now answer with the invalid-type error.

- Opening `/api/graphql` in a browser stayed on *Loading*: it served API Platform's GraphiQL, whose scripts come from a CDN the Content-Security-Policy blocks. It now serves the storefront playground, which ships with the package, as `/api/graphiql` does.

- Selecting `id` on the admin sign-in and sign-out payloads (`createAdminApiSession`, `refreshAdminApiSession` and the others) failed with an internal error; it now returns the session's IRI.

- Fixed `customerInvoices`, invoice detail and PDF, shipments and the customer order list returning nothing on a store where a package such as Marketplace replaces the customer model, because the orders are saved under that model's class.

- `customerReturn` images could not be loaded: their `url` pointed at public storage, while the files are private, so it answered `403`. The `url` is now `GET /api/shop/return-images/{id}`, which needs the storefront key and the customer token.

- The Postman admin collection now sends request bodies the API accepts. Each GraphQL mutation now takes the example of its own REST operation instead of the first one on the resource, so `createAdminCatalogProduct` sends `sku`, `attributeFamilyId` and `type` rather than `sku` alone. Required fields an example leaves out (such as `id` on update mutations) are filled in, list fields get list values instead of the string `"sample"`, and example values are cast to the type each GraphQL field declares.

- GraphQL `createAdminCatalogProduct` and `updateAdminCatalogProduct` now return the product with its connections. They decided the transport from a context key API Platform does not set on mutations, so they returned the REST shape and failed with `Internal server error` when `attributes` was selected.

- The documented `discount_step` of cart rules is now a string, as the API reads it; the integer example was refused with `The input data is misformatted.`

- The customer group examples no longer use `wholesale`, a code every store already has, and the update example only renames, which system groups allow.

- Admin GraphQL `adminCatalogProduct { attributeValues { edges { node { value } } } }` now reads each attribute from the column core stores its type in. A `price` attribute was read from `integer_value` instead of `float_value`, so `price`, `cost` and `special_price` came back empty or wrong. ([#54](https://github.com/bagisto/bagisto-api/issues/54))

- Deleting the account over REST (`DELETE /api/shop/customer/profile`) now answers `200` with `{"success": true, "message": "Your account has been deleted successfully."}` instead of `201` with an empty body. A missing or wrong password, or pending or processing orders, still answer `422` and keep the account.

- REST `GET /api/shop/products/{id}` no longer answers `500` on PostgreSQL for a product with a select attribute shown in the specification table: the option was looked up by its label instead of its id, which MySQL coerced silently and PostgreSQL refused.

- REST `GET /api/shop/products/{id}`: `configurableConfig` now indexes each variant by its option id for `color`, `size` and `brand` super attributes, and lists the variants under each of those options. It carried the option label instead, so the option picker matched no variant. `color`, `size` and `brand` on the detail now carry the option label, as GraphQL `product` does; they were always `null`.

- A token refresh (admin and customer) now claims the refresh token and issues the new pair in one database transaction. A failure part way used to leave the token used with no replacement, so the client's retry was treated as reuse and ended the whole session; the retry now succeeds.

- Merging a guest cart, at login (`guest_cart_token`) or through the merge-cart operation, now locks the guest cart first, so two concurrent requests cannot merge it twice; the second finds it merged. Each guest cart item is added in its own savepoint and skipped when it cannot be added, as core does, so a failed item no longer aborts the login transaction on PostgreSQL.

- A logout, logout-all or any other write sent with no body is now accepted whatever its `Content-Type`; a bare `curl -X POST`, which sends `application/x-www-form-urlencoded`, got `415`.

- Expected authentication failures (an invalid or reused refresh token, an expired access token, a lockout) are now answered with their 401, 403 or 429 and no longer written to the error log.

- The audit entry for an admin acting on a customer's API session now stores the admin's id (`new_values.admin_id`) as well as their name.

- The OpenAPI descriptions of the admin customer cart, compare, wishlist and recent-order item lists now name the permission they need, `customers.customers`, instead of `sales.orders.create`.

- The registration request schema no longer lists `status`, `isVerified` and `isSuspended`, which registration never accepted, and its example answer shows the real token pair.

- Fixed the documentation: the API token example now uses `/api/admin/orders`, registration's request and answer are documented (it has no `tokenType` or `session`), the prune commands are documented as needing Laravel's scheduler (`schedule:run` from cron), and the remaining references to Sanctum for storefront authentication are corrected.

- A customer who signs in with `X-Channel` naming another channel now stays signed in on that channel: the access token is checked against the channel the request names, where it was checked against the default channel before `X-Channel` was applied, so the next request was refused with `401`.

- A refresh token whose secret does not match no longer counts against its session's refresh limit; it counts against the caller's address. Anyone could send `<id>|<anything>` for another customer's token and lock their refreshes with `429`.

- Storefront GraphQL `pages` and `page(id:)` now return only the CMS pages of the current channel, as REST and the lookup by URL key already did; they returned pages of every channel.

- Admin product detail (REST `GET /api/admin/catalog/products/{id}`) now returns `specialPrice`, `formattedSpecialPrice`, `specialPriceFrom` and `specialPriceTo`, which were always `null`, and reads `status`, `taxCategoryId`, `manageStock` and the flat fields for the requested channel and locale; it took the first stored value, so a multi-channel store could see another channel's.

- An order's `totalDue` and `baseTotalDue` (admin order detail and the storefront customer order) are now rounded to two decimals, so a fully invoiced order reads `0` instead of a residue such as `-0.0031` formatted as `-$0.00`.

- Storefront product search (REST `?query=`, GraphQL `products(query:)`) now also matches a configurable product through the name of one of its variants, as core's search does.

- The appearance editor API now treats every pinned section type as pinned and every single-instance type as single, as core's editor does: `services_content` sorts to the bottom with `footer_links` and reports `isPinned`, and a second `services_content` section is refused on create and duplicate with core's message, as a second `footer_links` already was.

- REST `GET /api/shop/wishlists` and `/wishlists/{id}` now embed the product card instead of a product IRI. GraphQL `wishlists` already returned it.

- REST `GET /api/shop/compare-items` and `/compare-items/{id}` now embed the product card (id, sku, name, prices, image, flags) instead of a product IRI, so the compare page needs no further call. GraphQL `compareItems` already returned it.

- Storefront product prices now match core. A configurable or bundle product reports its regular price from the price index in `price` and `formattedPrice` (REST and GraphQL), instead of the raw price attribute that was often `0`. `maximumPrice` never falls below the regular price, so a simple product on special price no longer reports the special price as its maximum.

- Reduced the database queries on the storefront countries and categories listings: countries load their translations and states with the page, categories their translations, parent, children and filterable attributes, and each category's price range comes from one query for the whole page. A category listing that ran 53 queries for 6 rows now runs 9, whatever the number of rows; the GraphQL `categories` query drops from 33 to 6. The core `Locales` helper is resolved once per request instead of once per call.

- Guest cart tokens now keep working when their cart is emptied: a failed first add-to-cart (missing options, out of stock) made core delete the empty cart, and its token never resolved again, so the next add silently returned a different `cartToken`. The token is now given a new empty cart in the same request.

- GraphQL `adminOrderDetail` no longer fails when an item's `child` or `downloadableLinks` is selected, and a booking product's `slots` no longer fails: these JSON values were typed `String` and are now `Iterable`.

- Reading a product's select attribute (colour, size, brand) no longer writes the option label back over the stored option id, which made a second read of the same product query an option by its label and fail on PostgreSQL.

- Sorting products by price (REST `?sort=price-asc|price-desc`, GraphQL `sortKey: "PRICE"`) now lists each product once, priced for the current channel; a product with price index rows on several channels was listed once per channel.

- Countries can now be read in one request: REST `GET /api/shop/countries` takes `per_page` up to 300 and GraphQL `countries` takes `first` up to 300, so all 254 countries fit, as the storefront returns them all at once. The default page size stays 10.

- REST `GET /api/shop/customer-orders` now honours `page` and `per_page`; it ignored both and always returned the first 10 orders.

- Product names nested in admin responses (a review's `product.name`, and the variant, grouped, bundle and related product names of `GET /api/admin/catalog/products/{id}`) now follow the admin's locale; they came from whichever stored translation was first, so an English admin could see an Arabic name.

- The admin customer cart, compare, wishlist and recent-order item lists (`/api/admin/customers/{id}/cart-items` etc., GraphQL `adminCustomerCartItems` etc.) now need `customers.customers`, as core's routes for those panels do, instead of `sales.orders.create`.

- `php artisan bagisto-api:generate-key --rate-limit=` with an empty or invalid value now keeps the default of 100 requests a minute; it failed on the database's not-null column, while its help promised an unlimited key that the limiter never supported.

- Storefront reviews (REST `GET /api/shop/reviews`, `/reviews/{id}`, `/products/{id}/reviews`, GraphQL `productReviews` and a product's `reviews` / `approvedReviews`) now censor the reviewer's name as the storefront does (`John Doe` becomes `J*** D**`) while *Censor Reviewer Name* is on, which is core's default; the review's author still sees their own name in full. They returned the full name to anyone.

- Updating the customer profile (REST `PUT /api/shop/customer/profile`, GraphQL `updateCustomerProfile`) now refuses an email that is not a valid address with `400`, as core's profile request does; it stored any string. An email used by a customer of another channel is now accepted, as core allows one account per email and channel.

- GraphQL connections nested under a record now list only that record's rows: a customer order's `shipments` listed the customer's shipments of every order, and a product's `approvedReviews` and `bundleOptions` listed those of every product. Nested lists served by the shared collection provider are now constrained through the parent's own relation.

- An admin password reset (`POST /api/admin/auth/reset-password`, `resetAdminPassword`) now ends the admin's sessions and API tokens as `password_reset` in the session and the audit trail; the password-change rule ended them first and recorded `password_change`.

- A customer password reset now ends the customer's sessions as `password_reset` in the session and the audit trail; they were ended by the password-change rule first and recorded as `password_change`.

- Customer login now looks the customer up on the current channel, as the storefront does; it matched the email on any channel, although core keeps one account per email and channel. It now also fires core's `customer.after.login`.

- Admin GDPR data download (REST `POST /api/admin/customers/{id}/gdpr-download-data` and GraphQL) no longer fails with 500 for a customer who bought a downloadable product: core's order item `toArray()` leaves the purchased links as a collection, which is now turned into plain data before it is serialised.

- Removing several cart items at once (REST `POST /api/shop/cart/items/mass-delete`, GraphQL `removeItemsCart`) now checks the cart owner as the single removal does, ignores repeated ids instead of failing with 500 on the second, and refuses a list that names an item outside the cart with 400 `Cart item not found` before removing anything.

- GraphQL `createDownloadableProductDownloadLink` failed, because it wrote to a `downloadable_product_download_links` table that no migration creates. It now checks the purchase is the customer's, invoiced and within its download limits, and returns the purchase `id` and the `url` of `GET /api/shop/customer-downloadable-products/{id}/download`. The mutation no longer counts a download itself; following the URL counts exactly one, as core's storefront download does. The unrouted token download controller is removed.

- GraphQL `cartAddress` now returns the addresses of the bearer token's cart instead of failing to resolve an item.

- GraphQL `customerOrderShipmentItems` nested under a shipment now returns only that shipment's items, not every shipment item of the customer.

- Updating an admin role or admin user now checks that the caller may grant the role before the last all-access role and admin guards, as core does, so a caller without that right gets 403 instead of a message about the last all-access admin.

- The admin GraphiQL playground (`/api/admin/graphiql`) and the API documentation (`/api/docs`) are now served as HTML instead of being forced to a JSON content type.

- Regenerated the OpenAPI documents, GraphQL schemas and Postman collections from the current resources.

- The API now works with `symfony/property-info` 8, which removed the legacy `Symfony\Component\PropertyInfo\Type` class: the package's property metadata factories read only the native `symfony/type-info` type, so a fresh install that resolves Symfony 8 no longer fails with `Class "Symfony\Component\PropertyInfo\Type" not found`.

- Adding or toggling a wishlist item now checks the customer token before it looks up the product, so an anonymous caller gets 401/403 instead of a product-not-found or product-disabled error.

- GraphQL `bookingSlots` failed with `Cannot return null for non-nullable field "BookingSlot.id"` whenever a client selected `id`. Each slot now has an `id` unique per booking product, date and slot, so clients that cache by `id` keep slots of different products apart.

- The exported schema (`php artisan bagisto-api-platform:export-schema`) is now identical on MySQL, MariaDB and PostgreSQL, so the committed `schema/generated/` files and the Postman collections no longer go stale when they are regenerated on another database. The GraphQL SDL prints the fields of every type in alphabetical order; field order carries no meaning in GraphQL.

- Removing a cart item that is not in the cart (REST `DELETE /api/shop/cart/items/{id}`, GraphQL `removeItemCart`) now returns the documented 400 `Cart item not found` instead of 500, and no longer fires `cart.item.before.remove` for it. A removal that fails for another reason is still reported as an error.

- GraphQL cursor pagination with `last: N` and no `before` now returns the last N rows of the set instead of the first N on `countryStates`, on the storefront collections served by the shared cursor provider (among them categories, CMS pages, countries, currencies, locales, attributes and theme customizations), and on `channels`, `wishlists`, `compareItems`, `customerAddresses`, `customerOrders`, `customerInvoices`, `customerOrderShipments`, `customerDownloadableProducts`, `customerReviews`, `gdprRequests`, `productReviews`, `categoryAttributeFilters` and the product `upSells`, `crossSells`, `relatedProducts`, `superAttributes`, `reviews` and `bookingProducts` connections; `last: N, before: <cursor>` returns only the rows before the cursor. The edge cursors match the rows returned. Those collections are ordered by id when no other order applies, so a page is the same on MySQL, MariaDB and PostgreSQL.

- `first: 0` or `last: 0` now returns an empty page on `countryStates` (it failed with a division by zero) and on the other collections above (they returned one row, or a default-sized page on the product connections). A negative `first` or `last` returns an empty page too.

- Updating an admin inventory source (REST `PUT /api/admin/settings/inventory-sources/{id}`, GraphQL `updateAdminSettingsInventorySource`) now keeps the fields the request leaves out; an update without `status` no longer disables the source.

- The admin GraphQL delete mutations for campaigns, events, email templates, sitemaps, search terms, search synonyms, URL rewrites, cart rules and newsletter subscribers now return the deleted resource, so selecting `id` or any other field of the payload works instead of failing. REST responses are unchanged.

- GraphQL `adminCustomerAddresses` and `adminCustomerAddress` now resolve `id` as the address IRI `/api/admin/customers/{customer_id}/addresses/{id}`; it repeated the address id in place of the customer id. REST `GET /api/admin/customers/{customer_id}/addresses` now fills `customerId` on each address, as the detail endpoint does.

- Deleting an admin RMA status (REST `DELETE /api/admin/rma/statuses/{id}`, GraphQL `deleteAdminRmaStatus`) or mass-deleting RMA statuses (REST `POST /api/admin/rma/statuses/mass-delete`, GraphQL `massDeleteAdminRmaStatus`) deleted every non-default status instead of only the requested ones. Only the requested statuses are deleted now.

- Admin GraphQL returned `null` for the multi-word fields of the cancel-order summary (`cancelAdminOrder`: `orderId`, `incrementId`, `statusLabel`, `grandTotal`, `baseGrandTotal`, `totalQtyOrdered`), the draft cart (`createAdminCart`: `cartId`, `customerId`), the placed order (`placeOrderAdminCart`: `orderId`, `incrementId`, `customerId`, `grandTotal`), the draft cart shipping rates (`adminCartShippingRates`: `carrierCode`, `carrierTitle`, `methodTitle`, `formattedPrice`, `baseTotal`, `formattedBaseTotal`) and payment methods (`adminCartPaymentMethods`: `methodTitle`). They are filled now; the field names and REST bodies are unchanged.

- GraphQL `previewAdminRefund` no longer asks for an `id: ID!` it never used, so it can be called with just the order id, items and amounts. The totals come back under `adminRefund`.

- REST `GET /api/shop/booking-product-default-slots/{id}` and the collection now return `bookingProductId`, which was always missing; the GraphQL `BookingProductDefaultSlot` type gains the same field.

- Reading an empty cart (REST `GET /api/shop/cart`, GraphQL `cart`) failed with 500 and deleted the cart, because core's total collection removes a cart without items. An empty cart is now returned as is, with no items. ([#52](https://github.com/bagisto/bagisto-api/issues/52))

- A request with a method a route does not accept, or to an API path no route matches, now gets 405 (with the `Allow` header) or 404 and a JSON body when debug is off, instead of 500. Errors raised by an API operation are rendered as before.

- The customizable options of a product (REST `GET /api/shop/products/{product_id}/customizable-options`, GraphQL `product.customizableOptions`) now return the option `label` in the current locale; REST returned `null` and GraphQL had no `label` field.

- GraphQL `createAdminAppearanceSection` and `updateAdminAppearanceSection` now return the section as the section queries do, so `hasDraft` and `isPinned` come back with the same `0`/`1` values a read returns. The mutations used to serialise the REST body instead, so `isPinned` came back as `""` and the flags did not match a read.

- The import link and index actions (REST `POST /api/admin/settings/data-transfer/imports/{id}/link` and `/index`, GraphQL `linkAdminSettingsDataTransferImport` and `indexAdminSettingsDataTransferImport`) now count the batch they just moved in `stats`; on an import already linking or indexing, `stats.batches.completed` stayed 0.

- GraphQL `deleteProductReview` now reports a review that does not exist as `Item "<id>" not found.` instead of saying the review was not written by the caller, and returns the deleted review, so selecting `_id`, `title` or any other field works instead of failing.

- GraphQL `cartCrossSells` failed on every request; it now returns the cross-sell products of the bearer cart as a cursor connection.

- An empty or undecodable GraphQL pagination cursor (`after`/`before`) is now reported as `Empty cursor is invalid` or `Cursor <cursor> is invalid` instead of `Internal server error`.

- GraphQL `products(filter:)` failed when `sku` or `type` was combined with an attribute filter, because the column name was ambiguous once variants are joined. A non-numeric term for a select attribute now matches no product instead of failing on PostgreSQL.

- GraphQL `products` now pages as the other cursor collections do: `last: N` with no `before` returns the last N products instead of the first N, `last: N, before: <cursor>` returns only the products before the cursor, and `first: 0` or `last: 0` (or a negative value) returns an empty page instead of one product.

- The installer now always caches the configuration and routes at the end (`php artisan optimize`), so a fresh store does not rebuild the API routes on every request.

- Product searches made through the API (REST `?query=` and GraphQL `products(query:)`) are now recorded in the admin Search Terms list, as core does for the web storefront. Only a plain first-page search with no filters is recorded.

- Searching and filtering by text was case-sensitive on PostgreSQL. It is now case-insensitive on every database.

- Fixed customer, order, refund, shipment, return and GDPR lists failing on PostgreSQL when building full names, and the shipment, CMS page, sitemap and returnable-order lists failing on functions PostgreSQL does not have.

- Fixed product sorting and counting by name or price failing on PostgreSQL.

- Fixed the marketing campaign list and create failing on Bagisto 2.5, which no longer has the campaign `type` and `mail_to` columns. They are used only when the store has them.

- Fixed copying a cart rule failing on Bagisto 2.5, which renamed the channel and customer group relations.

- Customer `status`, `isVerified` and `isSuspended` keep their `0`/`1` values on Bagisto 2.5, and `dateOfBirth` keeps the `Y-m-d` format, so existing clients see no change.

- Updating a customer profile without `subscribedToNewsLetter` no longer writes an empty value on PostgreSQL.

- The `2026_05_13_130000_align_admin_personal_access_tokens_fks` migration now works when `DB_PREFIX` is set, and its rollback drops only the foreign keys that exist.

- The installer no longer edits the root `composer.json`, so the committed `composer.lock` stays in sync. The package's own `composer.json` now turns off the package discovery of `api-platform/laravel`.

- The installer no longer stops `migrate` after 60 seconds, so a long pending core migration is not cut off.

- The installer now runs its Artisan sub-processes with the memory limit it was started with, so `php -d memory_limit=-1 artisan bagisto-api-platform:install` works on a server limited to 128 MB. A plain run keeps the server's limit. Every step that fails, the second asset publish included, now reports what the sub-process printed on either stream, or its exit code when it printed nothing.

- The four on/off security fields of *Configuration → API* (revoke sessions on password change for admins and customers, revoke API tokens on password change, and allow non-expiring API tokens) now declare their defaults as the integers `1` and `0`, as core's configuration convention requires. The settings behave as before.

- The OpenAPI documents now report the package version `3.0.0-beta1`.

- Forgot password now sends the reset link for the account on the current channel, as core does, so an email registered on two channels resets the right account.

- The Bagisto Shop API Postman collection now groups the newsletter-unsubscribe GraphQL mutation under the `Newsletter` folder, so every GraphQL folder has a REST counterpart.

- GraphQL `deleteAdminCustomerAddress` always failed with "customerId is required". The customer is now read from the address IRI (or the address itself), the ownership and permission checks still apply, and the deleted address is returned.

- Fixed GraphQL `updateAdminCatalogProductImage` returning `productId` and `altText` as null after a correct save, and the image and video mutations returning `productId` as null. The REST responses are unchanged.

- GraphQL `customerAddress`, which replaces `readGetCustomerAddress` (it returned an empty object without checking ownership) and `readCustomerAddressToken` (it always failed), returns the calling customer's address (id, name, street lines, city, country, default flag) and refuses another customer's address.

- Removed GraphQL `collectionCustomerAddressToken`, which could never return data; `customerAddresses` lists the customer's addresses.

- The root GraphQL queries `productBundleOptionProducts`, `productDownloadableLinks`, `productDownloadableSamples` and `productGroupedProducts` failed; they now return a cursor-paginated list like `productImages`. The fields nested under a product or bundle option are unchanged.

- Fixed GraphQL `defaultChannel`, which replaces `collectionDefaultChannels`, returning null for every multi-word field (`isMaintenanceOn`, `rootCategoryId`, `logoUrl`, `defaultLocale` and the rest).

- A cart option file upload is limited to the lower of PHP's `upload_max_filesize` and `post_max_size`.

- Saved addresses and checkout count the street lines together against the 255-character limit.

- Purchased download limits use the quantity invoiced for the specific order item on v2.5.1 and later, and for the whole order on v2.5.0. Requesting a link leaves the allowance intact.

- Image searches store uploads in dated folders under `search-images/` on v2.5.1 and later, so Bagisto can prune them, and in `product-search/` on v2.5.0.

- Admin order balances due account for cancelled items on v2.5.1 and later, in both the order currency and the base currency.

- Admin shipments now skip inventory source stock checks for products with stock management turned off.

- The admin API now rejects search terms longer than 255 characters and duplicate terms within the same channel and locale.

- The admin REST API now returns HTTP `422` when a product or configuration upload fails Bagisto's file validation.

- Admin exchange rate updates now trigger Bagisto's update events, with the completion event sent only on success.

- Raised `api-platform/laravel` and `api-platform/graphql` from `~4.3.8` to `~4.4.11`. Composer 2.9 and newer blocked every 4.3.x release because of four advisories: PATCH/PUT policy authorization checked on the modified object, a JSON body building an `UploadedFile` that points at any server file, a denied GraphQL mutation saved by a later mutation in the same request, and dotted keys in an input DTO bypassing `#[Ignore]`.

- `POST /api/shop/customer/forgot-password` (GraphQL `requestResetCustomerPassword`) now gives the same answer whether or not the email belongs to a customer, as the storefront and the admin API do, so it can no longer be used to find registered addresses. It used to answer an unknown email with `Email address not found` and a repeat request with a throttling message. A missing email now answers `422` instead of `201` with `success: false`.

- Refresh tokens rotate on every use and only their SHA-256 hash is stored; a refresh token presented a second time is treated as stolen, revokes its whole session and is audited. A session also ends at its absolute lifetime however often it is refreshed.

- Access tokens and API tokens are verified as ES256 only, with a known `kid`, so `alg: none`, HS256 signed with the public key and tokens signed by an unknown key are refused; neither kind carries an email, a name or any permission, so a role change or deactivation applies on the next request.

- API tokens are bound to one domain and checked on every request before any permission: in `dns` mode the client address must be one the domain resolves to (cached for 5 minutes), in `origin` mode the `Origin` or `Referer` host must match. A mismatch is refused with `403`, counted on the token and audited with the address seen. `dns` mode relies on the client address Laravel reports, so restrict the trusted proxies at the edge.

- Creating an API token for another admin needs `settings.api.tokens.manage_others` and is refused unless every permission of that admin's role is also held by the creator's role (a role with all permissions may create tokens for anyone), so a limited admin cannot mint a token that acts as a broader admin.

- Admin product image uploads (REST `POST /api/admin/catalog/products/{product_id}/images`) are now accepted only when both the type detected from the file's contents and the extension it was sent with are an allowed image type (bmp, jpeg, jpg, png, webp), so a JPEG named `x.php` or `x.html`, an SVG, or an HTML file named `x.png` is refused with 422. The image is re-encoded to webp and stored under a generated name in core's product directory (`products/{id}/<random>.webp`), as the admin panel stores it; a file that cannot be decoded as an image is refused with 422. The response fields are unchanged; only the stored `path` and `url` now end in `.webp`.

- Admin product video uploads (REST `POST /api/admin/catalog/products/{product_id}/videos`) now need both an allowed detected type and an allowed extension (mp4, webm, ogg, mov), and the file is stored under a generated name with the extension taken from its contents, never from the client, in core's product directory.

- HTML sent through the admin API is now run through core's `clean_content()` before it is saved, as the admin panel does: CMS page `html_content` (create, and the requested locale on update), email template `content` (create and update), category `description` (create and update, top level and every locale block) and every WYSIWYG textarea product attribute on product update. Script tags, Blade echoes and directives, and raw PHP are stripped over REST and GraphQL alike.

- The images archive of an admin import (REST `POST`/`PUT /api/admin/settings/data-transfer/imports`, `upload_images`) is no longer extracted whole. As in core, only image entries (bmp, gif, jpeg, jpg, png, webp) are unpacked, entry by entry, and entries whose names contain `..`, a backslash or a leading `/` are skipped. An archive with more than 5,000 entries or more than 1 GB unpacked is refused with 422 before the import is created.

- Files an admin attaches to an RMA message through REST `POST /api/admin/rma/messages` are now stored on the `private` disk under `rmas/{rma}/conversations/{message}`, as core's admin panel stores them. They were saved on the default (public) disk under `rma-conversation/{message}`, where anyone could fetch them from `/storage/...`. Files stored by earlier versions stay where they are; see `UPGRADE.md`.

- Admin roles can only be created, changed or deleted with permissions the calling admin holds, and only an all-access admin can create or edit an all-access role, as in the core admin panel.

- An admin user can only be given a role whose permissions the caller holds, and a caller cannot edit or delete an admin whose role is wider than their own.

- Order, invoice, shipment and refund detail endpoints, the invoice PDF and order comments now need the matching `.view` permission, and the invoice mass status update needs `sales.invoices.update`.

- A customer is identified only by the access token from login. Core's email-verification token (`customers.token`) and `api_token` are no longer accepted as a bearer token by the cart and checkout.

- GraphQL `customerOrderShipmentItems` and `customerOrderShipmentItem` now return only the calling customer's shipment items.

- GraphQL lookups by id now return only approved reviews, enabled categories and products the storefront would show.
