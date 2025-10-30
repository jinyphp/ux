<?php

namespace Jiny\UX;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

class UXServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap services.
     */
    public function boot()
    {
        // Blade 컴포넌트 등록
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'jiny-ux');

        // 컴포넌트 네임스페이스 등록
        Blade::componentNamespace('Jiny\\UX\\Components', 'ux');

        // 익명 컴포넌트들 자동 등록
        $this->registerBladeComponents();

        // 설정 파일 publish
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/ux.php' => config_path('ux.php'),
            ], 'jiny-ux-config');

            $this->publishes([
                __DIR__.'/../resources/views/components' => resource_path('views/components'),
            ], 'jiny-ux-components');
        }
    }

    /**
     * Register services.
     */
    public function register()
    {
        // 설정 파일 merge
        $this->mergeConfigFrom(__DIR__.'/../config/ux.php', 'ux');
    }

    /**
     * Blade 컴포넌트들을 자동으로 등록
     */
    protected function registerBladeComponents()
    {
        $componentPath = __DIR__.'/../resources/views/components';

        if (is_dir($componentPath)) {
            $files = glob($componentPath . '/*.blade.php');

            foreach ($files as $file) {
                $originalName = basename($file, '.blade.php');

                // x- 접두사가 붙은 이름으로 등록
                $xComponentName = 'x-' . $originalName;
                Blade::component('jiny-ux::components.' . $originalName, $xComponentName);

                // x- 접두사 없는 이름으로도 등록
                Blade::component('jiny-ux::components.' . $originalName, $originalName);
            }
        }
    }
}