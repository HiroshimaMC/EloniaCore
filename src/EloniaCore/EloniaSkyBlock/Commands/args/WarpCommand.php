<?php


namespace EloniaCore\EloniaSkyBlock\Commands\args;


use EloniaCore\EloniaSkyBlock\Commands\CommandMap;
use EloniaCore\EloniaSkyBlock\Commands\SkyblockCommand;
use EloniaCore\EloniaSkyBlock\Entities\elonien\Elonien;
use EloniaCore\EloniaSkyBlock\Forms\Visit;
use EloniaCore\EloniaSkyBlock\Forms\Warps;

class WarpCommand extends SkyblockCommand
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
        return "warps";
    }

    public function getAliases(): array
    {
        return ["warp"];
    }

    public function onCommand(Elonien $elonien, array $args): void
    {
        Warps::Warps($elonien->getPlayer());
    }

}