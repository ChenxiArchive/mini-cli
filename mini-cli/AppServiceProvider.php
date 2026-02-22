<?php

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        // LoggerInterface → Logger
        $this->container->singleton(LoggerInterface::class, Logger::class);
    }
}
