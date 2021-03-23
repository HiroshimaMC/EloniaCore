<?php


namespace EloniaCore\EloniaSkyBlock\Commands\args;


use EloniaCore\EloniaSkyBlock\Commands\CommandMap;
use EloniaCore\EloniaSkyBlock\Commands\Elonien;
use EloniaCore\EloniaSkyBlock\Commands\SkyblockCommand;
use EloniaCore\EloniaSkyBlock\Skyblock;

class HelpCommand extends SkyblockCommand
{
    /**
     * @var CommandMap
     */
    private CommandMap $map;

    public function __construct(CommandMap $map)
    {
        $this->map = $map;
    }
    public function getName(): string
    {
        return "help";
    }

    public function getAliases(): array
    {
        return ["?", "aide"];
    }

    public function onCommand(Elonien $elonien, array $args): void
    {
        Skyblock::getSkyblock()->getFormManager()->sendForm("HELP-UI");
    }

}