<?php

namespace Arthur\Command\Api;

interface ModuleCommandInterface
{
    public function execute(string $module, string $action): bool;
}
