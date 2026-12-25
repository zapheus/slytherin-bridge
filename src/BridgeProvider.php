<?php

namespace Zapheus\Bridge\Slytherin;

use Rougin\Slytherin\Container\Container as SlytherinContainer;
use Rougin\Slytherin\Integration\Configuration as SlytherinConfig;
use Zapheus\Contract\Container\Writable;
use Zapheus\Contract\Provider\Provider;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class BridgeProvider implements Provider
{
    const CONTAINER = 'Rougin\Slytherin\Container\Container';

    /**
     * @var \Rougin\Slytherin\Integration\IntegrationInterface[]
     */
    protected $items;

    /**
     * Initializes the provider instance.
     *
     * @param \Rougin\Slytherin\Integration\IntegrationInterface[] $items
     */
    public function __construct(array $items)
    {
        $this->items = $items;
    }

    /**
     * Registers the bindings in the container.
     *
     * @param \Zapheus\Contract\Container\Writable $container
     *
     * @return \Zapheus\Contract\Container\Writable
     */
    public function register(Writable $container)
    {
        $app = new SlytherinContainer;

        /** @var \Zapheus\Contract\Provider\Config */
        $config = $container->get(self::CONFIG);

        $config = new SlytherinConfig($config->all());

        foreach ($this->items as $item)
        {
            $app = $item->define($app, $config);
        }

        $container->set(self::CONTAINER, $app);

        return $container;
    }
}
