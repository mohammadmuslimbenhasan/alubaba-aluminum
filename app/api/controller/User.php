<?php
namespace app\api\controller;

use app\model\User as UserModel;
use app\validate\UserValidate;
use think\facade\Cache;
use think\Controller;
use think\Request;

class User extends Base
{
    public function index(Request $request)
    {
        return $this->api([], '用户index');
    }
    public function getuser(Request $request)
    {
        if (request()->isAjax()) {
            $id = $request->user_id;
            $data = UserModel::with(['province','city','region'])->field('id,nickName,avatarUrl,real_name,mobile,status,province_id,city_id,region_id,step')->find($id);
            return $this->api($data, '用户信息获取成功');
        } else {
            return $this->api([], '请求方式出错', 0);
        }
    }
    public function setuser(Request $request)
    {
        if (request()->isAjax()) {
            $input = $request->post(['nickName', 'avatarUrl','real_name','mobile','password','province_id','city_id','region_id']);
            $input['id'] = $request->user_id;
            $validate = new UserValidate;
            if (!$validate->scene('setuser')->check($input)) {
                return $this->error($validate->getError());
            }
            if (isset($input['password'])) {
                if ($input['password'] != null) {
                    // 密码加密
                    $input['password'] = md5($input['password']);
                }
            }
            $input['step'] = 1;
            $ret = UserModel::where('id', $input['id'])->update($input);
            unset($input['id']);
            unset($input['password']);
            return $this->api($input, '设置成功');
        } else {
            return $this->api([], '请求方式出错', 0);
        }
    }
    public function changepassword(Request $request, $password = null)
    {
        if ($password == null) {
            return $this->api([], '密码不能为空！', 0);
        }
        // 密码加密
        $input['password'] = md5($password);
        $token = $request->header('token');
        $user = Cache::get($token);
        $ret = UserModel::where('id', $user['id'])->update($input);
        return $this->api($ret, '密码修改成功');
    }
}
