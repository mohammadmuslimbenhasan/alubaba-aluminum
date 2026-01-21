<?php

namespace app\middleware;

use app\model\Admin as AdminModel;
use think\facade\Session;
use think\facade\Cookie;

class CheckLogin
{
    public function handle($request, \Closure $next)
    {
    	// 登录检测
    	if (!session('?admin')) {
    		$ck = Cookie::get('cmsadmin');
        	if($ck){
        	    $auth = AdminModel::where('cookies',$ck)->find();
        	    // halt($auth);
        	    if($auth){
                    $auth = $auth->toArray();
        	        Session::set('admin', $auth);
        	        return $next($request);
        	    }else{
        	        // return redirect(url('/'.config('app.path').'/login'))->with('error','请先登录');
                    return redirect(url('/'.config('app.path').'/login'));
        	    }
        	}
    		// return redirect(url('/'.config('app.path').'/login'))->with('error','请先登录!!');
            return redirect(url('/'.config('app.path').'/login'));
    	}
    	return $next($request);
    }
}
