<?php

namespace app\middleware;

use app\model\User as UserModel;
use think\facade\Session;
use think\facade\Cookie;


class CheckUserLogin
{
    public function handle($request, \Closure $next)
    {
    	// 判断用户是否登录
    	if (!session('?user')) {
            $ck = Cookie::get('cmsuser');
            if($ck){
                $auth = UserModel::where('cookies',$ck)->find();
                if($auth){
                    $user = $auth->toArray();
                    Session::set('user', $user);
                    return $next($request);
                }else{
                    return redirect(url('/login'))->with('error','请先登录');
                    // return redirect(url('/login'));
                }
            }
    		return redirect(url('/login'))->with('error','请先登录');
            // return redirect(url('/login'));
    	}
    	return $next($request);
    }
}
