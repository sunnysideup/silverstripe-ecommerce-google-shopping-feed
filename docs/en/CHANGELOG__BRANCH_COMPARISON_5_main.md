# Breaking changes: 5 -> main

Compared: `5` (b772264) -> `main` (5afd135), generated 2026-12-07.

## Summary

The `main` branch targets Silverstripe 6 (framework ^6.3.10, recipe-cms ^6.0) and depends on `dev-main` of the ecommerce modules. It also changes extension base classes and method visibility.

## Breaking changes

### PHP

- `GoogleShoppingFeedController::getFileData()` changed from `public` to `protected`. External callers will fail; call the public download/feed API instead, and update subclasses that override it to `protected`.
- `GoogleShoppingFeedExtension`, `GoogleShoppingFeedExtensionConfig` and `GoogleShoppingFeedProductGroupExtension` now extend `SilverStripe\Core\Extension` instead of `SilverStripe\ORM\DataExtension`. Code relying on `DataExtension` behaviour or type checks may break. The `$db` and other config statics remain on these classes, so verify that the fields are still created (unconfirmed).
- `GoogleProductCategory::onBeforeWrite()` and `onAfterWrite()` changed from `public` to `protected`. Calls from outside, and subclass overrides declared `public`, will fail; make overrides `protected`.
- `GoogleShoppingFeedController`: the feed XML `<title>` and `<description>` are now HTML-escaped. Output differs for site titles or taglines containing `&`, `<` or `>`.
- `GoogleProductCategory`: the debug output (`echo`/`print_r`) in the category-loading method was removed. Anything that depended on that output will change.

### Composer

- Requires `silverstripe/framework` `^6.3.10` (newly added) and `silverstripe/recipe-cms` `^6.0` (was `^5.0`). The site must be on Silverstripe 6.
- `sunnysideup/ecommerce` and `sunnysideup/download` changed from `5.x-dev` to `dev-main`. Your project needs matching stability and branch settings.
- `tractorcow/silverstripe-autocomplete` changed from `^5.0` to `*`.
