<?php

namespace Okpay;

/**
 * OKPay 商户签名 SDK
 */
final class OkpaySign
{
    /** 构造签名原文:去 sign、去 null/空串(保留 0/false)、点号展开嵌套、键名升序、k=v 用 & 原样拼接 */
    public static function buildBase(array $params): string
    {
        unset($params['sign']);
        $flat = self::flatten($params);
        ksort($flat, SORT_STRING);
        $pairs = [];
        foreach ($flat as $k => $v) {
            $pairs[] = $k . '=' . $v;
        }
        return implode('&', $pairs);
    }

    private static function flatten(array $data, string $prefix = ''): array
    {
        $out = [];
        foreach ($data as $k => $v) {
            $key = ($prefix === '') ? (string) $k : $prefix . '.' . $k;
            if (is_array($v)) {
                $out += self::flatten($v, $key);
                continue;
            }
            if ($v === null || $v === '') {
                continue;
            }
            if (is_bool($v)) {
                $v = $v ? 'true' : 'false';
            }
            $out[$key] = (string) $v;
        }
        return $out;
    }

    /** 计算 HMAC-SHA256 签名(64 位大写十六进制) */
    public static function sign(array $params, string $token): string
    {
        return strtoupper(hash_hmac('sha256', self::buildBase($params), $token));
    }

    /** 构造一个带 id/timestamp/nonce/sign 的完整请求参数(发起请求时用) */
    public static function signedRequest(array $params, $shopId, string $token): array
    {
        $params['id'] = $shopId;
        $params['timestamp'] = time();
        $params['nonce'] = bin2hex(random_bytes(8)); // 16 位随机串
        $params['sign'] = self::sign($params, $token);
        return $params;
    }

    /** 验证服务端返回 / 异步回调(恒定时间比较),金额等数字请按字符串处理,不要重新格式化 */
    public static function verify(array $payload, string $token): bool
    {
        if (!isset($payload['sign']) || !is_string($payload['sign'])) {
            return false;
        }
        return hash_equals(self::sign($payload, $token), strtoupper($payload['sign']));
    }
}
