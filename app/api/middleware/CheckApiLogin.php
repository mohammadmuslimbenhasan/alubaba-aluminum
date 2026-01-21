<?php
namespace app\api\middleware;

use think\facade\Cache;
use think\facade\Session;
use think\facade\Cookie;

class CheckApiLogin
{
    public function handle($request, \Closure $next)
    {
        $token = $request->header('token');
        if ($token == null) {
            $result = [
                // 状态码
                'code' => 0,
                // 消息
                'msg'  => "Token Cannot Be Empty !",
                // 数据
                'data' => []
            ];
            return json($result);
        }
        // 检查token是否存在
        $user = Cache::get($token);
        if ($user) {
            $request->user_id = $user['id'];
        }else{
            $result = [
                // 状态码
                'code' => 0,
                // 消息
                'msg'  => "Token 已失效，请重新登录！",
                // 数据
                'data' => []
            ];
            return json($result);
        }
        return $next($request);
    }
}
