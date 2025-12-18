<?php

namespace Abnermouke\Laravel;

use Abnermouke\Laravel\Commands\BuilderCommand;
use Abnermouke\Laravel\Commands\InterfaceCommand;
use Abnermouke\Laravel\Commands\PackageCommand;
use Illuminate\Support\ServiceProvider;

class AbnermoukeLaravelServiceProvider extends ServiceProvider
{


    /**
     * 注册服务
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 13:40:42
     */
    public function register(): void
    {
        //引入配置
        $this->app->singleton('command.builder.package', function ($app) {
            //返回实例
            return new PackageCommand($app['config']['builder']);
        });
        //引入配置
        $this->app->singleton('command.builder.laravel', function ($app) {
            //返回实例
            return new BuilderCommand($app['config']);
        });
        //引入配置
        $this->app->singleton('command.builder.interface', function ($app) {
            //返回实例
            return new InterfaceCommand($app['config']['builder']);
        });
    }

    /**
     * Bootstrap services.
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 13:40:56
     */
    public function boot(): void
    {
        // 发布配置文件
        $this->publishes([
            __DIR__.'/../configs/builder.php' => config_path('builder.php'),
            __DIR__.'/../configs/project.php' => config_path('project.php'),
            __DIR__.'/Commands/TestCommand.php' => app_path('Console/Commands/TestCommand.php'),
            __DIR__.'/Commands/UpdateCommand.php' => app_path('Console/Commands/Application/UpdateCommand.php'),
            __DIR__.'/../functions/auth.php' => app_path('Helpers/auth.php'),
            __DIR__.'/../functions/response.php' => app_path('Helpers/response.php'),
            __DIR__.'/../functions/auth.projects' => app_path('Helpers/projects.php'),
            __DIR__.'/Middlewares/AbnermoukeLaravelMiddleware.php' => app_path('Http/Middleware/Abnermouke/AbnermoukeLaravelMiddleware.php'),
        ]);
        // 注册配置
        $this->commands('command.builder.package');
        $this->commands('command.builder.laravel');
        $this->commands('command.builder.interface');
    }


}
