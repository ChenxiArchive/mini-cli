<?php
//Facade=静态外科+IOC实例
abstract class Facade
{
    /**
     * 全局容器
     */
    protected static Container $container;

    /**
     * 注入容器
     */
    public static function setContainer(Container $container)
    {
        static::$container = $container;
    }

    /**
     * 从容器获取真实对象
     */
    protected static function getFacadeRoot()
    {
        return static::$container->make(static::getFacadeAccessor());
    }

    /**
     * 静态代理转发
     * 调用一个不存在的静态方法时，自动进入__callStatic魔术方法
     */
    public static function __callStatic($method, $args)
    {
        return static::getFacadeRoot()->$method(...$args);
    }

    /**
     * 子类必须实现
     * 返回绑定 key
     */
    abstract protected static function getFacadeAccessor();
}
