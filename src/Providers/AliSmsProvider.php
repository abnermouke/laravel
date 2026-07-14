<?php

namespace Abnermouke\Laravel\Providers;

use Abnermouke\Helpers\Assets\Path;
use Abnermouke\Helpers\Libraries\BasicLibrary;
use Overtrue\EasySms\EasySms;
use Overtrue\EasySms\Exceptions\NoGatewayAvailableException;
use Overtrue\EasySms\Strategies\OrderStrategy;
use Exception;

/**
 * Ali短信服务提供者
 */
class AliSmsProvider
{

    /**
     * 配置信息
     * @var array
     */
    private array $configs;

    /**
     * 创建服务提供者实例
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-17 16:14:49
     * @param string $access_key_id
     * @param string $access_key_secret
     * @param string $sign_name
     * @return static
     */
    public static function make(string $access_key_id, string $access_key_secret, string $sign_name): static
    {
        // 实例化服务提供者
        return new AliSmsProvider(compact('access_key_id', 'access_key_secret', 'sign_name'));
    }

    /**
     * 创建服务提供者实例（根据配置一键生成）
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-17 16:15:09
     * @param array $configs
     * @return static
     */
    public static function makeByConfigs(array $configs): static
    {
        // 实例化服务提供者
        return new AliSmsProvider($configs);
    }

    /**
     * 构造函数
     * @param array $configs
     */
    public function __construct(array $configs)
    {
        // 设置配置信息
        $this->configs = [
            'timeout' => 5.0,
            'default' => [
                'strategy' => OrderStrategy::class,
                'gateways' => ['aliyun']
            ],
            'gateways' => [
                'errlog' => Path::logger().DIRECTORY_SEPARATOR.'easy-sms'.DIRECTORY_SEPARATOR.BasicLibrary::formatDatetime(time(), 'Y-m-d').'.log',
                'aliyun' => $configs
            ],
        ];
    }

    /**
     *
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-17 16:18:40
     * @param $mobile
     * @param $data
     * @param $template
     * @param $content
     * @return bool
     */
    public function send($mobile, $data, $template, $content)
    {
        // 整理参数
        $params = [
            'content' => $content,
            'template' => $template,
            'data' => $data
        ];
        // 实例化处理实例
        $handler = new EasySms($this->configs);
        // 尝试发送短信
        try {
            // 发送短信
            if (!$handler->send($mobile, $params)) {
                // 返回失败
                return false;
            }
        } catch (NoGatewayAvailableException $exception) {
            // 返回失败
            return false;
        } catch (Exception $exception) {
            // 返回失败
            return false;
        }
        // 返回成功
        return true;
    }

}
