# Upgrading to Silverstripe CMS 6

## Requirements

- ⚠️ **BREAKING CHANGE:** `silverstripe/recipe-cms` is now `^6.0` (was `^4.0 || ^5.0`). Silverstripe 4 and 5 are no longer supported by this version of the module. Pin the previous release if you need them.

## Front-end assets

- ⚠️ **BREAKING CHANGE:** The `DATAOBJECTPREVIEW_DIR` constant is no longer used for asset paths. Requirements now use the module resource syntax:
  - `DataObjectPreviewField`: `sunnysideup/dataobjectpreview:client/js/DataObjectPreviewer.js`
  - `GridFieldDataObjectPreview`: `sunnysideup/dataobjectpreview:client/js/DataObjectPreviewer.js` and `sunnysideup/dataobjectpreview:client/css/DataObjectPreviewer.css`
- If you load these files yourself, or override the field/GridField component, replace `DATAOBJECTPREVIEW_DIR . '/js/...'` and `'/css/...'` with the paths above.

**🚨 CRITICAL REVIEW REQUIRED: The diff only changes the paths. It does not show the JS/CSS files moving into `client/`, and it does not show a `composer.json` `extra.expose` entry. Confirm that `client/js/DataObjectPreviewer.js` and `client/css/DataObjectPreviewer.css` exist, and that `client` is exposed to `public/_resources`. Otherwise the assets will 404.**

## Preview cache

**🚨 CRITICAL REVIEW REQUIRED: Preview HTML is still cached in `<module>/cache` and served via `data-src` relative to the base folder (`src/DataObjectPreviewer.php`, `_config.php`). With SS6's public webroot and the module in `vendor/`, this location is not web-accessible, so previews will likely fail to load. Move the cache to `assets/` or the TempFolder and update the JS to match. This is not done in the upgrade.**

## Configuration

- ⚠️ **BREAKING CHANGE:** In `_config/database.legacy.yml`, the `classname_value_remapping` target changed from `SilverStripe\ORM\DatabaseAdmin` to `SilverStripe\Dev\Command\DbBuild`. If you set remapping config on `DatabaseAdmin` in your own project, move it to `DbBuild`.

**🚨 CRITICAL REVIEW REQUIRED: Every mapping in this file maps a class name to itself, so it does nothing. Delete `_config/database.legacy.yml`. The file also now starts with a stray blank line.**

## Tooling (no action needed)

- Added `.editorconfig`.
- Added `.agents/` to `.gitignore`.
