<?php
namespace app\api\controller;

use app\model\Admin as AdminModel;
use app\model\AuthRule as AuthRuleModel;
use app\model\AuthGroup as AuthGroupModel;
use app\BaseController;
use think\facade\View;
use think\facade\Request;
use think\Response;
use think\facade\Db;
use auth\Auth;

class Base extends BaseController
{
    protected function initialize()
    {
        
    }
    // API标准结构
    protected function api($data, string $msg = '数据获取成功', int $code = 1, string $type = 'json') : Response
    {
        // 标准api结构生成
        $result = [
            // 状态码
            'code' => $code,
            // 消息
            'msg'  => $msg,
            // 数据
            'data' => $data
        ];
        // 返回api接口
        return Response::create($result, $type);
    }
    // 方法不存在的错误
    public function __call($name, $arguments){
        return $this->api([], '资源不存在~~FF~~', '404');
    }
}
