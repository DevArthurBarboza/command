<?php

namespace Arthur\Command\Model\Command;

use Magento\Framework\Module\Status;

class DisableModuleCommand implements CommandInterface
{
    private $status;

    public function __construct(Status $status)
    {
        $this->status = $status;
    }

    public function execute(string $module): bool
    {
        $this->status->setIsEnabled(false, [$module]);
        return true;
    }
}
