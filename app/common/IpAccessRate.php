<?php
namespace app\common;

use think\facade\Cache;

class IpAccessRate
{
    const RATE_LIMIT_KEY = 'ip_access_rate:';
    const MAX_ATTEMPTS = 200; // 1 分钟内最多 100 次
    const TIME_WINDOW = 60;   // 60 秒（1 分钟）

    /**
     * 检查 IP 访问频率
     * @param string $ip
     * @return bool true=允许访问, false=触发封禁
     */
    public static function check($ip)
    {
        $cacheKey = self::RATE_LIMIT_KEY . $ip;
        $data = Cache::get($cacheKey, ['count' => 0, 'first_time' => time()]);

        // 如果首次访问或已过 1 分钟，重置计数
        if (time() - $data['first_time'] > self::TIME_WINDOW) {
            $data = ['count' => 1, 'first_time' => time()];
        } else {
            $data['count']++;
        }
        // 显示已经访问次数
        // dump($data);

        Cache::set($cacheKey, $data, self::TIME_WINDOW);

        // 如果 1 分钟内访问超过 100 次，返回 false（表示需要封禁）
        return $data['count'] <= self::MAX_ATTEMPTS;
    }
}