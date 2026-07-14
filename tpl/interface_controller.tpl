<?php
/**
 * Power by abnermouke/laravel.
 * User: {__AUTHOR__} <{__AUTHOR_CONTACT_EMAIL}>
 * Originate in {__ORIGINATE__}
 * Date: {__DATE__}
 * Time: {__TIME__}
*/

namespace App\Interfaces{__DICTIONARY__}\Controllers;

use App\Interfaces{__DICTIONARY__}\Services\{__LOWER_CASE_NAME__}InterfaceService;
use Illuminate\Http\Request;
use Abnermouke\Laravel\Modules\ControllerModule;
use Illuminate\Http\JsonResponse;
use Exception;

/**
 * {__DATA_NAME__}基础控制器
 * Class {__LOWER_CASE_NAME__}Controller
 * @package App\Interfaces{__DICTIONARY__}\Controllers
 */
class {__LOWER_CASE_NAME__}Controller extends ControllerModule
{

    /**
     * 获取{__DATA_NAME__}页面信息
     * @Author {__AUTHOR__} <{__AUTHOR_CONTACT_EMAIL}>
     * @Originate in {__ORIGINATE__}
     * @Time {__DATE__} {__TIME__}
     * @param Request $request
     * @param {__LOWER_CASE_NAME__}InterfaceService $service
     * @return JsonResponse
     * @throws Exception
    */
    public function information(Request $request, {__LOWER_CASE_NAME__}InterfaceService $service): JsonResponse
    {
        // 获取{__DATA_NAME__}页面信息
        $service->information($request);
        // 响应接口
        return responseService($service);
    }

}
