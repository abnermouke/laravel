<?php

namespace Abnermouke\Laravel\Modules;

use Abnermouke\Helpers\Assets\Arr;
use Abnermouke\Helpers\Assets\Str;
use Abnermouke\Helpers\Libraries\BasicLibrary;
use Exception;
use Illuminate\Support\Facades\DB;
use Ramsey\Uuid\Uuid;
use Throwable;

/**
 * 基础数据仓库模块
 */
class RepositoryModule
{

    // 默认模型
    protected mixed $default_model;

    // 当前模型
    protected mixed $model;

    // 当前表链接
    protected mixed $connection;

    // 当前表名
    protected string $table_name;

    // 是否开启调试
    protected bool $debug = false;

    // 是否自动更新时间戳
    protected bool $auto_timestamp = true;


    /**
     * 构造函数
     * @param mixed $model
     * @param mixed|null $connection
     */
    public function __construct(mixed $model, mixed $connection = null)
    {
        // 设置模型
        $this->default_model = $model;
        // 设置表名
        $this->table_name = $this->default_model::TABLE_NAME;
        // 设置自动更新时间戳
        $this->auto_timestamp = $this->default_model::AUTO_TIMESTAMP;
        // 设置默认表链接
        $this->setConnection($connection);
    }

    /**
     * 设置表链接
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 13:54:40
     * @param mixed|null $connection
     * @return $this
     */
    public function setConnection(mixed $connection = null): static
    {
        // 设置表链接
        $this->connection = $connection;
        // 设置模型
        $this->model = $this->default_model::on($this->connection);
        // 返回当前实例
        return $this;
    }

    /**
     * 充值模型
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 14:52:52
     * @return mixed
     */
    public function model(): mixed
    {
        // 重新设置模型
        $this->setConnection($this->connection);
        // 返回模型对象
        return $this->model;
    }

    /**
     * 设置开启调试
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 13:56:07
     * @param bool $debug
     * @return $this
     */
    public function setDebug(bool $debug = true): static
    {
        // 设置开启调试
        $this->debug = $debug;
        // 返回当前实例
        return $this;
    }

    /**
     * 执行自定义语句
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 13:57:14
     * @param string $sql SQL语句
     * @param mixed|null $connection 表链接
     * @return bool
     */
    public function sqlStatement(string $sql, mixed $connection = null): bool
    {
        // 执行自定义语句
        return DB::connection($connection)->statement($sql);
    }

    /**
     * 添加转义符
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 13:58:33
     * @param mixed $value 储存内容
     * @return mixed
     */
    private function addslashesValue(mixed $value): mixed
    {
        // 判断类型
        return (!empty($value) && is_string($value)) ? addslashes($value) : $value;
    }

    /**
     * 去除转义符
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 14:00:26
     * @param mixed $value
     * @return mixed
     */
    public function stripslashesValue(mixed $value): mixed
    {
        // 判断类型
        return (!empty($value) && is_string($value)) ? stripslashes($value) : $value;
    }

    /**
     * 反转义结果
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 14:01:34
     * @param mixed $values
     * @return mixed
     */
    private function stripslashesResult(mixed $values): mixed
    {
        // 判断数据
        if (!empty($values) && is_array($values)) {
            // 循环数据
            foreach ($values as $field => $value) {
                // 初始化数据
                $values[$field] = is_array($value) ? $this->stripslashesResult($value) : $this->stripslashesValue((is_null($value) ? '' : $this->checkJsonValue($value, true)));
            }
        } elseif (is_string($values)) {
            // 设置反转义
            $values = $this->stripslashesValue($values);
        }
        // 返回数据
        return $values;
    }

    /**
     * 检查JSON数据
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 14:02:26
     * @param mixed $value 数据库内容
     * @param bool $assoc json_decode第三个参数
     * @return array|mixed|string
     */
    private function checkJsonValue(mixed $value = '', bool $assoc = true): mixed
    {
        // 反json数据
        $data = json_decode($value, $assoc);
        // 判断是否为json字符串
        if (($data && is_object($data)) || (is_array($data) && !empty($data))) {
            // 返回反json数据
            return $data;
        }
        // 返回愿数据
        return $value;
    }

