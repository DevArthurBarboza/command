<?php

namespace Arthur\Command\Model\Command;

interface CommandInterface
{
    public function execute(string $module): bool;
}
