<?php
namespace app\admin\controller;

use app\model\Bannertype as BannertypeModel;
use app\model\Banner as BannerModel;
use app\validate\BannertypeValidate;
use app\BaseController;
use think\facade\View;
use think\Request;

class Bannertype extends Base
{
    public function index()
    {
        $data = BannertypeModel::order('sort', 'asc')->paginate(13);  
        View::assign('data', $data);
        return View::fetch();
    }
    public function create(int $group = 0)
    {
        // 获取排序
        $sorts = BannertypeModel::order('sort', 'desc')->find();
        $sort = $sorts['sort'] + 1;
        View::assign('sort', $sort);
        return View::fetch();
    }
    public function save(Request $request)
    {
        if (request()->isAjax()) {
            $input = $request->post();
            $validate = new BannertypeValidate;
            if (!$validate->check($input)) {
                return $this->error($validate->getError());
            }
            // 入库
            $ret = BannertypeModel::create($input);
            if ($ret) {
                $url = '/' . config('app.path') . '/bannertype';
                return json(['code' => 1, 'msg' => '添加成功', 'url' => $url]);
            } else {
                return json(['code' => 0, 'msg' => '操作失败！']);
            }
        } else {
            return $this->error('非法请求！！');
        }
    }
    public function read($id)
    {
        //
    }
    public function edit(int $id)
    {
        // 根据id查询
        $data = BannertypeModel::find($id);
        View::assign('data', $data);
        return View::fetch();
    }
    public function update(Request $request, int $id)
    {
        if (request()->isAjax()) {
            $input = $request->put();
            $validate = new BannertypeValidate;
            if (!$validate->check($input)) {
                return $this->error($validate->getError());
            }
            unset($input['_method']);
            $input['update_time'] = time();
            $ret = BannertypeModel::where('id', $id)->update($input);
            if ($ret) {
                $url = '/' . config('app.path') . '/bannertype';
                return json(['code' => 1, 'msg' => '修改成功', 'url' => $url]);
            } else {
                return json(['code' => 0, 'msg' => '请修改内容后再提交！']);
            }
        } else {
            return $this->error('非法请求！！');
        }
    }
    public function delete(int $id)
    {
        if (request()->isAjax()) {
            // 判断栏目下方是否有文件
            $has = BannerModel::where('bannertype_id', "$id")->find();
            if ($has != null) {
                return $this->error('该分类下有文档，请删除文档后再进行删除！！');
            }
            $ret = BannertypeModel::destroy($id);
            if ($ret) {
                return json(['code' => 1, 'msg' => '删除成功']);
            } else {
                return json(['code' => 0, 'msg' => '操作失败！']);
            }
        } else {
            return $this->error('非法请求！！');
        }
    }
    // ajax排序
    public function sort(Request $request)
    {
        if (request()->isAjax()) {
            $input = $request->post();
            $id = $input['id'];
            // 入库
            $ret = BannertypeModel::where('id', $id)->update($input);
            if ($ret) {
                return json(['code' => 1, 'msg' => '修改成功']);
            } else {
                return json(['code' => 0, 'msg' => '操作失败！']);
            }
        } else {
            return $this->error('非法请求！！');
        }
    }
    // ajax状态修改
    public function status(Request $request)
    {
        if (request()->isAjax()) {
            $input = $request->post();
            $id = $input['id'];
            // 入库
            $ret = BannertypeModel::where('id', $id)->update($input);
            if ($ret) {
                return json(['code' => 1, 'msg' => '修改成功']);
            } else {
                return json(['code' => 0, 'msg' => '操作失败！']);
            }
        } else {
            return $this->error('非法请求！！');
        }
    }
}
