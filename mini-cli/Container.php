<?php

class Container
{
    /**
     * 普通绑定
     */
    protected array $bindings = [];

    /**
     * 单例绑定
     */
    protected array $singletons = [];

    /**
     * 已创建的单例对象
     */
    protected array $instances = [];

    /**
     * 普通绑定
     */
    public function bind($abstract, $concrete)
    {
        $this->bindings[$abstract] = $concrete;
    }

    /**
     * 单例绑定
     */
    public function singleton($abstract, $concrete)
    {
        $this->singletons[$abstract] = $concrete;
    }

    /**
     * 核心方法：
     * 自动创建对象（支持递归依赖）
     */
    public function make(string $class)
    {
        // 已存在单例直接返回
        if (isset($this->instances[$class])) {
            return $this->instances[$class];
        }

        // 接口映射为实现类
        if (isset($this->bindings[$class])) {
            $class = $this->bindings[$class];
        }

        if (isset($this->singletons[$class])) {
            $class = $this->singletons[$class];
        }

        // 反射读取类结构
        $reflect = new ReflectionClass($class);
        $constructor = $reflect->getConstructor();

        // 无构造函数直接 new
        if (!$constructor) {
            $obj = new $class;
        } else {
            // 解析构造参数
            $deps = [];

            foreach ($constructor->getParameters() as $param) {
                $type = $param->getType()->getName();
                $deps[] = $this->make($type);
            }

            // 带参数实例化
            $obj = $reflect->newInstanceArgs($deps);
        }

        // 如果是单例则保存
        if (isset($this->singletons[$class])) {
            $this->instances[$class] = $obj;
        }

        return $obj;
    }
}
