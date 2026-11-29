<?php

namespace Sunnysideup\EcommerceGoogleShoppingFeed\Extensions;

use Sunnysideup\Ecommerce\Pages\ProductGroup;
use SilverStripe\Core\Extension;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\TextField;

/**
 * @property ProductGroup|GoogleShoppingFeedProductGroupExtension $owner
 * @property string $GoogleProductCategoryOverride
 */
class GoogleShoppingFeedProductGroupExtension extends Extension
{
    private static $db = [
        'GoogleProductCategoryOverride' => 'Varchar(255)',
    ];

    public function updateCMSFields(FieldList $fields): void
    {
        $fields->addFieldToTab(
            'Root.GoogleFeed',
            TextField::create(
                'GoogleProductCategoryOverride',
                'Google Product Category Override'
            )->setDescription('Used when products in this group do not have their own Google product category set.')
        );
    }
}
