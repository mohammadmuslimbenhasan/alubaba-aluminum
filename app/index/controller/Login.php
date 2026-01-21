<?php
namespace app\index\controller;

use app\model\User as UserModel;
use app\model\Record as RecordModel;
use app\validate\UserValidate;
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
        if (session('user')) {
            return redirect(url('/'));
        }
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
            $validate = new UserValidate;
            if (!$validate->scene('userlogin')->check($input)) {
                return $this->error($validate->getError());
            }
            // 检测数据
            $user = UserModel::where('username', $input['username'])->find();
            if (!$user) {
                return $this->error('您输入的用户名或者密码错误！');
            }
            $user = $user->toArray();
            // 判断密码是否正确
            if (md5($input['password']) != $user['password']) {
                return $this->error('密码错误！');
            }
            // 判断是否被禁用
            if($user['status'] == 0){
                return $this->error('账户已禁用，请联系管理员');
            }
            // 写入session
            session('user', $user);
            // 更新用户登录信息
            $sys['lastlogintime'] = time();
            $sys['lastloginip'] = $request->ip();
            $sys['cookies'] = md5($input['username'].$input['password'].time());
            $ret = UserModel::where('id',$user['id'])->update($sys);
            // cookie登录
            Cookie::set('cmsuser', $sys['cookies'], 518400);
            // 写登陆日志
            $record['user_id'] = $user['id'];
            $record['title'] = '用户登录';
            $record['mark'] = $user['name'];
            $record['type'] = 'login';
            $record['ip'] = $request->ip();
            RecordModel::create($record);
            if ($ret) {
                return json(['code' => 1, 'msg' => '登录成功', 'url' => '/']);
            }else{
                return json(['code' => 0, 'msg' => '非法请求']);
            }
        }else{
            return $this->error('非法操作！！');
        }
    }
    public function exit() {
        session('user', null);
        // session(null);
        Cookie::delete('cmsuser');
        return json(['code' => 1, 'msg' => '退出成功', 'url' => '/login']);
    }
}
