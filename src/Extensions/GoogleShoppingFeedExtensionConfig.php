<?php

declare(strict_types=1);

namespace Sunnysideup\EcommerceGoogleShoppingFeed\Extensions;

use Sunnysideup\Ecommerce\Model\Config\EcommerceDBConfig;
use SilverStripe\Core\Extension;
use SilverStripe\Forms\CurrencyField;
use SilverStripe\Forms\FieldList;

/**
 * Class \Sunnysideup\EcommerceGoogleShoppingFeed\Extensions\GoogleShoppingFeedExtension
 *
 * @property EcommerceDBConfig|GoogleShoppingFeedExtensionConfig $owner
 */
class GoogleShoppingFeedExtensionConfig extends Extension
{
    /**
     * @var array
     */
    private static $db = [
        'MinimumPriceForGoogleShoppingFeed' => 'Currency',
    ];

    /**
     * Add the fields to "CMSFields" (if we are not using settings fields).
     */
    public function updateCMSFields(FieldList $fields)
    {
        $fields->addFieldsToTab(
            'Root.GoogleFeed',
            [
                CurrencyField::create('MinimumPriceForGoogleShoppingFeed', 'Minimum Price for Feed')
                    ->setDescription('Minimum Product Price for Google Shopping Feed (leave empty to include all products)'),
            ]
        );
    }
}
