<?php

namespace App\Http\Middlewares\Abnermouke;

use Closure;
use Illuminate\Http\Request;

class BasicLaravelMiddleware
{

    /**
     * 扩展包基础中间件
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-12-18 15:04:02
     * @param Request $request
     * @param Closure $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next): mixed
    {
        // 记录请求时间
        $request->offsetSet('__LOGIC_REQUEST_LOG_TIME__', time());

        // TODO ：其他中间件操作


        return $next($request);
    }

}
