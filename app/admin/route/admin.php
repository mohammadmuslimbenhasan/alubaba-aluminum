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

// 全局访问
Route::get('login','login/index');
Route::post('login','login/loginHandler');
// session
// Route::get('se','se/index');
// 404
Route::miss('admin/error/index');
// 登陆后访问
Route::group(function () {
    // 后台首页
    Route::get('/','index/index');
    Route::get('/index','index/index');
    Route::post('uploadpic','index/uploadpic');
    Route::post('uploadbanner','index/uploadbanner');
    Route::post('uploadlitpic','index/uploadlitpic');
    Route::post('uploadvideo','index/uploadvideo');
    Route::post('uploadfile','index/uploadfile');
    Route::post('getcity','index/getcity');
    // 退出登录
    Route::get('exit','login/exit');
    // 清除缓存
    Route::get('clear','index/clear');
    // 测试外链
    Route::get('check','index/check');
    // 生成sitemap
    Route::post('sitemap','index/sitemap');
    // 系统设置
    Route::post('syscon/sort/:id','syscon/sort');
    Route::resource('syscon','syscon');
    // 关于我们
    Route::resource('about','about');
    // Record记录
    Route::get('record','record/index');
    // 推荐位
    Route::post('recpos/sort/:id','recpos/sort');
    Route::resource('recpos','recpos');
    // 推荐位数据管理
    Route::get('recposdata/read/:id','recposdata/read');
    Route::post('recposdata/add','recposdata/add');
    Route::post('recposdata/sort/:id','recposdata/sort');
    Route::delete('recposdata/:id','recposdata/delete');
    // 友情链接
    Route::post('links/sort/:id','links/sort');
    Route::post('links/status/:id','links/status');
    Route::post('links/import','links/import');
    Route::get('links/excel','links/excel');
    Route::resource('links','links');
    // 后台导航设置
    Route::post('navlist/sort/:id','navlist/sort');
    Route::post('navlist/status/:id','navlist/status');
    Route::resource('navlist','navlist');
    // 跳转链接
    Route::resource('urls','urls');
    // 首页图标设置
    Route::post('menu/sort/:id','menu/sort');
    Route::post('menu/status/:id','menu/status');
    Route::resource('menu','menu');
    // 底部导航设置
    Route::post('nav/sort/:id','nav/sort');
    Route::post('nav/status/:id','nav/status');
    Route::resource('nav','nav');
    // 常用图片
    Route::post('pic/sort/:id','pic/sort');
    Route::post('pic/status/:id','pic/status');
    Route::resource('pic','pic');
    // 轮播图
    Route::post('banner/sort/:id','banner/sort');
    Route::post('banner/status/:id','banner/status');
    Route::resource('banner','banner');
    // 轮播图分类
    Route::post('bannertype/sort/:id','bannertype/sort')->name('bannertype/sort');
    Route::post('bannertype/status/:id','bannertype/status')->name('bannertype/status');
    Route::resource('bannertype','bannertype');
    // 栏目管理
    Route::post('arctype/sort/:id','arctype/sort');
    Route::post('arctype/status/:id','arctype/status');
    Route::post('arctype/nav/:id','arctype/nav');
    Route::get('arctype/adds','arctype/adds');
    Route::post('arctype/saveall','arctype/saveall');
    Route::get('arctype/arccon/:id','arctype/arccon');
    Route::post('arctype/savearccon','arctype/savearccon');
    Route::post('arctype/state','arctype/state');
    Route::resource('arctype','arctype');
    // 文章管理
    Route::post('article/state/:id','article/state');
    Route::post('article/status/:id','article/status');
    Route::get('article/uploadall','article/uploadall');
    Route::post('article/saveall','article/saveall');
    Route::post('article/move','article/move');
    Route::resource('article','article');
    // 管理员
    Route::post('admin/savepassword/:id','admin/savepassword');
    Route::get('admin/password','admin/password');
    Route::post('admin/status/:id','admin/status');
    Route::resource('admin','admin');
    // 用户组
    Route::post('authGroup/sort/:id','authGroup/sort');
    Route::post('authGroup/status/:id','authGroup/status');
    Route::post('authGroup/saverules','authGroup/saverules');
    Route::resource('authGroup','authGroup');
    // 规则
    Route::post('authRule/sort/:id','authRule/sort');
    Route::post('authRule/status/:id','authRule/status');
    Route::post('authRule/menu/:id','authRule/menu');
    Route::post('authRule/select','authRule/select');
    Route::get('authRule/adds','authRule/adds');
    Route::post('authRule/saveall','authRule/saveall');
    Route::get('authRule/create1','authRule/create1');
    Route::post('authRule/save1','authRule/save1');
    Route::get('authRule/:id/edit1','authRule/edit1');
    Route::put('authRule/update1','authRule/update1');
    Route::get('authRule/create2','authRule/create2');
    Route::post('authRule/save2','authRule/save2');
    Route::get('authRule/:id/edit2','authRule/edit2');
    Route::put('authRule/update2','authRule/update2');
    Route::resource('authRule','authRule');
    // session
    Route::get('se','se/index');
    Route::post('se/add','se/add');
    Route::post('se/del','se/del');
    Route::post('se/delall','se/delall');
    // COOKIE
    Route::get('cookies','cookies/index');
    Route::post('cookies/add','cookies/add');
    Route::post('cookies/del','cookies/del');
    Route::post('cookies/delall','cookies/delall');
    // Cache
    Route::get('caches','caches/index');
    Route::post('caches/add','caches/add');
    Route::post('caches/del','caches/del');
    Route::post('caches/delall','caches/delall');
    // IP黑名单
    Route::get('ip','ip/index');
    Route::post('ip/add','ip/add');
    Route::post('ip/del','ip/del');
    Route::post('ip/delall','ip/delall');
    // 网站留言
    Route::get('message','message/index');
    Route::post('message/isread/:id','message/isread');
    Route::post('message/allread','message/allread');
    Route::delete('message/:id','message/delete');
    // 常用功能-删除全部文件
    Route::post('pub/deleteall','pub/deleteall')->name('pub/deleteall');
    // 文件上传
    Route::post('layuiupload/uploadpic','layuiupload/uploadpic');
    Route::post('layuiupload/uploadvideo','layuiupload/uploadvideo');
    Route::post('layuiupload/uploadfile','layuiupload/uploadfile');
    Route::resource('layuiupload','layuiupload');
    // excel导入导出
    Route::resource('import','import');
    // notice公告
    Route::resource('notice','notice');
    // 新闻资讯
    // 资讯内容
    Route::post('news/status/:id','news/status');
    Route::resource('news','news');
    // 资讯分类
    Route::post('newstype/sort/:id','newstype/sort');
    Route::post('newstype/status/:id','newstype/status');
    Route::resource('newstype','newstype');
    // 用户管理
    Route::post('user/status/:id','user/status');
    Route::resource('user','user');
    // 微信小程序配置
    Route::resource('wechatxcx','wechatxcx');
    // 学生管理
    Route::post('student/sort/:id','student/sort');
    Route::post('student/status/:id','student/status');
    Route::post('student/import','student/import');
    Route::get('student/excel','student/excel');
    Route::resource('student','student');
    // 班级管理
    Route::post('classes/sort/:id','classes/sort');
    Route::resource('classes','classes');
    // 证书管理
    Route::post('certificate/import','certificate/import');
    Route::post('certificate/createall','certificate/createall');
    Route::get('certificate/createall','certificate/createall');
    Route::post('certificate/createimg','certificate/createimg');
    Route::resource('certificate','certificate');
    // 模板管理
    Route::resource('category','category');

// ******************** 功能 *****************************
    // 测试
    Route::resource('ceshi','ceshi');
   
})->middleware(\app\middleware\CheckLogin::class);
