# Silverstripe ecommerce-google-shopping-feed module
[![Build Status](https://travis-ci.org/sunnysideup/silverstripe-ecommerce-google-shopping-feed.svg?branch=master)](https://travis-ci.org/sunnysideup/silverstripe-ecommerce-google-shopping-feed)
[![Scrutinizer Code Quality](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-ecommerce-google-shopping-feed/badges/quality-score.png?b=master)](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-ecommerce-google-shopping-feed/?branch=master)
[![codecov.io](https://codecov.io/github/sunnysideup/silverstripe-ecommerce-google-shopping-feed/coverage.svg?branch=master)](https://codecov.io/github/sunnysideup/silverstripe-ecommerce-google-shopping-feed?branch=master)

[![Latest Stable Version](https://poser.pugx.org/sunnysideup/ecommerce-google-shopping-feed/version)](https://packagist.org/packages/sunnysideup/ecommerce-google-shopping-feed)
[![License](https://poser.pugx.org/sunnysideup/ecommerce-google-shopping-feed/license)](https://packagist.org/packages/sunnysideup/ecommerce-google-shopping-feed)
[![Monthly Downloads](https://poser.pugx.org/sunnysideup/ecommerce-google-shopping-feed/d/monthly)](https://packagist.org/packages/sunnysideup/ecommerce-google-shopping-feed)


## TL;DR

### also see Google Shopping Feed for more details: https://support.google.com/merchants/answer/7052112?hl=en

### to customise:

```yml
Sunnysideup\EcommerceGoogleShoppingFeed\Controllers\GoogleShoppingFeedController:
    dependencies:
        dataProviderAPI: '%$App\Provider\CustomGoogleShoppingFeedController'
        # ============= OR ================
        dataProviderAPI: '%$GoogleShoppingFeedDataProviderAPI'

SilverStripe\Core\Injector\Injector:
    GoogleShoppingFeedDataProviderAPI:
        class: App\Provider\CustomGoogleShoppingFeedController
```


## Requirements



See [composer.json](composer.json) for details


### Suggested Modules



See [composer.json](composer.json) for details


## Installation


```
composer require sunnysideup/ecommerce-google-shopping-feed
```

### Configuration



In the `_config` folder you will find the `ecommerce-google-shopping-feed.yml.example`
file that shows options for the configuration of this module.

We recommend that you:

  1. copy these `ecommerce-google-shopping-feed.yml.example` files into your
`app/_config` folder (where available - otherwise search for `private static $` in the module to see what can be configured)
  2. remove the .example extension,
  3. delete the lines you do not care about, and
  4. adjust the configurations that you would like to use.


## Contributing



We welcome any contributions. See [CONTRIBUTING.md](CONTRIBUTING.md) for more details.

## Paid assistance



You can pay us to create an improved / adapted version of this module for your own projects.  Please contact us if you like to find out more: [www.sunnysideup.co.nz](http://www.sunnysideup.co.nz).  For exmaple, we can write tests for this module.  

## Author



Sunny Side Up Ltd.


## Care to see more modules?

To find other modules, please visit [ssmods.com](http://ssmods.com/).
