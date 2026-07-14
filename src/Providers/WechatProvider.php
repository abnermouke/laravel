<?php

namespace Abnermouke\Laravel\Providers;

use Abnermouke\Helpers\Assets\Arr;
use Abnermouke\Helpers\Assets\Str;
use Abnermouke\Laravel\Providers\Wechat\MiniProgramingProvider;
use Abnermouke\Laravel\Providers\Wechat\OfficeAccountProvider;

/**
 * 微信服务提供者
 * @method OfficeAccountProvider officeAccount()
 * @method MiniProgramingProvider miniPrograming()
 */
class WechatProvider
{

    /**
     * 静态调用
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2026-04-18 17:45:35
     * @param string $name
     * @param array $arguments
     * @return mixed
     */
    public static function __callStatic(string $name, array $arguments = []): mixed
    {
        // 设置命名空间
        $namespace = Str::studly($name);
        // 设置服务提供者
        $provider = "\\Abnermouke\\Laravel\\Providers\\Wechat\\{$namespace}Provider";
        // 返回实例
        return new $provider($arguments ? Arr::first($arguments) : []);
    }

}
