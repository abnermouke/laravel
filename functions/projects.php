<?php

/**
 * Power by abnermouke/laravel.
 * User: Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
 * Company: Chongqing Yunni Network Technology Co., Ltd.
 */


/**
 * Power by abnermouke/laravel.
 * User: Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
 * Company: Chongqing Yunni Network Technology Co., Ltd.
 */


if (!function_exists('proxy_assets')) {
    /**
     * 项目资源地址获取
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-12-17 15:53:04
     * @param string $path 文件路径
     * @param string $bucket 储存桶/目录信息
     * @param bool $version 是否追加版本号
     * @return string
     */
    function proxy_assets(string $path, string $bucket = '', bool $version = false): string
    {
        //判断当前项目环境
        switch (config('app.env', 'local')) {
            case 'production':

                //TODO : 整理线上第三方代理链接，如：七牛等其他OSS


                break;
            //预发布环境环境
            case 'release':

                //TODO : 整理线上预发布第三方代理链接，与线上正式环境一致，如：七牛等其他OSS

                break;
            default:
                //判断默认目录
                $bucket = $bucket ? ($bucket . '/') : $bucket;
                //整理路径
                $path = config('app.url') . '/' . $bucket . $path;
                break;
        }
        //判断是否需要增加版本号
        $path .= $version ? ((Str::contains($path, '?') ? '&' : '?') . 'v=' . config('builder.app_version')) : '';
        //返回路径
        return $path;
    }
}

if (!function_exists('format_datetime')) {
    /**
     * 格式化日期时间
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2024-02-18 23:50:03
     * @param string $format
     * @param mixed $time
     * @return bool|string
     */
    function format_datetime(string $format = 'Y-m-d H:i:s', mixed $time = false): bool|string
    {
        //返回格式化日期时间
        return \Abnermouke\Helpers\Libraries\BasicLibrary::formatDateTime($format, $time);
    }
}

// 其他项目自定义辅助函数
