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

// 首页
Route::get('/','index/index/index');
Route::get('/index1','index/index/index');
// 文章列表
Route::get(':url','index/arctype/index');
// 文章详情
Route::get(':url/:id','index/article/index');
// 搜索功能
Route::get('search','index/search/index');
// 在线留言
Route::post('message','index/message/index');
// 404
Route::miss('index/error/index');

// 用户登录
Route::get('login','index/login/index');
Route::post('login','login/loginHandler');

// 登陆后访问
Route::group(function () {
	// 退出登录
    Route::get('exit','login/exit');
    // 首页
	// Route::get('/','index/index/index');
})->middleware(\app\middleware\CheckUserLogin::class);