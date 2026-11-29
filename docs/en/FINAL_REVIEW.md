# Final review

## Fixed
- src/Field/DataObjectPreviewField.php, src/Gridfield/GridFieldDataObjectPreview.php: Requirements paths now use the `sunnysideup/dataobjectpreview:client/...` module resource syntax (assets are exposed from `client/`; old `DATAOBJECTPREVIEW_DIR/js` paths don't exist in SS6).

## ⚠️ Upgrade work still to do
- src/DataObjectPreviewer.php, _config.php: preview HTML is cached in `<module>/cache` and served via `data-src` relative to the base folder. In vendor/ with SS6 (public webroot) this is not web-accessible; consider writing to assets/TempFolder and updating the JS.
- _config/database.legacy.yml: identity classname remapping, no-op; can likely be removed.