    /**
     * 设置入库数据（入库前置）
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 14:03:19
     * @param mixed $data
     * @return mixed
     */
    private function setData(mixed $data): mixed
    {
        // 循环数据
        foreach ($data as $field => $value)
        {
            // 初始化数据信息
            $data[$field] = !is_array($value) ? $this->addslashesValue((is_null($value) ? '' : $value)) : json_encode($value, JSON_UNESCAPED_UNICODE);
        }
        // 返回处理数据
        return $data;
    }

    /**
     * 设置查询字段
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 15:21:45
     * @param mixed $query
     * @param mixed $fields
     * @param bool $is_raw
     * @return array
     */
    private function setFields(mixed $query, mixed $fields = [], bool $is_raw = false): array
    {
        // 判断信息
        if (is_array($fields)) {
            // 设置信息
            $fields = $fields ?: ['*'];
        } else {
            // 设置查询
            $query = $query->selectRaw($fields);
            // 设置信息
            $fields = $is_raw ? ['*'] : [];
        }
        // 整理字段信息
        return [$query, $fields];
    }

    /**
     * 设置group分组规则
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 14:12:04
     * @param mixed $query
     * @param string $group
     * @return mixed
     */
    private function setGroup(mixed $query, string $group = ''): mixed
    {
        // 判断group规则
        if (!empty($group)) {
            // 设置group
            $query = $query->groupByRaw($group);
        }
        // 返回实例对象
        return $query;
    }

    /**
     * 设置表连接规则
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 14:20:57
     * @param mixed $query
     * @param array $joins
     * @return mixed
     */
    private function setJoins(mixed $query, array $joins = []): mixed
    {
        // 判断表链接相关信息
        if (empty($joins)) {
            // 返回请求实例
            return $query;
        }
        // 循环表链接信息
        foreach ($joins as $join) {
            // 整理规则
            list($join_rule, $join_table, $join_field, $join_condition, $join_match) = $join;
            // 判断处理方式
            $query = match (strtolower($join_rule)) {
                'left' => $query->leftJoin($join_table, $join_field, $join_condition, $join_match),
                'right' => $query->rightJoin($join_table, $join_field, $join_condition, $join_match),
                default => $query->join($join_table, $join_field, $join_condition, $join_match),
            };
            // 释放内存
            unset($join, $join_rule, $join_table, $join_condition, $join_field, $join_match);
        }
        // 返回请求实例
        return $query;
    }

    /**
     * 设置排序规则
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 14:23:15
     * @param mixed $query
     * @param array $orders
     * @return mixed
     */
    private function setOrders(mixed $query, array $orders = []): mixed
    {
        // 判断排序信息
        if (empty($orders)) {
            // 返回请求实例
            return $query->latest();
        }
        // 循环排序方式
        foreach ($orders as $field => $order) {
            // 判断信息
            if (is_array($order)) {
                // 整理规则
                $rule = Arr::first($order);
                $raw = Arr::last($order);
                // 根据规则处理
                switch ($rule) {
                    case ModelModule::RANDOM_ORDER_BY:
                        // 执行随机排序
                        $query = $query->inRandomOrder();
                        break;
                    case ModelModule::RAW_ORDER_BY:
                        // 执行自定义排序
                        $query = $query->orderByRaw($raw);
                        break;
                    case ModelModule::FIELD_ORDER_BY:
                        // 执行字段指定排序
                        $query = $query->orderByRaw('FIELD(`'.$field.'`, '.$raw.')');
                        break;
                }
            } else {
                // 执行指定排序
                $query = $query->orderBy($field, strtolower($order));
            }
        }
        // 返回请求实例
        return $query;
    }

