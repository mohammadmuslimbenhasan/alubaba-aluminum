<?php
// +----------------------------------------------------------------------
// | ThinkPHP [ WE CAN DO IT JUST THINK ]
// +----------------------------------------------------------------------
// | Copyright (c) 2006~2018 http://thinkphp.cn All rights reserved.
// +----------------------------------------------------------------------
// | Licensed ( http://www.apache.org/licenses/LICENSE-2.0 )
// +----------------------------------------------------------------------
// | Author: liu21st <liu21st@gmail.com>
// +----------------------------------------------------------------------
use think\facade\Route;


// 后台首页
Route::get('/','index/index');
// 登陆
Route::post('login','login/index');
Route::post('mnplogin','login/mnplogin');
// 注册
Route::post('register','login/register');

// 获取系统设置
Route::post('getsyscon','index/getsyscon');
// 获取电脑站banner
Route::post('getbanner','index/getbanner');
// 获取电脑站banner
Route::post('getbannerm','index/getbannerm');
// 获取常用图片
Route::post('getpic','index/getpic');
// 测试
Route::post('shuju','ceshi/index');
// 清空缓存
Route::get('clear','clear/index');

// 404
Route::miss('api/error/index');    
// 登陆后访问
Route::group(function () {
    // 测试token
    Route::post('token','index/token');
    
    // 图片上传
    Route::post('uploadimage','index/uploadimage');
    // 获取城市
    Route::post('user/getcity','user/getcity');
    // 退出登录
    Route::post('login/loginout','login/loginout');
    // 用户设置个人信息
    Route::post('user/getuser','user/getuser');
    Route::post('user/setuser','user/setuser');
    // 修改密码
    Route::post('user/changepassword','user/changepassword');
    // 测试
    Route::resource('ceshi','ceshi');




    
   
})->middleware(\app\api\middleware\CheckApiLogin::class);
