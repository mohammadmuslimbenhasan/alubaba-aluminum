<?php

namespace app\index\controller;

use app\model\Message as MessageModel;
use app\model\Syscon as SysconModel;
use app\validate\MessageValidate;
use think\facade\View;
use think\Request;

class Message extends Base
{
    public function index(Request $request)
    {
        if (request()->isAjax()) {
            $input = $request->post();
            // $validate = new MessageValidate;
            // if (!$validate->check($input)) {
            //     return $this->error($validate->getError());
            // }
            if (empty($input['name'])) {
                return json(['code' => 0, 'msg' => 'The name cannot be empty！']);
            }
            if (empty($input['email'])) {
                return json(['code' => 0, 'msg' => 'The email cannot be empty！']);
            }
            if (empty($input['message'])) {
                return json(['code' => 0, 'msg' => 'The message cannot be empty！']);
            }
            $input['ip'] = $request->ip();
            // 入库
            $ret = MessageModel::create($input);
            if ($ret) {
                return json(['code' => 1, 'msg' => '留言成功，稍后客服将会跟您联系！']);
            } else {
                return json(['code' => 0, 'msg' => '操作失败！']);
            }
        } else {
            return $this->error('非法请求！！');
        }
    }
}
