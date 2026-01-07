<?php

namespace Arthur\Command\Model\Command;

class ModuleCommandInvoker
{
    private $enable;
    private $disable;

    public function __construct(
        EnableModuleCommand $enable,
        DisableModuleCommand $disable
    ) {
        $this->enable = $enable;
        $this->disable = $disable;
    }

    public function run(string $module, string $action): bool
    {
        if ($action === 'enable') {
            return $this->enable->execute($module);
        }

        if ($action === 'disable') {
            return $this->disable->execute($module);
        }

        return false;
    }
}
