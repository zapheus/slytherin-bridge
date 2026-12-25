<?php

namespace Zapheus\Bridge\Slytherin;

use Rougin\Slytherin\Http\HttpIntegration;
use Rougin\Slytherin\Template\RendererIntegration;
use Zapheus\Container\Container;
use Zapheus\Provider\Config;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class BridgeProviderTest extends Testcase
{
    const RENDERER = 'Rougin\Slytherin\Template\RendererInterface';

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
    public function test_passed_if_renderer_exists()
    {
        $app = $this->self->register($this->app);

        /** @var \Rougin\Slytherin\Container\Container */
        $app = $app->get(BridgeProvider::CONTAINER);

        $this->assertTrue($app->has(self::RENDERER));
    }

    /**
     * @return void
     */
    public function test_passed_if_template_is_rendered()
    {
        $app = $this->self->register($this->app);

        /** @var \Rougin\Slytherin\Container\Container */
        $app = $app->get(BridgeProvider::CONTAINER);

        /** @var \Rougin\Slytherin\Template\RendererInterface */
        $renderer = $app->get(self::RENDERER);

        $expect = 'Hello world';

        $actual = $renderer->render('HelloWorld');

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    protected function doSetUp()
    {
        $this->app = new Container;

        $config = new Config;

        $config->set('app.views', __DIR__ . '/Fixture');

        $this->app->set(BridgeProvider::CONFIG, $config);

        $items = array(new HttpIntegration);

        $items[] = new RendererIntegration;

        $this->self = new BridgeProvider($items);
    }
}
