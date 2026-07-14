<?php
/**
 * Power by abnermouke/laravel.
 * User: Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
 * Company: Chongqing Yunni Network Technology Co., Ltd.
 */


use Illuminate\Support\Facades\Session;

if (!function_exists('current_auth')) {
    /**
     * 获取当前session授权信息
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-10 15:24:51
     * @param mixed $item
     * @param string $prefix
     * @return mixed
     * @throws Exception
     */
    function current_auth(mixed $item = false, string $prefix = 'your-project-alias:account'): mixed
    {
        // 获取session信息
        if (!$auth = Session::get(auth_name($prefix), false)) {
            // 返回失败
            return false;
        }
        // 整理信息
        return !empty($item) ? data_get($auth, $item, false) : $auth;
    }
}

if (!function_exists('set_current_auth')) {
    /**
     * 设置当前session认证信息
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-10 15:25:19
     * @param mixed $auth
     * @param string $prefix
     * @return mixed
     * @throws Exception
     */
    function set_current_auth(mixed $auth, string $prefix = 'your-project-alias:account'): mixed
    {
        // 设置session信息
        return Session::put(auth_name($prefix), $auth);
    }
}

if (!function_exists('auth_name')) {
    /**
     * 认证session名称
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-10 15:25:36
     * @param string $prefix
     * @return string
     */
    function auth_name(string $prefix = 'your-project-alias:account'): string
    {
        // 获取session授权名称
        return (!empty($prefix) ? $prefix : 'your-project-alias:account').'_auth_info';
    }
}

if (!function_exists('auth_remove')) {
    /**
     * 删除session认证信息
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 13:01:28
     * @param string $prefix
     * @param bool $clear_all
     * @return bool
     * @throws Exception
     */
    function auth_remove(string $prefix = 'your-project-alias:account', bool $clear_all = true): bool
    {
        // 删除当前缓存
        Session::forget(auth_name($prefix));
        // 判断是否删除全部
        $clear_all && Session::flush();
        // 返回成功
        return true;
    }
}