    /**
     * 设置查询条件
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 14:48:36
     * @param mixed $query
     * @param array $conditions
     * @return mixed
     */
    private function setConditions(mixed $query, array $conditions = []): mixed
    {
        // 判断条件
        if (empty($conditions)) {
            // 返回请求实例
            return $query;
        }
        // 循环条件
        foreach ($conditions as $field => $condition) {
            // 出实话信息
            $rule = '=';
            $value = $condition;
            // 判断是否为复合条件
            if (is_array($condition)) {
                // 设置信息
                list($rule, $value) = $condition;
            }
            // 转义内容
            $value = $this->addslashesValue($value);
            // 根据规则处理
            switch (strtolower($rule)) {
                case 'raw':
                    // 初始化条件
                    $query = $query->whereRaw($field, $value);
                    break;
                case 'or':
                    // 初始化或者条件
                    $query = $query->orWhere($field, $value);
                    break;
                case 'or-not-between':
                    // 初始化orWhereNotBetween查询条件
                    $query = $query->orWhereNotBetween($field, $value);
                    break;
                case 'or-between':
                    // 初始化orWhereBetween查询条件
                    $query = $query->orWhereBetween($field, $value);
                    break;
                case 'or-in':
                    // 初始化orWhereIn查询条件
                    $query = $query->orWhereIn($field, $value);
                    break;
                case 'or-not-in':
                    // 初始化orWhereNotIn查询条件
                    $query = $query->orWhereNotIn($field, $value);
                    break;
                case 'or-null':
                    // 初始化orWhereNull查询条件
                    $query = $query->orWhereNull($field);
                    break;
                case 'or-not-null':
                    // 初始化orWhereNotNull查询条件
                    $query = $query->orWhereNotNull($field);
                    break;
                case 'column':
                    // 判断类型
                    if (is_string($value)) {
                        // 初始化whereColumn比较两个字段的值是否相等
                        $query = $query->whereColumn($field, $value);
                    } else {
                        // 初始化whereColumn比较两个字段的值
                        $query = $query->whereColumn($field, Arr::first($value), Arr::last($value));
                    }
                    break;
                case 'or-column':
                    if (is_string($value)) {
                        // 初始化whereColumn比较两个字段的值是否相等
                        $query = $query->orWhereColumn($field, $value);
                    } else {
                        // 初始化whereColumn比较两个字段的值
                        $query = $query->orWhereColumn($field, Arr::first($value), Arr::last($value));
                    }
                    break;
                case 'between':
                    // 初始化whereBetween查询条件
                    $query = $query->whereBetween($field, $value);
                    break;
                case 'not-between':
                    // 初始化whereNotBetween查询条件
                    $query = $query->whereNotBetween($field, $value);
                    break;
                case 'in':
                    // 初始化whereIn查询条件
                    $query = $query->whereIn($field, $value);
                    break;
                case 'not-in':
                    // 初始化whereNotIn查询条件
                    $query = $query->whereNotIn($field, $value);
                    break;
                case 'null':
                    // 初始化whereNull查询条件
                    $query = $query->whereNull($field);
                    break;
                case 'not-null':
                    // 初始化whereNotNull查询条件
                    $query = $query->whereNotNull($field);
                    break;
                case 'select-raw':
                    // 初始化selectRaw查询条件
                    $query = $query->selectRaw($value);
                    break;
                case 'date':
                    // 初始化whereDate查询条件
                    $query = $query->whereDate($field, $value);
                    break;
                case 'month':
                    // 初始化whereMonth查询条件
                    $query = $query->whereMonth($field, $value);
                    break;
                case 'day':
                    // 初始化whereDay查询条件
                    $query = $query->whereDay($field, $value);
                    break;
                case 'year':
                    // 初始化whereYear查询条件
                    $query = $query->whereYear($field, $value);
                    break;
                case 'time':
                    // 初始化whereTime查询条件
                    $query = $query->whereTime($field, '=', $value);
                    break;
                case 'columns':
                    // 初始化whereColumn查询条件
                    $query = $query->whereColumn($value);
                    break;
                case 'like':
                case 'not-like':
                    // 初始化查询字段信息
                    $fields = explode('|', $field);
                    // 整理字段信息
                    foreach ($fields as $k => $field) {
                        // 判断是否存在表名
                        $field = str_contains($field, '.') ? ("`".Arr::first(explode('.', $field))."`.`".Arr::last(explode('.', $field))."`") : "`".$field."`";
                        // 设置字段信息
                        $fields[$k] = "trim(replace(".$field.", ' ', ''))";
                    }
                    // 初始化whereRaw查询条件
                    $query = $query->whereRaw("concat(".implode(',', $fields).") ".str_replace('-', ' ', $rule)." trim(replace('".$value."', ' ', ''))");
                    break;
                case 'json':
                    // 初始化where(JSON 本特性仅支持 MySQL 5.7、PostgreSQL、SQL Server 2016 以及 SQLite 3.9.0)查询条件
                    $query = $query->where($field, $value);
                    break;
                case 'json-contains':
                    // 初始化whereJsonContains(JSON 本特性仅支持 MySQL 5.7、PostgreSQL、SQL Server 2016 以及 SQLite 3.9.0)查询条件
                    $query = $query->whereJsonContains($field, $value);
                    break;
                case 'json-length':
                    // 初始化whereJsonLength(JSON 本特性仅支持 MySQL 5.7、PostgreSQL、SQL Server 2016 以及 SQLite 3.9.0)查询条件
                    $query = $query->whereJsonLength($field, (int)($value));
                    break;
                case 'json-length-gt':
                    // 初始化whereJsonLength(JSON 本特性仅支持 MySQL 5.7、PostgreSQL、SQL Server 2016 以及 SQLite 3.9.0)查询条件
                    $query = $query->whereJsonLength($field, '>', (int)($value));
                    break;
                case 'json-length-egt':
                    // 初始化whereJsonLength(JSON 本特性仅支持 MySQL 5.7、PostgreSQL、SQL Server 2016 以及 SQLite 3.9.0)查询条件
                    $query = $query->whereJsonLength($field, '>=', (int)($value));
                    break;
                case 'json-length-lt':
                    // 初始化whereJsonLength(JSON 本特性仅支持 MySQL 5.7、PostgreSQL、SQL Server 2016 以及 SQLite 3.9.0)查询条件
                    $query = $query->whereJsonLength($field, '<', (int)($value));
                    break;
                case 'json-length-elt':
                    // 初始化whereJsonLength(JSON 本特性仅支持 MySQL 5.7、PostgreSQL、SQL Server 2016 以及 SQLite 3.9.0)查询条件
                    $query = $query->whereJsonLength($field, '<=', (int)($value));
                    break;
                case 'json-length-eq':
                    // 初始化whereJsonLength(JSON 本特性仅支持 MySQL 5.7、PostgreSQL、SQL Server 2016 以及 SQLite 3.9.0)查询条件
                    $query = $query->whereJsonLength($field, '=', (int)($value));
                    break;
                default:
                    // 初始化where查询条件
                    $query = $query->where($field, $rule, $value);
                    break;
            }
            // 释放内存
            unset($rule, $field, $value);
        }
        // 返回实例对象
        return $query;
    }

