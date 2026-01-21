<?php
namespace app\index\controller;

use app\BaseController;
use think\facade\View;

class Error extends BaseController
{
    public function index()
    {
        return View::fetch();
    }
}

