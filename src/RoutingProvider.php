<?php

namespace Zapheus\Bridge\Slytherin;

use Rougin\Slytherin\Routing\RouterInterface;
use Zapheus\Contract\Container\Container;
use Zapheus\Contract\Container\Writable;
use Zapheus\Contract\Provider\Provider;
use Zapheus\Routing\Route;
use Zapheus\Routing\Router as ZapheusRouter;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class RoutingProvider implements Provider
{
    const ZAPHEUS_ROUTER = 'Zapheus\Contract\Routing\Router';

    /**
     * @var \Rougin\Slytherin\Routing\RouterInterface
     */
    protected $router;

    /**
     * Initializes the provider instance.
     *
     * @param \Rougin\Slytherin\Routing\RouterInterface $router
     */
    public function __construct(RouterInterface $router)
    {
        $this->router = $router;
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
        $zapheus = $this->zapheus($container);

        foreach ($this->router->routes() as $item)
        {
            /** @var callable|string */
            $handler = $item->getHandler();

            $route = new Route($item->getMethod(), $item->getUri(), $handler);

            $zapheus->add($route);
        }

        $container->set(self::ZAPHEUS_ROUTER, $zapheus);

        return $container;
    }

    /**
     * Returns the Zapheus router if it exists from container.
     *
     * @param \Zapheus\Contract\Container\Container $app
     *
     * @return \Zapheus\Contract\Routing\Router
     */
    protected function zapheus(Container $app)
    {
        if (! $app->has(self::ZAPHEUS_ROUTER))
        {
            return new ZapheusRouter;
        }

        /** @var \Zapheus\Contract\Routing\Router */
        return $app->get(self::ZAPHEUS_ROUTER);
    }
}