    /**
     * 设置结果集合
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 14:23:59
     * @param mixed $query_result
     * @return mixed
     */
    private function setResult(mixed $query_result): mixed
    {
        // 初始化返回数据
        $query_result = !empty($query_result) && is_object($query_result) ? json_decode($query_result, true) : $query_result;
        // 初始化返回数据
        return $this->stripslashesResult($query_result);
    }

    /**
     * 获取列表
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 15:18:34
     * @param array $conditions 查询条件
     * @param mixed $fields 查询字段
     * @param array $joins 关联表信息
     * @param array $orders 排序规则
     * @param string $group 分组信息
     * @param int $page 页码
     * @param int $page_size 每页条数
     * @return array
     */
    public function lists(array $conditions, mixed$fields = [], array $joins = [], array $orders = [], string $group = '', int $page = 1, int $page_size = 20): array
    {
        // 查询总数量
        $total_count = $this->count();
        // 查询匹配总数量
        $matched_count = $this->count($conditions, $joins, $group);
        // 查询列表
        $lists = $this->limit($conditions, $fields, $joins, $orders, $group, $page, $page_size);
        // 生成总页码
        $total_pages = (int)ceil($matched_count/$page_size);
        // 返回数据
        return compact('total_count', 'matched_count', 'lists', 'total_pages', 'page', 'page_size');
    }

