<?php

namespace Webkul\BagistoApi\OpenApi;

class ApiGuide
{
    /**
     * The Markdown guide at the top of the admin OpenAPI document.
     */
    public const ADMIN = <<<'MARKDOWN'
The admin REST API of Bagisto covers every menu of the admin panel under `/api/admin`. Every operation is also available over GraphQL at `POST /api/admin/graphql`.

## Authentication

Send `Authorization: Bearer <token>` on every request. Only the five sign-in operations are public: `POST /auth/login`, `/auth/two-factor`, `/auth/refresh`, `/auth/forgot-password` and `/auth/reset-password`. Each operation lists the tokens it accepts under **security**.

| Token | Used by | How to get one | Lifetime |
|---|---|---|---|
| `adminAccessToken` | Apps that sign in: web, mobile, POS and desktop. | `POST /auth/login`, renewed with `POST /auth/refresh`. | 15 minutes by default; the refresh token lasts 30 days. |
| `adminApiToken` | Server integrations, such as an ERP, a PIM or a warehouse system. | *Settings → API Tokens* in the admin panel, or `php artisan bagisto-api:api-token:create`. | Until its expiry date, if it has one. |

A token carries no permissions. Every request is checked against the admin's **role permissions**, exactly as in the admin panel. The lifetimes, rate limits and revocation rules are set under **Configuration → API → Admin Authentication**.

### Signing In from an App

1. Call `POST /auth/login` with `email` and `password`, and optionally `device_name` and `client_type` (`web`, `mobile`, `pos`, `desktop` or `other`). The answer carries `accessToken`, `refreshToken` and their expiry times, the `session`, the `admin` and the role's `permissions`.
2. Send `Authorization: Bearer <accessToken>` on every request.
3. When a request answers `401` with `access_token_expired`, call `POST /auth/refresh` with `{ "refresh_token": "<refreshToken>" }`, store the new pair and retry. A refresh token works once; presenting a used one ends the whole session.
4. When the refresh answers `401` with `refresh_token_invalid`, log in again.
5. `POST /auth/logout` ends the session, and `POST /auth/logout-all` ends every session of the admin.

Keep both tokens in secure storage, and run one refresh at a time.

### Two-Factor Authentication

When two-factor authentication is on, the login answers `202` with `twoFactorRequired: true` and a `challengeToken` that is valid for 5 minutes. Send it with the 6-digit `code`, or a `backup_code`, to `POST /auth/two-factor` to receive the token pair. Five wrong codes revoke the challenge.

### API Tokens

An API token acts as its admin, with that admin's role, and works only from the **domain** it is bound to. In the default `dns` mode, the request must come from an IP address the domain resolves to; in the `origin` mode, the `Origin` or `Referer` host must match. A request from anywhere else answers `403` with `api_token_domain_mismatch`.

API tokens are created in the admin panel or the console, never through the API, and they cannot be refreshed: when one answers `401` with `api_token_expired` or `api_token_revoked`, create a new one. They cannot call the session operations (`POST /auth/logout`, `POST /auth/logout-all`, `GET /auth/sessions`, `DELETE /auth/sessions/{id}` and `PUT /account`), which answer `403` with `access_token_required`.

### Sessions

`GET /auth/sessions` lists the caller's sessions, `GET /settings/api-sessions` lists every admin's, and `GET /settings/users/{id}/sessions` lists one admin's. `DELETE /settings/users/{id}/sessions` ends all of an admin's sessions. A password change through `PUT /account` ends the admin's other sessions when *Revoke Sessions on Password Change* is on, which is the default, and a password reset ends them all.

## Errors

Authentication errors carry a code in `error` (in `extensions.code` over GraphQL) and a translated `message`. Other errors are problem documents with `type`, `title`, `status` and `detail`.

| Status | Code | Meaning | What to do |
|---|---|---|---|
| 401 | `access_token_expired` | The access token has expired. | Refresh it, then retry. |
| 401 | `refresh_token_invalid` | The refresh token is expired, used or revoked. | Log in again. |
| 401 | `unauthenticated` | The token is missing or invalid, its session was revoked, or the admin is inactive. | Log in again. |
| 401 | `invalid_credentials` | The email or password is wrong. | Ask again; the message never says which. |
| 401 | `invalid_two_factor_code` | The two-factor code is wrong. | Retry the code. |
| 401 | `two_factor_challenge_invalid` | The challenge is used, expired or revoked. | Log in again. |
| 401 | `api_token_expired`, `api_token_revoked` | The API token can no longer be used. | Create a new API token. |
| 403 | `account_inactive` | The admin is inactive. | Ask an administrator to activate the account. |
| 403 | `api_token_domain_mismatch` | The API token was used from another domain. | Call from the bound domain. |
| 403 | `access_token_required` | An API token called a session operation. | Use a login session's access token. |
| 403 | — | The admin's role lacks the permission. | Grant the permission to the role. |
| 422 | `invalid_current_password`, `password_reset_token_invalid` | The current password or the reset token is wrong. | Correct the input. |
| 422 | — | The input is invalid; `detail` holds the first message. | Correct the input. |
| 429 | `too_many_login_attempts`, `too_many_password_requests`, `rate_limit_exceeded` | Too many failed attempts or requests. | Wait for the `Retry-After` seconds. |
MARKDOWN;

