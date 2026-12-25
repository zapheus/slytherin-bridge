<?php

namespace Zapheus\Bridge\Slytherin;

use Rougin\Slytherin\Routing\Router;
use Zapheus\Container\Container as Zapheus;
use Zapheus\Routing\Route;
use Zapheus\Routing\Router as ZapheusRouter;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class RoutingProviderTest extends Testcase
{
    /**
     * @var \Zapheus\Contract\Container\Writable
     */
    protected $app;

    /**
     * @var \Zapheus\Contract\Provider\Provider
     */
    protected $self;

    /**
     * @return void
     */
    public function test_passed_if_route_is_added()
    {
        $app = $this->self->register($this->app);

        /** @var \Zapheus\Contract\Routing\Router */
        $router = $app->get(RoutingProvider::ZAPHEUS_ROUTER);

        $ctrl = 'Zapheus\Bridge\Slytherin\Fixture\Controllers\TestController';

        $handler = array($ctrl, 'index');

        $expect = array(new Route('GET', '/', $handler));

        $actual = $router->routes();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_router_is_created()
    {
        $app = $this->self->register(new Zapheus);

        $expect = (string) RoutingProvider::ZAPHEUS_ROUTER;

        $actual = $app->get(RoutingProvider::ZAPHEUS_ROUTER);

        $this->assertInstanceOf($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_router_exists()
    {
        $router = new ZapheusRouter;

        $this->app->set(RoutingProvider::ZAPHEUS_ROUTER, $router);

        $app = $this->self->register($this->app);

        $actual = $app->get(RoutingProvider::ZAPHEUS_ROUTER);

        $this->assertSame($router, $actual);
    }

    /**
     * @return void
     */
    protected function doSetUp()
    {
        $router = new Router;

        $router->get('/', 'Zapheus\Bridge\Slytherin\Fixture\Controllers\TestController@index');

        $this->app = new Zapheus;

        $this->self = new RoutingProvider($router);
    }
}