    /**
     * 获取限制条数数据
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 15:16:55
     * @param array $conditions 查询条件
     * @param mixed $fields 查询字段
     * @param array $joins 关联表信息
     * @param array $orders 排序规则
     * @param string $group 分组信息
     * @param int $page 页码
     * @param int $page_size 每页条数
     * @return mixed
     */
    public function limit(array $conditions, mixed $fields = [], array $joins = [], array $orders = [], string $group = '', int $page = 1, int $page_size = 20): mixed
    {
        // 初始化请求
        $query = $this->setConditions($this->model(), $conditions);
        // 初始化表链接信息
        $query = $this->setJoins($query, $joins);
        // 初始化排序信息
        $query = $this->setOrders($query, $orders);
        // 初始化group
        $query = $this->setGroup($query, $group);
        // 初始化设置字段
        list($query, $fields) = $this->setFields($query, $fields);
        // 调试SQL
        $this->debug && $query->dd();
        // 获取全部信息
        return $this->setResult($query->offset(($page - 1) * $page_size)->limit($page_size)->get($fields));
    }

    /**
     * 单条数据查询
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 15:21:56
     * @param array $conditions
     * @param mixed $fields
     * @param array $orders
     * @return mixed
     */
    public function row(array $conditions = [], mixed $fields = [], array $orders = []): mixed
    {
        // 初始化请求
        $query = $this->setConditions($this->model(), $conditions);
        // 设置排序规则
        $query = $this->setOrders($query, $orders);
        // 初始化设置字段
        list($query, $fields) = $this->setFields($query, $fields, true);
        // 调试sql
        $this->debug && $query->dd();
        // 返回第一条相关信息
        return $this->setResult($query->first($fields));
    }

    /**
     * 获取某个字段信息
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 15:36:14
     * @param array $conditions
     * @param string $field
     * @return mixed
     */
    public function find(array $conditions, string $field, array $orders = []): mixed
    {
        // 初始化请求
        $query = $this->setConditions($this->model(), $conditions);
        // 设置排序规则
        $query = $this->setOrders($query, $orders);
        // 获取信息
        $data = $query->first([$field]);
        // 返回查询数据
        return $this->setResult(data_get($data, $field, false));
    }

    /**
     * 返回单独某字段的值集合
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 15:37:21
     * @param string $field
     * @param array $conditions
     * @return mixed
     */
    public function pluck(string $field, array $conditions = []): mixed
    {
        // 初始化请求
        $query = $this->setConditions($this->model(), $conditions);
        // 调试SQL
        $this->debug && $query->dd();
        // 继续查询
        return $this->setResult($query->pluck($field));
    }

    /**
     * 获取全部数据
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 15:38:14
     * @param array $conditions
     * @param mixed $fields
     * @param array $joins
     * @param array $orders
     * @param string $group
     * @return mixed
     */
    public function get(array $conditions, mixed $fields = [], array $joins = [], array $orders = [], string $group = ''): mixed
    {
        // 初始化请求
        $query = $this->setConditions($this->model(), $conditions);
        // 初始化表链接信息
        $query = $this->setJoins($query, $joins);
        // 初始化排序信息
        $query = $this->setOrders($query, $orders);
        // 初始化group
        $query = $this->setGroup($query, $group);
        // 初始化设置字段
        list($query, $fields) = $this->setFields($query, $fields);
        // 调试SQL
        $this->debug && $query->dd();
        // 获取全部信息
        return $this->setResult($query->get($fields));
    }

    /**
     * 创建数据并返回自增ID
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 15:41:46
     * @param array $data
     * @return mixed
     */
    public function insertGetId(array $data): mixed
    {
        // 整理信息
        $this->auto_timestamp && $data = array_merge(['created_at' => BasicLibrary::formatDateTime(), 'updated_at' => BasicLibrary::formatDateTime()], $data);
        // 设置信息
        $data = $this->setData($data);
        // 新增信息
        return $this->setResult($this->model->insertGetId($data));
    }

