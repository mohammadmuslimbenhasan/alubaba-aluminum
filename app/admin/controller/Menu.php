<?php
namespace app\admin\controller;

use app\model\Menu as MenuModel;
use app\model\Urls as UrlsModel;
use app\validate\MenuValidate;
use app\BaseController;
use think\facade\View;
use think\Request;
use think\Image;

class Menu extends Base
{
    public function index()
    {
        $data = MenuModel::order('sort', 'asc')->paginate(20);
        View::assign('data', $data);
        return View::fetch();
    }
    public function create()
    {
        // 获取排序
        $sorts = MenuModel::order('id', 'desc')->find();
        $sort = $sorts['sort'] + 1;
        View::assign('sort', $sort);
        // 获取跳转链接
        $urls = UrlsModel::order('sort', 'asc')->select();
        View::assign('urls', $urls);
        return View::fetch();
    }
    public function edit(int $id)
    {
        // 获取跳转链接
        $urls = UrlsModel::order('sort', 'asc')->select();
        View::assign('urls', $urls);
        // 根据id查询
        $data = MenuModel::find($id);
        View::assign('data', $data);
        return View::fetch();
    }
    public function save(Request $request)
    {
        if (request()->isAjax()) {
            $input = $request->post();
            $validate = new MenuValidate;
            if (!$validate->scene('save')->check($input)) {
                return $this->error($validate->getError());
            }
            // 入库
            $ret = MenuModel::create($input);
            if ($ret) {
                return json(['code' => 1, 'msg' => '添加成功', 'url' => '/' . config('app.path') . '/menu']);
            } else {
                return json(['code' => 0, 'msg' => '操作失败！']);
            }
        } else {
            return $this->error('非法请求！！');
        }
    }
    
    public function update(Request $request, int $id)
    {
        if (request()->isAjax()) {
            $input = $request->put();
            $validate = new MenuValidate;
            if (!$validate->scene('update')->check($input)) {
                return $this->error($validate->getError());
            }
            unset($input['_method']);
            $ret = MenuModel::where('id', $id)->update($input);
            if ($ret) {
                return json(['code' => 1, 'msg' => '修改成功', 'url' => '/' . config('app.path') . '/menu']);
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
            $ret = MenuModel::destroy($id);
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
            $ret = MenuModel::where('id', $id)->update($input);
            if ($ret) {
                return json(['code' => 1, 'msg' => '修改成功']);
            } else {
                return json(['code' => 0, 'msg' => '操作失败！']);
            }
        } else {
            return $this->error('非法请求！！');
        }
    }
    // ajax+layui修改状态
    public function status(Request $request)
    {
        if (request()->isAjax()) {
            $input = $request->post();
            $id = $input['id'];
            // 入库
            $ret = MenuModel::where('id', $id)->update($input);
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
