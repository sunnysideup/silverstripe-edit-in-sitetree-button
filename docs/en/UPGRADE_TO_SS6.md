# Upgrade to Silverstripe CMS 6

## New requirements

⚠️ **BREAKING CHANGE:** Silverstripe 4 and 5 are no longer supported. Update `composer.json` in your project:

- `silverstripe/framework`: `^4.0 || ^5.0` → `^6.0`
- `silverstripe/recipe-cms`: `^4.0 || ^5.0` → `^6.0`

Your project must be on Silverstripe CMS 6 before installing this version. Stay on the previous release if you are still on SS4/SS5.

## Autoloading / namespace

⚠️ **BREAKING CHANGE:** The PSR-4 autoload key in `composer.json` changed from `Sunnysideup\EditeInSiteTree\` to `Sunnysideup\EditeInSiteTreeButton\`. The old key did not match the namespace used by the classes in `src/`, so autoloading was broken.

- Update any references to the old namespace in your project (YAML config, `use` statements, extension declarations) to `Sunnysideup\EditeInSiteTreeButton\...`.
- Run `composer dump-autoload` after updating.

🚨 **CRITICAL REVIEW REQUIRED: the namespace still contains the typo "Edite" (`EditeInSiteTreeButton`). It has been kept for consistency with the existing classes. Check that any extension config targeting `Sunnysideup\EditeInSiteTreeButton\Extension\EditInSiteTreeButtonMaker` resolves correctly in your project, and flush the manifest (`?flush=1`).**

## API changes

### `EditInSiteTreeButtonMaker` extension

- `$this->owner` is removed in SS6. The extension now uses `$this->getOwner()`. ⚠️ **BREAKING CHANGE** for any subclass or custom code copied from this extension: replace `$this->owner` with `$this->getOwner()`.
- The CMS edit link in the "⇱ Edit in SiteTree" button is now escaped with `Convert::raw2att()` before output in the `href`. No action needed unless you override the markup.

## Documentation

- Added `docs/en/FINAL_REVIEW.md`, listing the fixes applied during the upgrade.
