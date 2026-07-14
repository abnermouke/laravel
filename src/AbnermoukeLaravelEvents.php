<?php

namespace Abnermouke\Laravel;

use Abnermouke\Helpers\Assets\File;
use Abnermouke\Helpers\Assets\Path;

/**
 * 触发事件
 */
class AbnermoukeLaravelEvents
{


    /**
     * 扩展包被加载时触发
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-10 15:05:47
     * @return true
     */
    public static function autoload(): bool
    {
        // 判断文件是否存在
        if (File::missing(($target_path = Path::public('static/avatars')))) {
            // 检查路径
            File::makeDirectory($target_path, 0755, true);
            // 查询全部文件
            foreach (($files = File::files(Path::vendor('abnermouke/laravel/data/avatars'))) as $k => $file) {
                // 复制文件
                File::copy($file['path'], $target_path.'/'.$file['basename']);
                // 释放内存
                unset($files[$k], $file);
            }
        }
        //设置执行完毕
        return true;
    }

}
