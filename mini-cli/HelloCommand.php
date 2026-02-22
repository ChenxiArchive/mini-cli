<?php
class HelloCommand extends Command
{
    protected LoggerInterface $logger;

    public function __construct(LoggerInterface $logger)
    {
        $this->logger = $logger;
    }

    public function getName(): string
    {
        return 'hello';
    }

    public function execute(array $argv): void
    {
        Log::log("Hello CLI Framework");
    }
}
