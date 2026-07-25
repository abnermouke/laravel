<?php
/**
 * Power by abnermouke/laravel.
 * User: Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
 * Company: Chongqing Yunni Network Technology Co., Ltd.
 */

use Abnermouke\Laravel\Modules\ServiceModule;
use Abnermouke\Helpers\Libraries\CodeLibrary;
use Illuminate\Http\JsonResponse;


if (!function_exists('responseService')) {
    /**
     * 响应逻辑服务结果
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 13:28:36
     * @param ServiceModule $service
     * @param string $format
     * @param string $callback
     * @return JsonResponse
     * @throws Exception
     */
    function responseService(ServiceModule $service, string $format = 'json', string $callback = ''): JsonResponse
    {
        // 判断信息
        if ($service->getState()) {
            // 响应成功
            return responseSuccess($service->getResult(), $service->getMessage(), $service->getExtras(), $format, $callback);
        }
        // 响应失败
        return responseError($service->getCode(), $service->getResult(), $service->getMessage(), $service->getExtras(), $format, $callback);
    }
}

if (!function_exists('responseError')) {
    /**
     * 响应失败
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 13:30:00
     * @param int $code 响应编码
     * @param array $data 响应数据
     * @param string $msg 提示信息
     * @param array $extras 额外参数
     * @param string $format 返回类型
     * @param string $callback 回调参数
     * @return JsonResponse
     * @throws Exception
     */
    function responseError(int $code, array $data = [], string $msg = '', array $extras = [], string $format = 'json', string  $callback = ''): JsonResponse
    {
        // 判断提示信息
        if (empty($msg)) {
            // 根据状态码获取提示信息
            $msg = '[ERROR:'.$code.']';
        }
        // 判断是否存在验证错误
        if (data_get($extras, 'validations', false)) {
            // 设置错误
            $code = CodeLibrary::VALIDATE_FAILED;
        }
        // 响应返回信息
        return responseReturn($code, $msg, $data, $extras, $format, $callback);
    }
}

if (!function_exists('responseSuccess')) {
    /**
     * 响应成功
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 13:31:55
     * @param array $data 响应数据
     * @param string $msg 提示信息
     * @param array $extras 额外参数
     * @param string $format 返回类型
     * @param string $callback 回调参数
     * @return JsonResponse
     * @throws Exception
     */
    function responseSuccess(mixed $data = [], string $msg = '', array $extras = [], string $format = 'json', string $callback = ''): JsonResponse
    {
        // 响应返回信息
        return responseReturn(CodeLibrary::CODE_SUCCESS, $msg, $data, $extras, $format, $callback);
    }
}

if (!function_exists('responseReturn')) {
    /**
     * 返回响应
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 13:34:33
     * @param int $code 响应编码
     * @param string $msg 提示信息
     * @param mixed $data 响应结果
     * @param array $extras 额外参数
     * @param string $format 返回类型
     * @param string $callback 回调参数
     * @return JsonResponse
     */
    function responseReturn(int $code, string $msg, mixed $data, array $extras = [], string $format = 'json', string $callback = ''): JsonResponse
    {
        // 默认处理状态
        $state = $code === CodeLibrary::CODE_SUCCESS;
        // 添加国际化设置
        $locale = config('app.locale');
        // 设置执行数据
        $consuming = (millisecond() - (int)request()->attributes->get('__LOGIC_REQUEST_LOG_TIME__', millisecond())).'ms';
        // 整理基础返回数据
        $result = compact('state', 'code', 'msg', 'data', 'extras', 'locale', 'consuming');
        // 返回响应结果
        return match ($format) {
            'jsonp' => response()->jsonp($callback, $result),
            default => response()->json($result),
        };
    }
}
