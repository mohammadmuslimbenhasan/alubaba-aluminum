<?php
namespace app\middleware;

use app\common\IpBlacklist;
use app\common\IpAccessRate;
use think\Response;

class IpBanCheck
{
    public function handle($request, \Closure $next)
    {
        $ip = $request->ip(); // 获取客户端 IP
        
        // 1. 检查 IP 是否已在黑名单
        if (IpBlacklist::isBanned($ip)) {
            // 返回 403 禁止访问
            return Response::create('访问过于频繁', 'html', 403);
        }
        // 显示状态
        // dump(IpAccessRate::check($ip));die();

        // 2. 检查 IP 访问频率（1 分钟内是否超过 100 次）
        if (!IpAccessRate::check($ip)) {
            // 自动加入黑名单（封禁 1 小时）
            IpBlacklist::add($ip);
            return Response::create('访问过于频繁', 'html', 429);
        }

        return $next($request);
    }
}