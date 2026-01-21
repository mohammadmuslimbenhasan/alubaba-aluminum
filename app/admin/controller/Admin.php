<?php
namespace app\admin\controller;

use app\model\Admin as AdminModel;
use app\model\AuthGroup as AuthGroupModel;
use app\model\AuthGroupAccess as AuthGroupAccessModel;
use app\validate\AdminValidate;
use app\BaseController;
use think\facade\View;
use think\Request;

class Admin extends Base
{
    /**
     * 显示资源列表
     *
     * @return \think\Response
     */
    public function index()
    {
        $data = AdminModel::paginate(12);
        View::assign('data', $data);
        return View::fetch();
    }
    /**
     * 显示创建资源表单页.
     *
     * @return \think\Response
     */
    public function create()
    {
        $group = AuthGroupModel::select();
        View::assign('group', $group);
        return View::fetch();
    }
    /**
     * 保存新建的资源
     *
     * @param  \think\Request  $request
     * @return \think\Response
     */
    public function save(Request $request)
    {
        if (request()->isAjax()) {
            $input = $request->post();
            $validate = new AdminValidate;
            if (!$validate->scene('save')->check($input)) {
                return $this->error($validate->getError());
            }
            // 入库
            $input['password'] = md5($input['password']);
            $ret = AdminModel::create($input);
            $data['group_id'] = $ret['group_id'];
            $data['uid'] = $ret['id'];
            // dump($data);
            $ret2 = AuthGroupAccessModel::create($data);
            // dump($ret2);die;
            if ($ret) {
                return json(['code' => 1, 'msg' => '添加成功', 'url' => '/' . config('app.path') . '/admin']);
            } else {
                return json(['code' => 0, 'msg' => '操作失败！']);
            }
        } else {
            return $this->error('非法请求！！');
        }
    }
    /**
     * 显示指定的资源
     *
     * @param  int  $id
     * @return \think\Response
     */
    public function read($id)
    {
        //
    }
    /**
     * 显示编辑资源表单页.
     *
     * @param  int  $id
     * @return \think\Response
     */
    public function edit(int $id)
    {
        // 根据id查询
        $data = AdminModel::find($id);
        View::assign('data', $data);
        // 读取角色
        $group = AuthGroupModel::select();
        View::assign('group', $group);
        return View::fetch();
    }
    /**
     * 保存更新的资源
     *
     * @param  \think\Request  $request
     * @param  int  $id
     * @return \think\Response
     */
    public function update(Request $request, int $id)
    {
        if (request()->isAjax()) {
            $input = $request->put();
            $validate = new AdminValidate;
            if (!$validate->scene('update')->check($input)) {
                return $this->error($validate->getError());
            }
            $data['group_id'] = $input['group_id'];
            if ($input['password'] != null) {
                $input['password'] = md5($input['password']);
            }else{
                unset($input['password']);
            }
            $ret = AdminModel::where('id', $id)->update($input);
            AuthGroupAccessModel::where('uid', $id)->update($data);
            if ($ret) {
                return json(['code' => 1, 'msg' => '修改成功', 'url' => '/' . config('app.path') . '/admin']);
            } else {
                return json(['code' => 0, 'msg' => '请修改内容后再提交！']);
            }
        } else {
            return $this->error('非法请求！！');
        }
    }
    /**
     * 删除指定资源
     *
     * @param  int  $id
     * @return \think\Response
     */
    public function delete(int $id)
    {
        if (request()->isAjax()) {
            $ret = AdminModel::destroy($id);
            AuthGroupAccessModel::where('uid', $id)->delete();
            if ($ret) {
                return json(['code' => 1, 'msg' => '删除成功']);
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
            $ret = AdminModel::where('id', $id)->update($input);
            if ($ret) {
                return json(['code' => 1, 'msg' => '修改成功']);
            } else {
                return json(['code' => 0, 'msg' => '操作失败！']);
            }
        } else {
            return $this->error('非法请求！！');
        }
    }
    public function password()
    {
        $data = session('admin');
        View::assign('data', $data);
        return View::fetch();
    }
    public function savepassword(Request $request)
    {
        if (request()->isAjax()) {
            $input = $request->put();
            if ($input['password'] == null) {
                return json(['code' => 0, 'msg' => '请输入密码！']);
            }
            if ($input['password'] != $input['passwords']){
                return json(['code' => 0, 'msg' => '两次密码不一致！']);
            }
            // 用户或者登录账号检测
            $name = AdminModel::where('name', $input['name'])->where('id', '<>', $input['id'])->find();
            if ($name) {
                return json(['code' => 0, 'msg' => '用户姓名已存在！']);
            }
            $username = AdminModel::where('username', $input['username'])->where('id', '<>', $input['id'])->find();
            if ($username) {
                return json(['code' => 0, 'msg' => '用户账号已存在！']);
            }
            // 密码格式化
            $data['name'] = $input['name'];
            $data['username'] = $input['username'];
            $data['password'] = md5($input['password']);
            // 入库
            AdminModel::where('id', $input['id'])->update($data);
            $admin = AdminModel::where('id', $input['id'])->find()->toArray();
            session('admin', $admin);
            return json(['code' => 1, 'msg' => '修改完成', 'url' => '/' . config('app.path') . '/admin/password']);
        } else {
            return $this->error('非法请求！！');
        }
    }
}
