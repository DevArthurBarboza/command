<?php

namespace Arthur\Command\Console\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Arthur\Command\Model\Command\ModuleCommandInvoker;

class ModuleToggleCommand extends Command
{
    protected static $defaultName = 'arthur:module:toggle';

    private $invoker;

    public function __construct(ModuleCommandInvoker $invoker)
    {
        parent::__construct();
        $this->invoker = $invoker;
    }

    protected function configure()
    {
        $this->addArgument('module', InputArgument::REQUIRED);
        $this->addArgument('action', InputArgument::REQUIRED);
    }

    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $result = $this->invoker->run(
            $input->getArgument('module'),
            $input->getArgument('action')
        );

        return $result ? 0 : 1;
    }
}
