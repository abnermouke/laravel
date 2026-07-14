<?php

namespace Abnermouke\Laravel\Modules;

use Illuminate\Support\Facades\Cache;
use Psr\SimpleCache\InvalidArgumentException;

/**
 * 基础缓存模块
 */
class CacheModule
{

    // 缓存名称
    protected string $cache_name;

    // 过期时间
    protected int $expire_seconds;

    // 缓存内容
    protected array $cache = [];

    // 储存驱动
    protected string $driver = 'file';

    // 环境变量
    protected string $env = 'dev';

    // 语言
    protected string $locale = 'zh-CN';

    /**
     * 构造函数
     * @param string $name
     * @param int $expire_seconds
     * @param string $driver
     * @param string $env
     * @param string $locale
     * @throws InvalidArgumentException
     */
    public function __construct(string $name, int $expire_seconds = 0, string $driver = '', string $env = '', string $locale = '')
    {
        // 初始化环境变量
        $this->env = $env ?: config('app.env');
        // 初始化语言
        $this->locale = $locale ?: config('app.locale');
        // 初始化缓存名称
        $this->cache_name = implode(':', [config('app.name'), $this->env, $this->locale, $name]);
        // 初始化过期时间
        $this->expire_seconds = $expire_seconds;
        // 初始化储存驱动
        $this->driver = $driver ?: config('cache.default');
        // 读取缓存
        $this->read();
    }

    /**
     * 写入缓存
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 16:34:12
     * @param array $data
     * @return bool
     */
    public function write(array $data): bool
    {
        // 写入数据
        return $this->expire_seconds > 0 ? Cache::store($this->driver)->put($this->cache_name, $data, $this->expire_seconds) : Cache::store($this->driver)->forever($this->cache_name, $data);
    }

    /**
     * 清除当前缓存
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 16:35:44
     * @return bool
     */
    public function clear(): bool
    {
        // 清除缓存
        return Cache::store($this->driver)->forget($this->cache_name);
    }

    /**
     * 获取缓存数据
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 16:37:47
     * @param string $index
     * @param mixed $default
     * @return mixed
     * @throws InvalidArgumentException
     */
    public function get(string $index = '', mixed $default = false): mixed
    {
        // 读取缓存
        if (!$this->read()) {
            // 返回默认数据
            return $default;
        }
        // 获取缓存数据
        return $index ? data_get($this->cache, $index, $default) : $this->cache;
    }

    /**
     * 读取缓存数据
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 16:30:06
     * @return array|mixed
     * @throws InvalidArgumentException
     */
    protected function read(): mixed
    {
        // 初始化缓存信息
        $this->cache = Cache::store($this->driver)->get($this->cache_name, []);
        // 返回默认缓存信息
        return $this->cache;
    }

}
