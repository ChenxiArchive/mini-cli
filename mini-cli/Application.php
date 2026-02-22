<?php

class Application
{
    /**
     * IOC 容器
     */
    protected Container $container;

    /**
     * 已注册命令集合
     * key => command name
     * value => Command 实例
     */
    protected array $commands = [];

    /**
     * Application 构造
     * 接收外部容器（依赖注入）
     */
    public function __construct(Container $container)
    {
        $this->container = $container;
    }

    /**
     * 注册服务提供者
     * Provider 专门负责绑定服务
     */
    public function registerProvider(string $providerClass)
    {
        $provider = new $providerClass($this->container);
        $provider->register();
    }

    /**
     * 注册命令
     * 自动通过容器实例化 Command
     */
    public function add(string $commandClass)
    {
        $command = $this->container->make($commandClass);

        $this->commands[$command->getName()] = $command;
    }

    /**
     * CLI 主执行入口
     * 解析 argv 并执行对应命令
     */
    public function run(array $argv)
    {
        $name = $argv[1] ?? null;

        if (!$name || !isset($this->commands[$name])) {
            echo "Command not found\n";
            return;
        }

        $this->commands[$name]->execute($argv);
    }
}
