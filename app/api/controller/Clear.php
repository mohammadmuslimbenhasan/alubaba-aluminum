<?php
/**
 * =========================================================
 * 添加定时任务-每天凌晨执行一次
 * 域名/api/clear
 * 路由
 * Route::get('clear','clear/index');
 * =========================================================
 */
namespace app\api\controller;

use app\BaseController;

class Clear
{
    // 清除缓存
    public function index()
    {
        $file_index = root_path() . "runtime";
        // halt($file_index);
        if(del_dir(runtime_path()) && del_dir($file_index)){
            echo('清除缓存成功!');
            echo"\n";
        }else{
            echo('清除缓存失败!');
            echo"\n";
        }
    }
    // 清除缓存_备份
    public function index_beifen()
    {
        $file_index = root_path() . "runtime";
        // halt($file_index);
        if(del_dir(runtime_path()) && del_dir($file_index)){
            return json(['code' => 1, 'msg' => '清除缓存成功!']);
        }else{
            return json(['code' => 0, 'msg' => '清除缓存失败!']);
        }
    }
}
