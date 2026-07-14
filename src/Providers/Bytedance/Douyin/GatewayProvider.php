<?php

namespace Abnermouke\Laravel\Providers\Bytedance\Douyin;

use Abnermouke\Helpers\Assets\Arr;
use Abnermouke\Helpers\Libraries\CodeLibrary;
use Abnermouke\Helpers\Providers\ResponseProvider;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Response;

class GatewayProvider
{

    // 抖音配置
    private array $configs = [];

    private static $prodBaseUri = 'https://developer.toutiao.com/';
    private static $sandboxBaseUri = 'https://open-sandbox.douyin.com/';

    // 请求配置
    private array $httpConfigs = [
        'base_uri' => 'https://developer.toutiao.com/',
        'timeout' => 100000,
        'verify' => false
    ];

    /**
     * 创建抖音网关实例
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2026-04-24 10:58:20
     * @param array $configs
     * @return GatewayProvider
     */
    public static function generate(array $configs): GatewayProvider
    {
        // 返回当前实例
        return new GatewayProvider($configs);
    }

    /**
     * 构造函数
     * @param array $configs
     */
    public function __construct(array $configs)
    {
        // 设置配置地址
        config('app.env') !== 'production' && $this->httpConfigs['base_uri'] = self::$sandboxBaseUri;
        // 设置配置信息
        $this->configs = $configs;
    }

    /**
     * 发送POST请求并验证为JSON
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2026-04-24 11:53:29
     * @param string $url
     * @param array $params
     * @param array $verify
     * @return object
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    public function postJson(string $url, array $params = [], array $verify = ['field' => 'err_no', 'success' => 0]): object
    {
        // 尝试处理请求
        try {
            // 获取请求实例
            $client = new Client($this->httpConfigs);
            // 发起请求
            $response = $client->post($url, [
                'json' => $params
            ]);
            // 判断信息
            if ((int)$response->getStatusCode() !== 200) {
                // 抛出异常
                throw new \Exception('响应错误', $response->getStatusCode());
            }
            // 获取结果
            $results = json_decode($response->getBody()->getContents(), true);
            // 获取状态码
            if ((int)data_get($results, $verify['field'], -1) !== $verify['success']) {
                // 抛出异常
                throw new \Exception('响应错误信息', data_get($results, $verify['field'], -1));
            }
        } catch (\Exception $exception) {
            // 返回错误
            return ResponseProvider::make(CodeLibrary::CODE_LOGIC_ERROR, exception_logger_contents($exception, compact('url', 'params')));
        }
        // 返回成功
        return ResponseProvider::make(CodeLibrary::CODE_SUCCESS, data_get($results, 'data', $results), '请求成功', $results);
    }

}
