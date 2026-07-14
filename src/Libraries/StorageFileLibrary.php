<?php

namespace Abnermouke\Laravel\Libraries;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

/**
 * 文件储存藏类
 */
class StorageFileLibrary
{

    /**
     * 文件状态检测
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-13 14:54:24
     * @param string $storage_name 文件路径
     * @param string $storage_disk 驱动
     * @param bool $force_clear 是否清除可能已存在项
     * @return array
     */
    public static function check(string $storage_name, string $storage_disk = 'public', bool $force_clear = false): array
    {
        // 获取目录信息
        $storage_dir = dirname($storage_name);
        // 判断目录是否存在
        if (!File::isDirectory(($storage_dir = Storage::disk($storage_disk)->path($storage_dir)))) {
            // 创建目录
            File::makeDirectory($storage_dir, 0777, true);
        }
        // 整理地址信息
        $storage_path = Storage::disk($storage_disk)->path($storage_name);
        // 判断文件是否存在
        if ($force_clear && File::exists($storage_path)) {
            // 删除源文件
            File::delete($storage_path);
        }
        // 返回信息
        return compact('storage_name', 'storage_disk', 'storage_dir', 'storage_path');
    }

    /**
     * 移动文件
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-13 14:55:29
     * @param string $form_storage_path 原文件完整地址（需要移动的文件）
     * @param string $to_storage_name 目标文件storage名称
     * @param string $to_storage_disk 目标文件储存驱动
     * @param bool $force_merge 是否强制覆盖
     * @return bool
     */
    public static function move(string $form_storage_path, string $to_storage_name, string $to_storage_disk = 'public', bool $force_merge = true): bool
    {
        // 整理地址信息
        $to_storage_path = Storage::disk($to_storage_disk)->path($to_storage_name);
        // 判断原文件是否存在
        if (File::exists($form_storage_path)) {
            // 检测文件状态
            self::check($to_storage_name, $to_storage_disk, $force_merge);
            // 判断文件是否存在
            if (!File::exists($to_storage_path)) {
                // 移动文件
                File::move($form_storage_path, $to_storage_path);
            }
        }
        // 判断新文件是否存在
        return File::exists($to_storage_path);
    }

    /**
     * 移除文件
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-13 14:56:01
     * @param string $storage_name 文件路径
     * @param string $storage_disk 驱动
     * @return bool
     */
    public static function remove(string $storage_name, string $storage_disk = 'public'): bool
    {
        // 整理地址信息
        $storage_path = Storage::disk($storage_disk)->path($storage_name);
        // 判断文件是否存在
        if (File::exists($storage_path)) {
            // 删除源文件
            return File::delete($storage_path);
        }
        // 返回状态
        return false;
    }


}
