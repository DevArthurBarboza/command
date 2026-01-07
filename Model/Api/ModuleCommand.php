<?php

namespace Arthur\Command\Model\Api;

use Arthur\Command\Api\ModuleCommandInterface;
use Arthur\Command\Model\Command\ModuleCommandInvoker;

class ModuleCommand implements ModuleCommandInterface
{
    private $invoker;

    public function __construct(ModuleCommandInvoker $invoker)
    {
        $this->invoker = $invoker;
    }

    public function execute(string $module, string $action): bool
    {
        return $this->invoker->run($module, $action);
    }
}
