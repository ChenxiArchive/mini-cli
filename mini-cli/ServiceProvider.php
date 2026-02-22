<?php

abstract class ServiceProvider
{
    protected Container $container;

    public function __construct(Container $container)
    {
        $this->container = $container;
    }

    /**
     * 所有服务绑定在此
     */
    abstract public function register();
}
