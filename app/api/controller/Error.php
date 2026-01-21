<?php
namespace app\api\controller;

use app\BaseController;
use think\facade\View;

class Error extends Base
{
    public function index()
    {
        return json(['code' => 0, 'msg' => '路由不存在！']);
    	return $this->api('', '资源不存在~~LY~~', 404);
        return View::fetch();
    }
}

