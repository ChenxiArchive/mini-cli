<?php
/**
 * CLI 唯一入口
 *
 * 职责：
 * 1. 加载所有类文件
 * 2. 创建容器
 * 3. 创建应用
 * 4. 注册服务提供者
 * 5. 注册命令
 * 6. 启动应用
 */
require 'Container.php';
require 'Facade.php';
require 'Application.php';

require 'ServiceProvider.php';
require 'AppServiceProvider.php';

require 'Command.php';
require 'HelloCommand.php';

require 'LoggerInterface.php';
require 'Logger.php';
require 'Log.php';

/**
 * 创建 IOC 容器
 */
$container = new Container();

/**
 * 把容器注入 Facade 系统
 * 让 Facade 可以从容器取对象
 */
Facade::setContainer($container);
/**
 * 创建 Application
 * 并把容器传进去
 */
$app = new Application($container);

/**
 * 注册服务提供者
 * Provider 内统一管理 bind / singleton
 */
$app->registerProvider(AppServiceProvider::class);

Log::log('hi');
/**
 * 注册 CLI 命令
 */
$app->add(HelloCommand::class);

/**
 * 启动 CLI
 */
$app->run($_SERVER['argv']);





//绑定接口->实现单例
//$container->singleton(LoggerInterface::class, Logger::class);//适合Logger/config/database/redis/container自己
//$container->bind(LoggerInterface::class, Logger::class);//适合Command Controller Servic