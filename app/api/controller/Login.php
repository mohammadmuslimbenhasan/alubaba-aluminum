<?php
namespace app\api\controller;

use app\model\Wechatxcx as WechatxcxModel;
use app\model\User as UserModel;
use app\validate\UserValidate;
use think\facade\Cache;
use think\Controller;
use think\Request;

class Login extends Base
{
    // 微信授权登录
    public function index(Request $request)
    {
    	$code = $request->post('code');
    	// 获取小程序参数
        $sys = WechatxcxModel::column('value','field');
        $url = 'https://api.weixin.qq.com/sns/jscode2session?appid='.$sys['appid'].'&secret='.$sys['appsecret'].'&js_code='.$code.'&grant_type=authorization_code';
        // 获取openid
        $res = get_request($url);
        $res = json_decode($res,true);
        // openid获取失败处理
        if (!isset($res['openid'])){
			return $this->api($res,'数据获取失败', 1);
        }
        // 检测用户是否存在
        $auth = UserModel::where('openid', $res['openid'])->find();
        if ($auth == null) {
            $user['openid'] = $res['openid'];
            $user['password'] = md5(123456);
            // 写入用户数据
            $ret = UserModel::create($user);
            $data = UserModel::with(['province','city','region'])->where('openid', $res['openid'])->find();
        }else{
            $data = $auth;
        }
        $data = $data->toArray();
        // 用户禁用检测
        if ($data['status'] == 0) {
            return $this->api([], '账号被禁用，请联系管理员！', 0);
        }
        // 获取token
        $token = gettoken($data['id']);
        // 设置缓存
        Cache::set($token, $data, 3600);
        $data['token'] = $token;
        // 修改最后登录ip
        UserModel::where('id', $user['id'])->update(['lastloginip' => $request->ip()]);
        // 清除字段
        unset($data['id']);
        unset($data['password']);
        return $this->api($data, '登录成功');
    }
    // 手机密码登录
    public function mnplogin(Request $request)
    {
        $input = $request->post();
        // 输入检测
        if ($input['mobile'] == null) {
            return $this->api([],'请输入手机号', 0);
        }
        if ($input['password'] == null) {
            return $this->api([],'请输入密码', 0);
        }
        // 获取用户
        $user = UserModel::with(['province','city','region'])->where('mobile', $input['mobile'])->find();
        if ($user) {
            if ($user['password'] != md5($input['password'])) {
                return $this->api([],'密码错误', 0);
            }
        }else{
            return $this->api([],'用户不存在', 0);
        }
        $user = $user->toArray();
        // 用户禁用检测
        if ($user['status'] == 0) {
            return $this->api([], '账号被禁用，请联系管理员！', 0);
        }
        // 获取token
        $token = gettoken($user['id']);
        // 设置缓存 86400：一天
        Cache::set($token, $user, 86400);
        $user['token'] = $token;
        // 修改最后登录ip
        UserModel::where('id', $user['id'])->update(['lastloginip' => $request->ip()]);
        // 清除字段
        unset($user['id']);
        unset($user['password']);
        return $this->api($user, '登录成功');
    }
    // 用户注册
    public function register(Request $request)
    {
        $input = $request->post();
        $validate = new UserValidate;
        if (!$validate->scene('register')->check($input)) {
            return $this->error($validate->getError());
        }
        // 字段过滤
        $data['name'] = $input['name'];
        $data['mobile'] = $input['mobile'];
        $data['password'] = md5($input['password']);
        $data['lastloginip'] = $request->ip();
        // 写入数据
        $ret = UserModel::create($data);
        if ($ret) {
            return $this->api([], '注册成功');
        }else{
            return $this->api([], '系统错误', 0);
        }
    }
    // 退出登录
    public function loginout(Request $request)
    {
        $token = $request->header('token');
        // 清除缓存
        Cache::delete($token);
        return $this->api([], '退出登录');
    }
}
