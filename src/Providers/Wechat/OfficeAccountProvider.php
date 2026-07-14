<?php

namespace Abnermouke\Laravel\Providers\Wechat;

use Abnermouke\Helpers\Libraries\CodeLibrary;
use Abnermouke\Helpers\Libraries\LoggerLibrary;
use Abnermouke\Helpers\Providers\ResponseProvider;
use EasyWeChat\OfficialAccount\Application;
use Ramsey\Uuid\Uuid;

/**
 * 微信公众号服务提供者
 */
class OfficeAccountProvider
{

    // 微信公众号配置
    private array $configs = [
        'app_id'  => '',
        'secret'  => '',
        'token'   => '',
        'aes_key' => '',
        'templates' => []
    ];

    /**
     * 构造函数
     * @param array $configs
     */
    public function __construct(array $configs = [])
    {
        // 设置配置信息
        $this->configs = $configs ?: config('project.3rd_passports.tencent.wechat.official_account');
    }

    /**
     * 发送公众号模版消息
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2026-04-18 17:25:41
     * @param string $uuid 消息ID（每次唯一）
     * @param string $open_id 接收用户OPENID
     * @param array $data 发送信息（根据模版消息需要的参数传输）
     * @param string $alias 模版标识
     * @param array $extras 额外参数
     * @return object
     */
    public function sendTemplate(string $uuid, string $open_id, array $data, string $alias, array $extras = []): object
    {
        // 发起请求
        $response = GatewayProvider::generate(new Application($this->configs))->post('/cgi-bin/message/template/send', ($data = array_merge([
            'touser' => $open_id,
            'template_id' => data_get($this->configs, ('templates.'.$alias), ''),
            'client_msg_id' => $uuid ?: Uuid::uuid4()->toString(),
            'data' => $data
        ], $extras)));
        // 判断信息
        if (!$response->state) {
            // 记录日志
            LoggerLibrary::record('wechat:officeAccount:sendTemplate:failed', $response->data);
            // 返回失败
            return ResponseProvider::make($response->code, $response->data, '发送失败', $response->extras);
        }
        // 返回成功
        return ResponseProvider::make(CodeLibrary::CODE_SUCCESS, $response->data->toArray(), '发送成功', $response->extras);
    }

    /**
     * 获取公众号网页授权链接
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2026-04-18 17:28:59
     * @param string $redirect_uri 回调链接
     * @param array $scopes 作用域 snsapi_userinfo ｜ snsapi_base
     * @return object
     * @throws \EasyWeChat\Kernel\Exceptions\InvalidArgumentException
     */
    public function authorize(string $redirect_uri, array $scopes = ['snsapi_userinfo']): object
    {
        // 生成授权链接
        $url = (new Application($this->configs))->getOAuth()->scopes($scopes)->redirect($redirect_uri);
        // 返回授权链接
        return ResponseProvider::make(CodeLibrary::CODE_SUCCESS, ['url' => $url], '生成授权链接成功');
    }

    /**
     * 获取用户授权信息
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2026-04-18 17:32:05
     * @param string $code 授权编码
     * @return object
     */
    public function authorizeUserInfo(string $code): object
    {
        // 尝试处理
        try {
            // 获取用户信息
            $userInfo = (new Application($this->configs))->getOAuth()->userFromCode($code);
        } catch (\Exception $exception) {
            // 记录日志
            LoggerLibrary::record('wechat:officeAccount:authorizeUserInfo:failed', ($exception = exception_logger_contents($exception, compact('code'))));
            // 返回失败
            return ResponseProvider::make(CodeLibrary::CODE_LOGIC_ERROR, $exception, '获取用户信息失败');
        }
        // 返回成功
        return ResponseProvider::make(CodeLibrary::CODE_SUCCESS, [
            'open_id' => $user_info->getId(),
            'nickname' => $user_info->getNickname(),
            'avatar' => $user_info->getAvatar(),
            'email' => $user_info->getEmail(),
            'row' => $user_info->getRaw(),
        ], '获取用户信息成功');
    }



}
