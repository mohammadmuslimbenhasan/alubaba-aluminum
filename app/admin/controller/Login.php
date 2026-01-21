<?php
namespace app\admin\controller;

use app\model\Admin as AdminModel;
use app\model\Record as RecordModel;
use app\validate\AdminValidate;
use think\facade\Session;
use think\facade\Cookie;
use app\BaseController;
use think\facade\View;
use think\Request;

class Login extends BaseController
{
    // 登录界面
    public function index()
    {
        if (session('admin')) {
            return redirect(url('/'.config('app.path')));
        }
        // 获取应用目录
        $path = config('app.path');
        View::assign('path',$path);
        // 获取env系统设置
        $sys = getsys();
        View::assign('sys',$sys);
        return View::fetch();
    }
    // 登录处理
    public function loginHandler(Request $request)
    {
        if (request()->isAjax()) {
            $input = $request->post();
            $validate = new AdminValidate;
            if (!$validate->scene('login')->check($input)) {
                return $this->error($validate->getError());
            }
            // 检测数据
            $admin = AdminModel::where('username', $input['username'])->find();
            if (!$admin) {
                return $this->error('您输入的用户名或者密码错误！');
            }
            $admin = $admin->toArray();
            // 判断密码是否正确
            if (md5($input['password']) != $admin['password']) {
                return $this->error('密码错误！');
            }
            // 判断是否被禁用
            if($admin['status'] == 0){
                return $this->error('账户已禁用，请联系管理员');
            }
            // 写入session
            session('admin', $admin);
            // 更新用户登录信息
            $sys['lastlogintime'] = time();
            $sys['lastloginip'] = $request->ip();
            $sys['cookies'] = md5($input['username'].$input['password'].time());
            $ret = AdminModel::where('id',$admin['id'])->update($sys);
            // cookie登录
            Cookie::set('cmsadmin', $sys['cookies'], 518400);
            // 写登陆日志
            $record['admin_id'] = $admin['id'];
            $record['title'] = '管理员登录';
            $record['type'] = 'login';
            $record['mark'] = $admin['name'];
            $record['ip'] = $request->ip();
            RecordModel::create($record);
            if ($ret) {
                return json(['code' => 1, 'msg' => '登录成功', 'url' => '/'.config('app.path')]);
            }else{
                return json(['code' => 0, 'msg' => '非法请求']);
            }
        }else{
            return $this->error('非法操作！！');
        }
    }
    public function exit() {
        if (request()->isAjax()) {
            session('admin', null);
            // session(null);
            Cookie::delete('cmsadmin');
            return json(['code' => 1, 'msg' => '退出成功', 'url' => '/' . config('app.path') . '/login']);
        }else{
            return $this->error('非法操作！！');
        }
    }
}
