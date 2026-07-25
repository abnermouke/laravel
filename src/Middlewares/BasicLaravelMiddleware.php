<?php

namespace App\Http\Middleware\Abnermouke;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * 基础Laravel中间件
 */
class BasicLaravelMiddleware
{

    /**
     * 扩展包基础中间件
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-12-18 15:04:02
     * @param Request $request
     * @param Closure $next
     * @return Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 记录请求时间
        $request->attributes->set('__LOGIC_REQUEST_LOG_TIME__', millisecond());

        // TODO ：其他中间件操作

        return $next($request);
    }

}
