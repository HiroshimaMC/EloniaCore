<?php


namespace EloniaCore\EloniaSkyBlock\Commands\args;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaSkyBlock\Commands\CommandMap;
use EloniaCore\EloniaSkyBlock\Commands\SkyblockCommand;
use EloniaCore\EloniaSkyBlock\Entities\elonien\Elonien;
use EloniaCore\EloniaSkyBlock\Forms\MainUI;
use libs\BlockHorizons\libschematic\Schematic;

class SchematicCommand extends SkyblockCommand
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
        return "schematic";
    }

    public function getAliases(): array
    {
        return ["schem"];
    }

    public function onCommand(Elonien $elonien, array $args): void
    {
        if (EloniaCore::getInstance()->getGroups()->hasPermission($elonien->getPlayer(), "skyblock.admin")) {
            $schematic = new Schematic();
            $target = $elonien->getPlayer()->getPosition();
            $schematic->parse(EloniaCore::getInstance()->getDataFolder() . "SkyBlock/data/schem/$args[0].schematic");
            foreach ($schematic->blocks() as $block) {
                $target->level->setBlock($target->add($block), $block);
            }
        }else{
            MainUI::HelpUI($elonien->getPlayer());
        }
    }

}