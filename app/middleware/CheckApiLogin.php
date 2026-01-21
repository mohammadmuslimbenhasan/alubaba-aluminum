<?php

namespace app\middleware;

use app\model\Admin as AdminModel;
use think\facade\Session;
use think\facade\Cookie;
use app\api\service\Usertoken;

class CheckApiLogin
{
    public function handle($request, \Closure $next)
    {
        // $token = $request->header('token');
        // $usersession = Usertoken::getToken($token);
        // if ($usersession) {
        //     $request->user_id = $usersession['user_id'];
        // }else{
        //     $result = [
        //         // 状态码
        //         'code' => 0,
        //         // 消息
        //         'msg'  => "token已失效，请重新登录！",
        //         // 数据
        //         'data' => []
        //     ];
        //     return json($result);
        // }
        return $next($request);
    }
}
