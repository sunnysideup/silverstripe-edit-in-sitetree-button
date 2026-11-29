# Final review

## Fixed
- composer.json: PSR-4 namespace `Sunnysideup\EditeInSiteTree\` did not match the class namespace `Sunnysideup\EditeInSiteTreeButton\`; corrected so autoloading works.
- src/Extension/EditInSiteTreeButtonMaker.php: `$this->owner` replaced with `$this->getOwner()` (the `owner` property is removed in SS6).
- src/Extension/EditInSiteTreeButtonMaker.php: escaped the CMS edit link with `Convert::raw2att` in the HTML output; replaced unused `Controller` import with `Convert`.
