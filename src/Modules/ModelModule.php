<?php

namespace Abnermouke\Laravel\Modules;

use Illuminate\Database\Eloquent\Model;

/**
 * 基础模型服务模块
 */
class ModelModule extends  Model
{

    // Laravel builder basic model ignore fields
    protected $guarded = [];

    // Laravel builder basic model automatic update timestamp
    public $timestamps = false;

    // Laravel builder basic model order sort [filed]
    public const FIELD_ORDER_BY = 'field()';
    // Laravel builder basic model order sort [random]
    public const RANDOM_ORDER_BY = 'random_order()';
    // Laravel builder basic model order sort [custom raw]
    public const RAW_ORDER_BY = 'raw()';

    // Laravel builder basic model status [enabled]
    public const STATUS_ENABLED = 1;
    // Laravel builder basic model status [disabled]
    public const STATUS_DISABLED = 2;
    // Laravel builder basic model status [verify]
    public const STATUS_VERIFYING = 3;
    // Laravel builder basic model status [verify failed]
    public const STATUS_VERIFY_FAILED = 4;
    // Laravel builder basic model status [deleted]
    public const STATUS_DELETED = 5;

    // Laravel builder basic model switch [on]
    public const SWITCH_ON = 1;
    // Laravel builder basic model switch [off]
    public const SWITCH_OFF = 2;

}
