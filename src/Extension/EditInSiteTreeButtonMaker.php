<?php

namespace Sunnysideup\EditeInSiteTreeButton\Extension;

use SilverStripe\Forms\FormField;
use SilverStripe\CMS\Model\SiteTree;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\LiteralField;


use SilverStripe\Core\Convert;

use SilverStripe\Core\Extension;

class EditInSiteTreeButtonMaker extends Extension
{

    public function updateFormActions(FieldList $fields)
    {
        if ($this->isSiteTreeRecord() && $fields->fieldByName('MajorActions') instanceof FormField) {
            $record = $this->getOwner()->getRecord();
            $phrase = _t(self::class . '.EditInSiteTree', '⇱ Edit in SiteTree');
            $fields->fieldByName('MajorActions')->unshift(
                LiteralField::create(
                    'EditInSiteTreeButton',
                    '<a href="'.Convert::raw2att($record->CMSEditLink()).'" class="btn action" style="border: 1px solid #dbe0e9; margin-right: 10px;">' . $phrase . '</a>'
                )
            );
        }
    }

    protected function isSiteTreeRecord() : bool
    {
        $record = $this->getOwner()->getRecord();
        return $record && $record instanceof SiteTree;
    }


}
