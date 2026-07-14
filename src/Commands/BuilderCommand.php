<?php

namespace Abnermouke\Laravel\Commands;

use Illuminate\Support\Str;
use Abnermouke\Helpers\Libraries\BasicLibrary;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

/**
 * 扩展包构建命令
 */
class BuilderCommand extends Command
{


    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'builder:laravel';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '初始化abnermouke/laravel扩展包基本信息（首次引入时调用）';

    /**
     * 构造函数
     * @param mixed $config
     */
    public function __construct(mixed $config)
    {
        // 引入父级构造
        parent::__construct();
    }


    /**
     * 执行命令
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-10 15:16:09
     * @return int
     * @throws Exception
     */
    public function handle(): int
    {
        // 询问域名
        $domain = $this->ask('请输入当前项目默认域名，如：baidu.com', 'domain.com');
        // 替换文件关键词（configs/project.php）
        $project_php_tpl = str_replace(['// __DEFAULT_USE_USAGE__', 'domain.com', '__APP_KEY__', '__APP_SECRET__', '__AES_IV__', '__AES_ENCRYPT_KEY__'], ['', $domain, 'AK'.date('Ymd').strtoupper(Str::random(10)), strtoupper(md5(BasicLibrary::createSn().Str::random())), strtoupper(Str::random()), strtoupper(Str::random())], file_get_contents(config_path('project.php')));
        // 替换内容
        file_put_contents(config_path('project.php'), $project_php_tpl);
        // 替换文件关键词（configs/builder.php）
        $builder_php_tpl = str_replace(['__APP_VERSION__', '__DEFAULT_DATABASE_CONNECTION__', '__DEFAULT__CACHE_DRIVER__'], [rand(10000, 99999), 'mysql', 'file'], file_get_contents(config_path('builder.php')));
        // 替换内容
        file_put_contents(config_path('builder.php'), $builder_php_tpl);
        // 设置开放storage
        Artisan::call('storage:link');
        // 执行成功
        $this->output->success('构建初始化完成！');
        // 返回成功
        return 0;
    }


}