    /**
     * 批量创建数据
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 15:44:39
     * @param array $data
     * @return mixed
     * @throws Throwable
     */
    public function insertAll(array $data): mixed
    {
        // 开始事务处理
        DB::beginTransaction();
        // 尝试开始操作
        try {
            // 循环数据组
            foreach ($data as $group) {
                // 整理信息
                $this->auto_timestamp && $group = array_merge(['created_at' => BasicLibrary::formatDateTime(), 'updated_at' => BasicLibrary::formatDateTime()], $group);
                // 正常插入数据
                $this->insertGetId($group);
            }
            // 提交事务
            DB::commit();
        } catch (Exception $exception) {
            // 回滚事物
            DB::rollBack();
            // 返回失败
            return $this->setResult(false);
        }
        // 返回提交的数据
        return $this->setResult($data);
    }

    /**
     * 更新数据
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 15:45:36
     * @param array $conditions
     * @param array $data
     * @return mixed
     */
    public function update(array $conditions, array $data): mixed
    {
        // 整理信息
        $this->auto_timestamp && $data = array_merge(['updated_at' => BasicLibrary::formatDateTime()], $data);
        // 设置信息
        $data = $this->setData($data);
        // 初始化请求
        $query = $this->setConditions($this->model(), $conditions);
        // 继续查询
        return $this->setResult($query->update($data));
    }

    /**
     * 删除数据
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 15:46:00
     * @param array $conditions
     * @return mixed
     */
    public function delete(array $conditions): mixed
    {
        // 初始化请求
        $query = $this->setConditions($this->model(), $conditions);
        // 继续查询
        return $this->setResult($query->delete());
    }

    /**
     * 获取数量
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 14:53:43
     * @param array $conditions
     * @param array $joins
     * @param string $group
     * @return int
     */
    public function count(array $conditions = [], array $joins = [], string $group = ''): int
    {
        // 初始化请求
        $query = $this->setConditions($this->model(), $conditions);
        // 设置join条件
        $query = $this->setJoins($query, $joins);
        // 设置group条件
        $query = $this->setGroup($query, $group);
        // 继续查询
        return $this->setResult($query->count());
    }

    /**
     * 更新或创建数据
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 15:55:57
     * @param array $conditions
     * @param array $data
     * @return mixed
     */
    public function updateOrInsert(array $conditions, array $data): mixed
    {
        // 整理信息
        $this->auto_timestamp && $data = array_merge(['updated_at' => BasicLibrary::formatDateTime()], $data);
        // 查询条件
        if ($this->exists($conditions)) {
            // 设置信息
            $data = $this->setData($data);
            // 初始化请求
            $query = $this->setConditions($this->model(), $conditions);
            // 继续查询
            return $this->setResult($query->update($data));
        }
        // 整理信息
        $this->auto_timestamp && $data = array_merge(['created_at' => BasicLibrary::formatDateTime()], $data);
        // 设置信息
        $data = $this->setData($data);
        // 新增信息
        return $this->setResult($this->model->insertGetId($data));
    }

    /**
     * 自增字段数据
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 15:56:39
     * @param string $field
     * @param array $conditions
     * @param int $inc
     * @return mixed
     */
    public function increment(string $field, array $conditions = [], int $inc = 1): mixed
    {
        // 初始化请求
        $query = $this->setConditions($this->model(), $conditions);
        // 自增数据
        return $this->setResult($query->increment($field, $inc));
    }

    /**
     * 自减字段数据
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 15:57:10
     * @param string $field
     * @param array $conditions
     * @param int $dec
     * @return mixed
     */
    public function decrement(string $field, array $conditions = [], int $dec = 1): mixed
    {
        // 初始化请求
        $query = $this->setConditions($this->model(), $conditions);
        // 自增数据
        return $this->setResult($query->decrement($field, $dec));
    }

    /**
     * 获取某字段最大值
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 15:57:53
     * @param string $field
     * @param array $conditions
     * @return mixed
     */
    public function max(string $field, array $conditions = []): mixed
    {
        // 初始化请求
        $query = $this->setConditions($this->model(), $conditions);
        // 继续查询
        return $this->setResult($query->max($field));
    }

    /**
     * 获取某字段最小值
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 15:58:24
     * @param string $field
     * @param array $conditions
     * @return mixed
     */
    public function min(string $field, array $conditions = []): mixed
    {
        // 初始化请求
        $query = $this->setConditions($this->model(), $conditions);
        // 继续查询
        return $this->setResult($query->min($field));
    }

