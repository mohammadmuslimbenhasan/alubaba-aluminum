<?php

namespace app\middleware;

use app\model\Wechat as WechatModel;
use app\model\Member as MemberModel;
use think\facade\Session;
use think\facade\Cookie;


class CheckMemberLogin
{
    public function handle_beifen($request, \Closure $next)
    {
    	// 判断用户是否登录
    	if (!session('?index.openid')) {
    		// 微信登录
	        $appid = WechatModel::where('field', 'appid')->value('value');
	        $appsecret = WechatModel::where('field', 'appsecret')->value('value');
	        //回调地址
	        $redirect_uri = urlencode("http://px.hbghwl.com/wechat/getUserInfo");
	        //在确保微信公众账号拥有授权作用域（scope参数）的权限的前提下（服务号获得高级接口后，默认拥有scope参数中的snsapi_base和snsapi_userinfo）
	        $url = "https://open.weixin.qq.com/connect/oauth2/authorize?appid=".$appid."&redirect_uri=".$redirect_uri."&response_type=code&scope=snsapi_userinfo&state=123#wechat_redirect";
	        //跳转到 $url
	        header("location:".$url);
    	}
    	return $next($request);
    }
    public function handle($request, \Closure $next)
    {
    	// 判断用户是否登录
    	if (!session('?index.id')) {
            $ck = Cookie::get('toolsindex');
            if($ck){
                $auth = MemberModel::where('cookies',$ck)->value('id');
                if($auth){
                    Session::set('index.id', $auth);
                    return $next($request);
                }else{
                    return redirect(url('/login'))->with('error','请先登录');
                }
            }
    		return redirect(url('/login'))->with('error','请先登录');
    	}
    	return $next($request);
    }
}
