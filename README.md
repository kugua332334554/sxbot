# sxBot

sxBot是一套基于PHP的telegram一主多子机器人系统，支持虚拟主机部署

## 环境要求

- PHP 8.2 或更高版本，推荐 8.2
- mysql

## 快速部署

1. 将项目上传到站点目录
2. 通过 HTTPS 访问 `de.php`，填写主机器人 Token、主域名、主机器人用户名、数据库信息和配置目录
3. 在成功页面点击生成的 Webhook 注册链接，完成主机器人 Webhook 注册
4. 在数据库中把主管理员账号的 `user.identity` 改为 `admin`
5. 进入主机器人管理控制台，补全 OKPay 参数和客服/教程链接
