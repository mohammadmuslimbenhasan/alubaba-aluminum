<?php
namespace app\admin\controller;

use app\model\Banner as BannerModel;
use app\model\Bannertype as BannertypeModel;
use app\validate\BannerValidate;
use app\BaseController;
use think\facade\View;
use think\Request;
use think\Image;

class Banner extends Base
{
    public function index()
    {
        $data = BannerModel::order('bannertype_id asc, sort asc')->paginate(20);
        View::assign('data', $data);
        return View::fetch();
    }
    public function create()
    {
        // 获取分类
        $bannertype = BannertypeModel::order('sort', 'asc')->paginate(20);
        View::assign('bannertype', $bannertype);
        // 获取排序
        $sorts = BannerModel::order('id', 'desc')->find();
        $sort = $sorts['sort'] + 1;
        View::assign('sort', $sort);
        // 获取图片尺寸
        $size = $sorts['size'];
        // dump($size);
        View::assign('size', $size);
        // 获取分类ID
        $bannertype_id = $sorts['bannertype_id'];
        View::assign('bannertype_id', $bannertype_id);
        return View::fetch();
    }
    public function edit(int $id)
    {
        // 获取分类
        $bannertype = BannertypeModel::order('sort', 'asc')->paginate(20);
        View::assign('bannertype', $bannertype);
        // 根据id查询
        $data = BannerModel::find($id);
        View::assign('data', $data);
        return View::fetch();
    }
    public function save(Request $request)
    {
        if (request()->isAjax()) {
            $input = $request->post();
            $validate = new BannerValidate;
            if (!$validate->check($input)) {
                return $this->error($validate->getError());
            }
            // 入库
            $ret = BannerModel::create($input);
            if ($ret) {
                $url = '/' . config('app.path') . '/banner';
                return json(['code' => 1, 'msg' => '添加成功', 'url' => $url]);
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
            $validate = new BannerValidate;
            if (!$validate->check($input)) {
                return $this->error($validate->getError());
            }
            unset($input['_method']);
            $ret = BannerModel::where('id', $id)->update($input);
            if ($ret) {
                $url = '/' . config('app.path') . '/banner';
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
            $ret = BannerModel::destroy($id);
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
            $ret = BannerModel::where('id', $id)->update($input);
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
            $ret = BannerModel::where('id', $id)->update($input);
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
