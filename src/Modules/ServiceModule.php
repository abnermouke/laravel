<?php

namespace Abnermouke\Laravel\Modules;

use Abnermouke\Helpers\Libraries\CodeLibrary;
use Abnermouke\Helpers\Providers\ResponseProvider;

/**
 * 基础逻辑服务模块
 */
class ServiceModule
{

    /**
     * 响应数据
     * @var object
     */
    private object $response;

    /**
     * 构造函数
     */
    public function __construct()
    {
        // 生成默认响应
        $this->response = ResponseProvider::make(CodeLibrary::CODE_LOGIC_ERROR, [], 'LOGIC ERROR');
    }

    /**
     * 创建当前实例（静态创建）
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2026-09-14 00:31:28
     * @return static
     */
    public static function create(): static
    {
        // 创建当前实例
        return app(static::class);
    }

    /**
     * 获取响应结果
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 13:24:30
     * @param array $mergeData
     * @param mixed $default
     * @return mixed
     */
    public function getResult(array $mergeData = [], mixed $default = []): mixed
    {
        // 获取响应结果
        return $this->response->data ? ($mergeData ? array_merge($mergeData, $this->response->data) : $this->response->data) : $default;
    }

    /**
     * 获取响应内容
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 13:24:51
     * @return object
     */
    public function getResponse(): object
    {
        // 获取响应内容
        return $this->response;
    }

    /**
     * 返回响应状态
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 13:24:57
     * @return bool
     */
    public function getState(): bool
    {
        // 返回响应状态
        return $this->response->state;
    }

    /**
     * 返回响应提示
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 13:25:02
     * @return string
     */
    public function getMessage(): string
    {
        // 返回响应提示
        return $this->response->message;
    }

    /**
     * 返回响应编码
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 13:25:08
     * @return int
     */
    public function getCode(): int
    {
        // 返回响应编码
        return $this->response->code;
    }

    /**
     * 返回响应额外参数
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 13:25:16
     * @return array
     */
    public function getExtras(): array
    {
        // 返回响应额外参数
        return $this->response->extras;
    }

    /**
     * 生成成功响应
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 13:25:21
     * @param mixed $result
     * @param array $extras
     * @param string $message
     * @return bool
     */
    protected function success(mixed $result = [], array $extras = [], string $message = '处理成功'): bool
    {
        // 生成响应
        $this->response = ResponseProvider::make(CodeLibrary::CODE_SUCCESS, $result, $message, $extras);
        // 返回结果
        return true;
    }

    /**
     * 生成失败响应
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 13:25:32
     * @param int $code
     * @param string $message
     * @param array $data
     * @param array $extras
     * @return bool
     */
    protected function fail(int $code = CodeLibrary::CODE_ERROR, string $message = '', array $data = [], array $extras = []): bool
    {
        // 生成响应
        $this->response = ResponseProvider::make($code, $data, $message, $extras);
        // 返回结果
        return false;
    }


}
