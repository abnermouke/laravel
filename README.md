---
description: 仓库地址：https://github.com/abnermouke/laravel
layout:
  width: wide
  title:
    visible: true
  description:
    visible: true
  tableOfContents:
    visible: true
  outline:
    visible: true
  pagination:
    visible: true
  metadata:
    visible: true
  tags:
    visible: true
  actions:
    visible: true
---

# Abnermouke Laravel 开发工具集

## 前言

[![Packagist Version](https://img.shields.io/packagist/v/abnermouke/laravel)](https://packagist.org/packages/abnermouke/laravel) [![PHP Version](https://img.shields.io/packagist/php-v/abnermouke/laravel)](https://packagist.org/packages/abnermouke/laravel) ![License](https://img.shields.io/packagist/l/abnermouke/laravel)

> 专为 Laravel 框架打造的一站式辅助开发工具集合，封装业务高频工具类、第三方SDK封装、通用助手函数，大幅提升开发效率。

### 一、项目简介

本包整合 Laravel 开发中高频使用的能力，内置依赖封装：

* `abnermouke/helpers`：Abnermouke自研通用PHP工具助手库
* `intervention/image`：图片处理
* `maatwebsite/excel`：Excel导入导出
* `overtrue/easy-sms`：短信发送
* `predis/predis`：Redis客户端
* `qiniu/php-sdk`：七牛云存储
* `fukuball/jieba-php`：中文分词
* `lustre/php-dfa-sensitive`：敏感词过滤

#### 适用场景

* Laravel 6/7/8/9/10/11 全版本项目
* 后台管理系统、API服务、SaaS多租户项目
* 需要文件处理、短信、云存储、分词、表格导出的业务

### 二、环境要求

| 依赖       | 版本要求   |
| -------- | ------ |
| PHP      | >= 8.0 |
| Laravel  | >= 6.0 |
| Composer | 2.x+   |

### 三、快速安装

#### 1. Composer 引入依赖

```bash
# 稳定版安装
composer require abnermouke/laravel
```