    /**
     * 获取某字段平均值
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 15:58:46
     * @param string $field
     * @param array $conditions
     * @return mixed
     */
    public function avg(string $field, array $conditions = []): mixed
    {
        // 初始化请求
        $query = $this->setConditions($this->model(), $conditions);
        // 继续查询
        return $this->setResult($query->avg($field));
    }

    /**
     * 获取某字段和
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 15:59:02
     * @param string $field
     * @param array $conditions
     * @return mixed
     */
    public function sum(string $field, array $conditions = []): mixed
    {
        // 初始化请求
        $query = $this->setConditions($this->model(), $conditions);
        // 继续查询
        return $this->setResult($query->sum($field));
    }


    /**
     * 判断查询条件对应的数据是否存在
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 15:52:25
     * @param array $conditions
     * @return bool
     */
    public function exists(array $conditions = []): bool
    {
        // 初始化请求
        $query = $this->setConditions($this->model(), $conditions);
        // 继续查询
        return $query->exists();
    }

    /**
     * 判断查询条件对应的数据是否不存在
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 15:53:03
     * @param array $conditions
     * @return bool
     */
    public function doesntExists(array $conditions = []): bool
    {
        // 初始化请求
        $query = $this->setConditions($this->model(), $conditions);
        // 继续查询
        return $query->doesntExist();
    }

    /**
     * 设置自增ID
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 15:59:39
     * @param int $auto_increment
     * @param mixed|null $connection
     * @return bool
     */
    public function setIncrementId(int $auto_increment = 1, mixed $connection = null): bool
    {
        // 整理设置自增ID语句
        $sql = "ALTER TABLE `$this->table_name` auto_increment = $auto_increment";
        // 开始执行
        return $this->sqlStatement($sql, $connection);
    }

    /**
     * 设置表注释
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 16:00:17
     * @param string $comment
     * @param mixed|null $connection
     * @return bool
     */
    public function setTableComment(string $comment = '', mixed $connection = null): bool
    {
        // 整理设置表注释
        $sql = "ALTER TABLE `$this->table_name` comment '$comment'";
        // 开始执行
        return $this->sqlStatement($sql, $connection);
    }

    /**
     * 生成唯一编码
     * @Author Abnermouke <abnermouke@outlook.com | yunnitec@outlook.com>
     * @Company Chongqing Yunni Network Technology Co., Ltd.
     * @Time 2025-10-11 16:10:01
     * @param string $field
     * @param string $type
     * @param bool $upper
     * @param string $prefix
     * @return string
     * @throws Exception
     */
    public function uniqueCode(string $field, string $type = 'uuid', bool $upper = false, string $prefix = ''): string
    {
        // 根据类型处理
        switch ($type) {
            case 'md5':
                // 生成加密字符串
                $code = md5(BasicLibrary::createSn().Str::random());
                break;
            case 'sn':
                // 生成SN码
                $code = BasicLibrary::createSn();
                break;
            case 'uuid':
                // 生成UUID
                $code = Uuid::uuid4()->toString();
                break;
            default:
                // 拆分类型
                $types = explode(':', $type);
                // 整理信息
                $rule = Arr::first($types);
                $length = Arr::last($types);
                // 根据规则处理
                if (in_array($rule, ['int', 'integral', 'number', 'num', 'digit'])) {
                    // 生成加密数字
                    $code = BasicLibrary::getNumber((int)$length);
                } elseif (in_array($rule, ['l', 'lower'])) {
                    // 生成小写字符串
                    $code = strtolower(Str::random((int)$length));
                } else {
                    // 生成随机字符串
                    $code = Str::random((int)$length);
                }
                break;
        }
        // 判断是否大写
        $upper && $code = strtoupper($code);
        // 判断是否追加前缀
        $prefix && $code = $prefix.$code;
        // 判断是否已存在
        if ($this->exists([$field => $code])) {
            // 重新生成
            return $this->uniqueCode($field, $type, $upper, $prefix);
        }
        // 返回编码
        return $code;
    }
}
