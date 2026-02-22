<?php
class Logger implements LoggerInterface
{
    public function log(string $msg)
    {
        echo $msg . PHP_EOL;
    }
}
