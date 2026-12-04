<?php

//config.php

//定义数据库配置
if (!defined('DB_HOST')) {
    define('DB_HOST', 'localhost');}
if (!defined('DB_USER')) {
    define('DB_USER', '数据库用户');}
if (!defined('DB_PASS')) {
    define('DB_PASS', '数据库密码');}
if (!defined('DB_NAME')) {
    define('DB_NAME', '数据库名');}
//其他回旧版txt配置
return [
    'KEFUURL' => 'https://t.me/xxxx',//客服链接
    'JIAOCHENGPINDAO' => 'https://t.me/xxxx',//教程频道链接
    'OKPAYTOKEN' => 'xxxx',//okpaytoken
    'OKPAYID' => 'xxxx',//okpayid
    'COST' => '1',//金额 okpay不允许小于1订单
    'COIN' => 'USDT',//币种
    'payment' => 1,//1新版 0旧版
];
