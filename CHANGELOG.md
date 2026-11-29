# Changelog

## [Unreleased] — from 25f15d1 to b772264 (2026-11-29)

### Added
- Feed variations: the feed is now served at `shoppingfeed/<segment>` and can be filtered to a single product group (`parentid___123`) or specific products (`internalitemids___a.b.c`). Filters can be combined with `---`. Each variation is cached as its own file. Invalid, overly long or unknown-group segments return a 404 instead of falling back to the full feed.
- Product groups have a new "Google Product Category Override" field (in a "GoogleFeed" tab), used when products in the group have no category of their own.
- Per-IP throttling of new feed file generation (default 10 per 10 minutes, configurable). Over the limit returns HTTP 429. Already-cached feeds are not throttled.
- Configurable cache max-age (default 300 seconds) for successful feed responses.
- The Google product category list can now be rebuilt automatically on `dev/build`, and the taxonomy file path is configurable.

### Changed
- Google product category records now use the Google ID as their database ID, have a unique index on the Google ID, and are read-only in the CMS (no create or edit).
- Category management moved from per-product selection to per-product-group.
- Feed XML: extra images and other repeated elements use a `___N` key suffix that is stripped on output; `title`, `description` and `link` are unprefixed, other elements use the `g:` namespace. Empty values are now output rather than skipped.
- RSS version declared as 2.0 (previously 3.0) in the feed and template.
- Assets URL is built from the absolute base URL and the assets directory constant.
- `standardiseToArray` in the product collection is now `protected` (was `private`), so it can be extended.
- Tightened EAN validation (`"0"` is treated as empty).
- Requires Silverstripe 5: `sunnysideup/ecommerce` and `sunnysideup/download` now `5.x-dev`, `silverstripe/recipe-cms` and `tractorcow/silverstripe-autocomplete` `^5.0`. Uses the renamed `CachedDownload` class from the download module.

### Removed
- The per-product Google Product Category relation and its autocomplete field.
- Unused `htmlToCleanText` helper and unused imports.
- Support for Silverstripe 4 in dependency constraints.

### Fixed
- Corrected RSS version number in the feed output.
- Cleaner handling of feed URLs so segments like `parentid-123` are not treated as action names.

### Dependencies
- Changed constraints (no lock delta supplied): `sunnysideup/ecommerce` `*` → `5.x-dev`; `sunnysideup/download` `dev-main` → `5.x-dev`; `silverstripe/recipe-cms` `^4.0 || ^5.0` → `^5.0` (drops 4.x); `tractorcow/silverstripe-autocomplete` `^4.0 || ^5.0` → `^5.0`.

### ⚠️ Review carefully
- **Database changes:** new `GoogleProductCategoryOverride` column on product groups; the per-product `GoogleProductCategoryID` relation is removed (existing selections are lost); unique index on `GoogleProductCategory.GoogleID`.
- **Data-destructive:** on `dev/build`, `GoogleProductCategory` is truncated and rebuilt when counts mismatch or IDs differ from Google IDs. This can take 5–10 minutes. Anything referencing the old IDs will break.
- **Debug output left in:** `getGoogleCategories()` echoes and `print_r`s the full category list, which will pollute `dev/build` output and any other caller.
- **Route change:** `shoppingfeed.xml` is replaced by `shoppingfeed//$segment`, and cached file names change. Check that submitted feed URLs in Google Merchant Center still resolve.
- **Feed output changes:** RSS version, namespaced element names and empty values now emitted; verify the feed in Merchant Center.
- **Throttling:** relies on client IP detection; behind a proxy/CDN all users could share one IP and hit the 429 limit. Adds a new cache configuration.
- **Dropped Silverstripe 4 support**, and dev-branch (`5.x-dev`) dependencies.
- **Removed public API:** the product-category relation/method and `htmlToCleanText`.


To save time and speed up development, we do not maintain a change log.

Please see commit log on github for changes or contact Sunny Side Up for more information.
