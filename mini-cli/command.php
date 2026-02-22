<?php

abstract class Command
{
    abstract public function getName(): string;

    abstract public function execute(array $argv): void;
}
