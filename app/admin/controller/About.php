<?php
namespace app\admin\controller;

use app\model\About as AboutModel;
use app\BaseController;
use think\facade\View;
use think\Request;

class About extends Base
{
    public function index()
    {
        $data = AboutModel::find(1);
        View::assign('data', $data);
        return View::fetch();
    }
    public function update(Request $request, int $id)
    {
        if (request()->isAjax()) {
            $input = $request->put();
            $ret = AboutModel::where('id', $id)->update($input);
            return json(['code' => 1, 'msg' => '修改成功', 'url' => '/' . config('app.path') . '/about']);
            if ($ret) {
                return json(['code' => 1, 'msg' => '修改成功', 'url' => '/' . config('app.path') . '/about']);
            } else {
                return json(['code' => 0, 'msg' => '请修改内容后再提交！']);
            }
        } else {
            return $this->error('非法请求！！');
        }
    }
}
