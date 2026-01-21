<?php
// +----------------------------------------------------------------------
// | 应用设置
// +----------------------------------------------------------------------

return [
    // 禁用trace
    'app_trace' => false,
    // 应用地址
    'app_host'         => env('app.host', ''),
    // 网站类型 1:响应式网站；2：电脑站手机站独立；
    'web_type'         => '1',
    // url别名开启： 0关闭;1开启
    'url_type'         => '1',
    // 应用的命名空间
    'app_namespace'    => '',
    // 是否启用路由
    'with_route'       => true,
    // 开启应用快速访问
    'app_express' => true,
    // 默认应用
    'default_app'      => 'index',
    // 默认时区
    'default_timezone' => 'Asia/Shanghai',
    // 应用映射（自动多应用模式有效）
    'app_map'          => [
        'api' => 'api',
        'index' => 'index',
        'admin' => 'admin',   // 更改后台名称，修改前面的字段，并且修改下方的path路径
    ],
    // 应用目录设置，多应用模式修改后需要修改,该字段对应hdweb模块
    'path' => 'admin',
    // 域名绑定（自动多应用模式有效）
    'domain_bind'      => [
        // 'tools' => 'index',
        // 'xtools' => 'hdweb'
    ],
    // 禁止URL访问的应用列表（自动多应用模式有效）
    'deny_app_list'    => [],

    // 异常页面的模板文件
    'exception_tmpl'   => app()->getThinkPath() . 'tpl/think_exception.tpl',

    // 'http_exception_template'    =>  [
    // // 定义404错误的模板文件地址
    // 404 =>  \think\facade\App::getAppPath() . '404.json',
    // ],

    // 错误显示信息,非调试模式有效
    'error_message'    => '页面错误！请稍后再试～',
    // 显示错误信息
    // 'show_error_msg'   => false,
    'show_error_msg'   => true,
    // 默认跳转页面对应的模板文件
    'dispatch_success_tmpl' => app()->getRootPath() . '/app/tpl/dispatch_jump.tpl',
    'dispatch_error_tmpl'  => app()->getRootPath() . '/app/tpl/dispatch_jump.tpl',
];