    /**
     * The Markdown guide at the top of the storefront OpenAPI document.
     */
    public const SHOP = <<<'MARKDOWN'
The storefront REST API of Bagisto covers the catalog, cart, checkout and customer account under `/api/shop`. Every operation is also available over GraphQL at `POST /api/graphql`.

## Authentication

Each operation lists what it needs under **security**.

| Scheme | Header | Needed by |
|---|---|---|
| `storefrontKey` | `X-STOREFRONT-KEY: <key>` | Every operation. |
| `customerToken` | `Authorization: Bearer <accessToken>` | The customer account: profile, addresses, orders, invoices, downloads, returns, reviews, wishlist, compare list, GDPR requests and EU withdrawals. |
| `guestCartToken` | `Authorization: Bearer <cartToken>` | The cart and checkout of a guest, instead of `customerToken`. |

### Storefront Key

Every request carries the storefront key in `X-STOREFRONT-KEY`. Create one with `php artisan bagisto-api:generate-key` and manage it with `php artisan bagisto-api:key:manage`. A missing key answers `401` with `missing_key`; an invalid, inactive or expired key answers `401` with `invalid_key`; a key used from an IP address it does not allow answers `403` with `invalid_key`; a key over its rate limit answers `429` with `rate_limit_exceeded` and `Retry-After`; and a key the store could not check answers `503` with `key_unverifiable` and `Retry-After`.

### Customers

1. Call `POST /customer/login` with `email` and `password`, and optionally `device_name` and `client_type`. The answer carries `accessToken`, which lasts 15 minutes by default, and `refreshToken`. Registration (`POST /customers`) and social login (`POST /customer/social-login`) return the same pair.
2. Send `Authorization: Bearer <accessToken>` on every customer request.
3. When a request answers `401` with `access_token_expired`, call `POST /customer/refresh` with the refresh token, store the new pair and retry. A refresh token works once; presenting a used one ends the whole session.
4. `POST /customer/logout` ends the session, and `POST /customer/logout-all` ends every session. `GET /customer/sessions` lists the sessions, and `DELETE /customer/sessions/{id}` ends one.

A failed login answers `401` with `invalid_credentials`, an inactive or unverified account answers `403` with `account_inactive` or `account_unverified`, and too many failed logins answer `429` with `too_many_login_attempts`. An expired, revoked or forged access token answers `401` before the operation runs, except on the login, registration, refresh and password operations, which ignore it. The `token` field of the login answer repeats `accessToken` for older clients and will be removed.

### Guest Carts

`POST /cart` without an `Authorization` header creates a guest cart and returns its `cartToken`. Send it as `Authorization: Bearer <cartToken>` on the operations under `/cart`; with a customer token instead, they act on the customer's cart. When the guest logs in, send the cart token as `guest_cart_token` on `POST /customer/login` to merge the two carts, or call `POST /cart/merge` afterwards.

## Errors

Every error is a problem document with `type`, `title`, `status` and `detail`. Storefront key, token and rate limit errors add a machine-readable code in `error` and repeat the text in `message`.

| Status | Meaning |
|---|---|
| 400 | The request is refused by a rule of the store, such as an item that is not in the cart; `detail` says why. |
| 401 | The storefront key or the bearer token is missing, invalid or expired. |
| 403 | The storefront key is not allowed from this IP address, the record belongs to another customer, or the caller may not act on it. |
| 404 | The record does not exist, or a guest cart token asks for a record it does not hold. |
| 422 | A field is missing or invalid; `detail` holds the first message. |
| 429 | Too many requests or failed logins; wait for the `Retry-After` seconds. |
| 503 | The storefront key could not be checked; wait for the `Retry-After` seconds. |
MARKDOWN;
}
