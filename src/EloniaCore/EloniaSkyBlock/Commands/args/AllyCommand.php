<?php


namespace EloniaCore\EloniaSkyBlock\Commands\args;


use EloniaCore\EloniaSkyBlock\Commands\CommandMap;
use EloniaCore\EloniaSkyBlock\Commands\SkyblockCommand;
use EloniaCore\EloniaSkyBlock\Entities\elonien\Elonien;
use EloniaCore\EloniaSkyBlock\Forms\Ally;
use EloniaCore\EloniaSkyBlock\Forms\Bank;
use EloniaCore\EloniaSkyBlock\Skyblock;

class AllyCommand extends SkyblockCommand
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
        return "ally";
    }

    public function getAliases(): array
    {
        return ["ally"];
    }

    public function onCommand(Elonien $elonien, array $args): void
    {
        if ($elonien->hasIsland()){
            if (!$elonien->getIsland()->hasAlly()) {
                Ally::Ally($elonien->getPlayer(), $elonien->getIsland());
            }else{
                Ally::hasAlly($elonien->getPlayer(), $elonien->getIsland());
            }
        }else{
            $elonien->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "NEED-ISLAND"));
        }
    }

}