<?php

namespace Abnermouke\Laravel\Providers\Wechat;

use Abnermouke\Helpers\Libraries\CodeLibrary;
use Abnermouke\Helpers\Libraries\LoggerLibrary;
use Abnermouke\Helpers\Providers\ResponseProvider;
use EasyWeChat\MiniApp\Application;

/**
 * 微信小程序服务提供者
 */
class MiniProgramingProvider
{

    // 微信小程序配置信息
    private array $configs = [
        'app_id' => '',
        'secret' => '',
        'token' => '',
        'aes_key' => ''
    ];

    /**
     * 构造函数
     * @param array $configs
     */
    public function __construct(array $configs = [])
    {
        // 设置配置信息
        $this->configs = $configs ?: config('project.3rd_passports.tencent.wechat.mini_program');
    }

    /**
     * 获取session信息
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2026-04-18 17:39:08
     * @param string $code 授权编码
     * @return object
     */
    public function codeToSession(string $code): object
    {
        // 尝试处理
        try {
            // 获取session
            $session = (new Application($this->configs))->getUtils()->codeToSession($code);
            // 记录日志
            LoggerLibrary::record('wechat:miniPrograming:codeToSession:alerts', compact('code', 'session'));
        } catch (\Exception $exception) {
            // 记录日志
            LoggerLibrary::record('wechat:miniPrograming:codeToSession:failed', ($exception = exception_logger_contents($exception, compact('code'))));
            // 返回失败
            return ResponseProvider::make(CodeLibrary::CODE_LOGIC_ERROR, $exception, '获取SESSION失败');
        }
        // 返回成功
        return ResponseProvider::make(CodeLibrary::CODE_SUCCESS, compact('session'), '获取SESSION成功');
    }

    /**
     * 获取手机号码
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2026-04-18 17:42:15
     * @param string $code
     * @return object
     */
    public function getPhoneNumber(string $code): object
    {
        // 发起请求
        $response = GatewayProvider::generate((new Application($this->configs)))->post('/wxa/business/getuserphonenumber', compact('code'));
        // 判断信息
        if (!$response->state) {
            // 记录日志
            LoggerLibrary::record('wechat:miniPrograming:getPhoneNumber:failed', $response->data);
            // 返回失败
            return ResponseProvider::make($response->code, $response->data, '手机号码获取失败', $response->extras);
        }
        // 获取结果集合
        $results = json_decode($response->data->getContent(), true);
        // 记录日志
        LoggerLibrary::record('wechat:miniPrograming:getPhoneNumber:alerts', compact('code', 'results'));
        // 返回成功
        return ResponseProvider::make(CodeLibrary::CODE_SUCCESS, $results, '手机号码获取成功', $response->extras);
    }
}
