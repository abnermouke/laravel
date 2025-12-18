<?php

namespace Abnermouke\Laravel\Commands;

use Illuminate\Console\Command;

/**
 * 测试命令
 */
class TestCommand extends Command
{



    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '系统测试（开发时使用）';

    /**
     * 执行命令
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-10 15:10:19
     * @return int
     */
    public function handle(): int
    {

        //执行成功
        $this->output->success('测试完毕');
        //返回成功
        return 0;
    }

}
