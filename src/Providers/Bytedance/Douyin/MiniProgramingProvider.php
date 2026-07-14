<?php

namespace Abnermouke\Laravel\Providers\Bytedance\Douyin;

use Abnermouke\Helpers\Assets\Arr;
use Abnermouke\Helpers\Libraries\CodeLibrary;
use Abnermouke\Helpers\Libraries\LoggerLibrary;
use Abnermouke\Helpers\Providers\ResponseProvider;

/**
 * 抖音小程序服务提供者
 */
class MiniProgramingProvider
{

    // 配置信息
    private array $configs = [];

    /**
     * 构造函数
     * @param array $configs
     */
    public function __construct(array $configs = [])
    {
        // 设置配置信息
        $this->configs = $configs ?: config('project.3rd_passports.bytedance.douyin.mini_program');
    }

    /**
     * 获取SESSION信息
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2026-04-24 11:55:17
     * @param string $code
     * @return object
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    public function codeToSession(string $code): object
    {
        // 发起请求
        $response = GatewayProvider::generate($this->configs)->postJson('/api/apps/v2/jscode2session', array_merge(Arr::only($this->configs, ['appid', 'secret']), compact('code')));
        // 判断信息
        if (!$response->state) {
            // 记录日志
            LoggerLibrary::record('bytedance:douyin:miniPrograming:codeToSession:failed', $response->data);
            // 返回失败
            return ResponseProvider::make($response->code, $response->data, '获取SESSION失败', $response->extras);
        }
        // 返回请求结果
        return ResponseProvider::make(CodeLibrary::CODE_SUCCESS, $response->data, '获取SESSION成功', $response->extras);
    }

    /**
     * 解密数据
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2026-04-28 15:25:08
     * @param string $sessionKey
     * @param array $encryptData
     * @return object
     */
    public function decryptData(string $sessionKey, array $encryptData): object
    {
        // 设置信息
        $decrypted = openssl_decrypt(
            base64_decode(data_get($encryptData, 'encryptedData')),
            'AES-128-CBC',
            base64_decode($sessionKey),
            OPENSSL_RAW_DATA,
            base64_decode(data_get($encryptData, 'iv'))
        );
        // 判断信息
        if (!$decrypted) {
            // 记录日志
            LoggerLibrary::record('bytedance:douyin:miniPrograming:decryptData:failed', $response->data);
            // 返回失败
            return ResponseProvider::make(CodeLibrary::VALIDATE_FAILED, compact('decrypted', 'sessionKey', 'encryptData'), '解密失败');
        }
        // 返回结果
        return ResponseProvider::make(CodeLibrary::CODE_SUCCESS, json_decode($decrypted, true), '解密成功', compact('sessionKey', 'encryptData', 'decrypted'));
    }

}
