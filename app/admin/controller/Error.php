<?php
namespace app\admin\controller;

use app\BaseController;
use think\facade\View;

class Error extends BaseController
{
    public function __call($method, $args)
    {
        return 'error request!';
    }
    
    public function index()
    {
        return json(['code' => 0, 'msg' => '资源不存在~~LY~~']);
        return View::fetch();
    }
}

