<?php

namespace Abnermouke\Laravel\Libraries;

use Abnermouke\Helpers\Assets\File;
use SimpleSoftwareIO\QrCode\Generator;

/**
 * 二维码处理藏类
 */
class QrLibrary
{

    /**
     * 生成二维码
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-13 15:34:47
     * @param string $content
     * @param string $path
     * @param int $size
     * @param bool $force_merge
     * @return mixed
     */
    public static function create(string $content, string $path, int $size = 200, bool $force_merge = false): mixed
    {
        // 检查目录情况
        File::checkDictionary($path);
        // 判断文件是否存在
        if (!File::exists($path) || $force_merge) {
            // 生成实例
            $handler = new Generator();
            // 创建二维码
            $handler->format('png')->size((int)$size)->encoding('UTF-8')->generate($content, $path);
        }
        // 返回地址信息
        return $path;
    }
}
