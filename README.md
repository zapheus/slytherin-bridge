# Slytherin Integration Bridge

[![Latest Version on Packagist][ico-version]][link-packagist]
[![Software License][ico-license]][link-license]
[![Build Status][ico-build]][link-build]
[![Coverage Status][ico-coverage]][link-coverage]
[![Total Downloads][ico-downloads]][link-downloads]

Converts Slytherin Integrations to [Zapheus](https://github.com/zapheus/zapheus) providers.

## Installation

Install `Slytherin Bridge` via [Composer](https://getcomposer.org/):

``` bash
$ composer require zapheus/slytherin-bridge
```

## Basic usage

``` php
use Acme\Integrations\AuthIntegration;
use Acme\Integrations\RoleIntegration;
use Zapheus\Bridge\Slytherin\BridgeProvider;
use Zapheus\Container\Container;
use Zapheus\Provider\Config;

// Add the integrations to the bridge ---
$items = array(new AuthIntegration);

$items[] = new RoleIntegration;

$provider = new BridgeProvider($items);
// --------------------------------------

// Initialize the config and container ----
$config = new Config;

$app = new Container;

$app->set(BridgeProvider::CONFIG, $config);

$app = $provider->register($app);
// ----------------------------------------

$slytherin = $app->get(BridgeProvider::CONTAINER);
```

## Changelog

Please see [CHANGELOG][link-changelog] for more recent changes and latest updates.

## Contributing

See [CONTRIBUTING][link-contributing] on how to contribute to the project.

## License

The MIT License (MIT). Please see [LICENSE][link-license] for more information.

[ico-build]: https://img.shields.io/github/actions/workflow/status/zapheus/slytherin-bridge/build.yml?style=flat-square
[ico-coverage]: https://img.shields.io/codecov/c/github/zapheus/slytherin-bridge?style=flat-square
[ico-downloads]: https://img.shields.io/packagist/dt/zapheus/slytherin-bridge.svg?style=flat-square
[ico-license]: https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square
[ico-version]: https://img.shields.io/packagist/v/zapheus/slytherin-bridge.svg?style=flat-square

[link-build]: https://github.com/zapheus/slytherin-bridge/actions
[link-changelog]: https://github.com/zapheus/slytherin-bridge/blob/master/CHANGELOG.md
[link-contributing]: https://github.com/zapheus/slytherin-bridge/blob/master/CONTRIBUTING.md
[link-coverage]: https://app.codecov.io/gh/zapheus/slytherin-bridge
[link-downloads]: https://packagist.org/packages/zapheus/slytherin-bridge
[link-license]: https://github.com/zapheus/slytherin-bridge/blob/master/LICENSE.md
[link-packagist]: https://packagist.org/packages/zapheus/slytherin-bridge
