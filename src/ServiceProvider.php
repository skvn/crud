<?php

namespace Skvn\Crud;

use Illuminate\Support\ServiceProvider as LServiceProvider;

class ServiceProvider extends LServiceProvider
{
    public function boot()
    {

        //Messages
        $this->loadTranslationsFrom(__DIR__.'/../resources/lang', 'crud');

        //Assets
        if (! $this->isLumen()) {
            $this->publishes([__DIR__.'/../config/' => config_path().'/'], 'config');
            $this->publishes([__DIR__.'/../public/' => public_path().'/vendor/crud/'], 'assets');
            $this->publishes([__DIR__.'/../database/' => base_path('database')], 'database');
        }

        //Views
        $paths = [];

        foreach ($this->app['config']->get('view.paths') as $path) {
            $paths[] = $path.'/crud';
        }

        $this->app['view']->getFinder()->prependNamespace('crud', $paths);

        $this->loadViewsFrom(dirname(__DIR__).'/resources/views', 'crud');

        // Routing
        include __DIR__.DIRECTORY_SEPARATOR.'routes.php';
    }

    public function register()
    {
        $this->registerCommands();
        $this->registerHelpers();
        $this->registerControls();


        // Register dependancy aliases
        $loader = \Illuminate\Foundation\AliasLoader::getInstance();
        $loader->alias('Crud', Facades\Crud::class);
        $loader->alias('Cms', Facades\Cms::class);

    }

    protected function registerCommands()
    {
    }

    protected function registerHelpers()
    {
        $this->app->bindIf('skvn.cms', function ($app) {
            return new Helper\CmsHelper();
        }, true);
        $this->app->bindIf('skvn.crud', function ($app) {
            return new Helper\CrudHelper($app);
        }, true);
        $this->app->bindIf('skvn.crud.filter.storage', function ($app) {
            return new Filter\Storage($app);
        }, true);
    }

    protected function registerControls()
    {
        foreach ($this->app['config']->get('crud_common')['form_controls'] as $class) {
            Form\Form::registerControl($class);
        }
    }

    public function provides()
    {
        return [[
            'skvn.cms',
            'skvn.crud',
            'skvn.crud.filter.storage',
        ]];
    }

    protected function isLumen()
    {
        return strpos($this->app->version(), 'Lumen') !== false;
    }
}
