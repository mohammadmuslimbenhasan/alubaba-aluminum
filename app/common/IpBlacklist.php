<?php
namespace app\common;

use think\facade\Cache;

class IpBlacklist
{
    const CACHE_KEY = 'ip_blacklist';

    /**
     * 添加 IP 到黑名单
     * @param string $ip
     * @param int $expire 过期时间（秒），0 表示永久
     */
    public static function add($ip, $expire = 0)
    {
        $list = self::getList();
        if (!in_array($ip, $list)) {
            $list[] = $ip;
            Cache::store('ip')->set(self::CACHE_KEY, $list, $expire);
        }
    }

    /**
     * 移除 IP 黑名单
     * @param string $ip
     */
    public static function remove($ip)
    {
        $list = self::getList();
        $list = array_filter($list, function ($item) use ($ip) {
            return $item != $ip;
        });
        Cache::store('ip')->set(self::CACHE_KEY, $list);
    }

    /**
     * 获取黑名单列表
     * @return array
     */
    public static function getList()
    {
        return Cache::store('ip')->get(self::CACHE_KEY, []);
    }

    /**
     * 检查 IP 是否在黑名单
     * @param string $ip
     * @return bool
     */
    public static function isBanned($ip)
    {
        $list = self::getList();
        return in_array($ip, $list);
    }
}