<?php

namespace Abnermouke\Laravel\Providers\Wechat;

use Abnermouke\Helpers\Libraries\CodeLibrary;
use Abnermouke\Helpers\Providers\ResponseProvider;
use EasyWeChat\MiniApp\Application as MiniAppApplication;
use EasyWeChat\OfficialAccount\Application as OfficeAccountApplication;

/**
 * 微信网关服务提供者
 */
class GatewayProvider
{
    /**
     * 应用程序
     * @var MiniAppApplication|OfficeAccountApplication
     */
    private mixed $application;

    /**
     * 创建网关实例
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2026-04-18 17:12:25
     * @param MiniAppApplication|OfficeAccountApplication $application
     * @return GatewayProvider
     */
    public static function generate(MiniAppApplication|OfficeAccountApplication $application): GatewayProvider
    {
        // 返回当前实例
        return new GatewayProvider($application);
    }

    /**
     * 构造函数
     * @param MiniAppApplication|OfficeAccountApplication $application
     */
    public function __construct(MiniAppApplication|OfficeAccountApplication $application)
    {
        // 设置应用程序
        $this->application = $application;
    }

    /**
     * POST请求
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2026-04-18 17:17:23
     * @param string $url
     * @param array $pamras
     * @return object
     */
    public function post(string $url, array $pamras): object
    {
        // 尝试处理请求
        try {
            // 获取请求实例
            $client = $this->application->getClient();
            // 发起请求
            $response = $client->postJson($url, $pamras)->throw(false);
            // 判断信息
            if ($response->isFailed()) {
                // 抛出异常
                throw new \Exception($response->getContent());
            }
        } catch (\Exception $exception) {
            // 返回错误
            return ResponseProvider::make(CodeLibrary::CODE_LOGIC_ERROR, exception_logger_contents($exception, compact('url', 'pamras')));
        }
        // 返回成功
        return ResponseProvider::make(CodeLibrary::CODE_SUCCESS, $response, '请求成功');
    }

}
