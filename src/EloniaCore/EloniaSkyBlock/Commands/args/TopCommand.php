<?php


namespace EloniaCore\EloniaSkyBlock\Commands\args;


use EloniaCore\EloniaSkyBlock\Commands\CommandMap;
use EloniaCore\EloniaSkyBlock\Commands\SkyblockCommand;
use EloniaCore\EloniaSkyBlock\Entities\elonien\Elonien;
use EloniaCore\EloniaSkyBlock\Forms\Top;
use EloniaCore\EloniaSkyBlock\Skyblock;

class TopCommand extends SkyblockCommand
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
        return "top";
    }

    public function getAliases(): array
    {
        return ["topbank", "topblock"];
    }

    public function onCommand(Elonien $elonien, array $args): void
    {
        Top::Top($elonien->getPlayer());
    }
}