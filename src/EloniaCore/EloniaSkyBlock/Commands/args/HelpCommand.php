<?php


namespace EloniaCore\EloniaSkyBlock\Commands\args;


use EloniaCore\EloniaSkyBlock\Commands\CommandMap;
use EloniaCore\EloniaSkyBlock\Commands\SkyblockCommand;
use EloniaCore\EloniaSkyBlock\Entities\elonien\Elonien;
use EloniaCore\EloniaSkyBlock\Forms\MainUI;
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
        MainUI::HelpUI($elonien->getPlayer());
    }

}