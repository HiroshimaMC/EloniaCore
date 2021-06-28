<?php


namespace EloniaCore\EloniaSkyBlock\Commands\args;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaSkyBlock\Commands\CommandMap;
use EloniaCore\EloniaSkyBlock\Commands\SkyblockCommand;
use EloniaCore\EloniaSkyBlock\Entities\elonien\Elonien;
use libs\BlockHorizons\libschematic\Schematic;

class DevCommand extends SkyblockCommand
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
        return "dev";
    }

    public function getAliases(): array
    {
        return ["dev"];
    }

    public function onCommand(Elonien $elonien, array $args): void
    {
        $schematic = new Schematic();
        $target = $elonien->getPlayer()->getPosition();
        $schematic->parse(EloniaCore::getInstance()->getDataFolder()."SkyBlock/data/schem/$args[0].schematic");
        foreach($schematic->blocks() as $block){
            $target->level->setBlock($target->add($block), $block);
        }
    }

}