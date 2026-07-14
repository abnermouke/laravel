<?php

namespace Abnermouke\Laravel\Middlewares;

use Closure;
use Illuminate\Http\Request;

class AbnermoukeLaravelMiddleware
{


    /**
     * 扩展包基础中间件
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-13 14:52:11
     * @param $request
     * @param Closure $next
     * @return mixed
     */
    public function handle($request, Closure $next): mixed
    {
        // 记录请求时间
        $request->offsetSet('__LOGIC_REQUEST_LOG_TIME__', time());

        // TODO ：其他中间件操作


        return $next($request);
    }

}
