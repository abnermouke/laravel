<?php

namespace Abnermouke\Laravel\Libraries;

use Abnermouke\Helpers\Assets\File;
use Abnermouke\Helpers\Assets\Path;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;

/**
 * 图片处理藏类
 */
class PictureLibrary
{


    // 图片实例
    private mixed $image;

    // 源图片路径
    private string $source_path;

    /**
     * 创建图片处理类实例
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-13 15:28:38
     * @param $source_path
     * @return PictureLibrary
     */
    public static function make($source_path): PictureLibrary
    {
        return new PictureLibrary($source_path);
    }

    /**
     * 构造函数
     * @param $source_path
     */
    public function __construct($source_path)
    {
        // 生成图片实例
        $this->image = (new ImageManager())->make(($this->source_path = $source_path));
    }

    /**
     * 写入水印图片
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-13 15:29:20
     * @param string $picture 水印图片绝对地址
     * @param int $width 宽度
     * @param int $height 高度
     * @param int $x x坐标
     * @param int $y y坐标
     * @param string $position 写入位置
     * @return $this
     */
    public function drawl(string $picture, int $width = 100, int $height = 100, int $x = 0, int $y = 0, string $position = 'top-left'): static
    {
        // 整理水印图片
        $watermark = (new ImageManager())->make($picture)->resize($width, $height);
        // 设置图片
        $this->image->insert($watermark, $position, $x, $y);
        // 释放内存
        unset($watermark);
        // 返回当前实例
        return $this;
    }

    /**
     * 写入文字水印
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-13 15:31:35
     * @param string $string 文字内容
     * @param int $x x轴坐标
     * @param int $y y轴坐标
     * @param int $font_size 文字大小
     * @param string $color 颜色
     * @param string $align_position 水平位置
     * @param string $valign_position 垂直位置
     * @param string $ttf 字体文件绝对路径
     * @return $this
     */
    public function text(string $string, int $x = 0, int $y = 0, int $font_size = 20, string $color = '#000000', string $align_position = 'left', string $valign_position = 'top', string $ttf = ''): static
    {
        // 初始化字体文件
        $ttf = $ttf ?: Path::vendor('abnermouke/laravel/data/AlibabaPuHuiTi.ttf');
        // 设置文字水印
        $this->image->text($string, $x, $y, function ($font) use ($font_size, $color, $ttf, $align_position, $valign_position) {
            // 设置文字属性
            $font->file($ttf);
            $font->size($font_size);
            $font->color($color);
            $font->align($align_position);
            $font->valign($valign_position);
        });
        // 返回当前实例
        return $this;
    }

    /**
     * 裁剪为正方形（常用于自动拆剪商品详情图）
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-13 15:32:51
     * @param string $prefix
     * @param int $quality
     * @param mixed|null $format
     * @return array
     */
    public function squares(string $prefix = 'square-', int $quality = 100, mixed $format = null): array
    {
        // 整理文件集合
        $file_paths = [];
        // 获取图片实例
        $img = $this->image;
        // 获取源文件地址
        $source_path = $this->source_path;
        // 根据宽高获取指定截取张数
        $numbers = (int)ceil($img->height()/$img->width());
        // 获取文件信息
        $path_info = pathinfo($source_path);
        // 循环处理图片信息
        for ($i = 0; $i < $numbers; $i++) {
            // 整理新文件地址
            $new_path = $path_info['dirname'].DIRECTORY_SEPARATOR.$prefix.$i.'_'.$path_info['basename'];
            // 复制文件
            File::copy($source_path, $new_path);
            // 实例换图片处理
            $handler = (new ImageManager())->make($new_path);
            // 整理默认参数
            $width = $height = $img->width();
            $x = 0;
            $y = $i > 0 ? (($i * $height)) : 0;
            // 判断高度是否充足
            if ($img->height() < (($i+1) * $height)) {
                // 设置y轴
                $y = ($i * $height);
                // 设置截取高度
                $height = $img->height() - ($i * $height);
            }
            // 裁剪图片
            $handler->crop($width, $height, $x, $y)->save($new_path, $quality, $format);
            // 释放内存
            unset($handler);
            // 设置新文件地址
            $file_paths[] = $new_path;
        }
        // 返回集合
        return $file_paths;
    }


    /**
     * 保存图片文件
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-13 15:33:35
     * @param string $file_path
     * @param int $quality
     * @param mixed|null $format
     * @return mixed
     */
    public function save(string $file_path, int $quality = 100, mixed $format = null): mixed
    {
        // 存入文件
        $this->image->save($file_path, $quality, $format);
        // 释放内存
        $this->image = null;
        // 返回成功
        return $file_path;
    }


}
