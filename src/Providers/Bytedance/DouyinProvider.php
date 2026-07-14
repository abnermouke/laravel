<?php

namespace Abnermouke\Laravel\Providers\Bytedance;

use Abnermouke\Laravel\Providers\Bytedance\Douyin\MiniProgramingProvider;

/**
 * 抖音服务提供者
 */
class DouyinProvider
{

    /**
     * 创建抖音小程序实例
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2026-04-24 11:00:31
     * @param array $configs
     * @return MiniProgramingProvider
     */
    public function miniPrograming(array $configs = []): MiniProgramingProvider
    {
        // 创建抖音小程序实例
        return new MiniProgramingProvider($configs);
    }

}
