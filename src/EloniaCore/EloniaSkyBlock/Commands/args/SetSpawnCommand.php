<?php


namespace EloniaCore\EloniaSkyBlock\Commands\args;


use EloniaCore\EloniaSkyBlock\Commands\CommandMap;
use EloniaCore\EloniaSkyBlock\Commands\SkyblockCommand;
use EloniaCore\EloniaSkyBlock\Entities\elonien\Elonien;
use EloniaCore\EloniaSkyBlock\Skyblock;
use EloniaCore\EloniaSkyBlock\Utils\PermManager;
use EloniaCore\EloniaSkyBlock\Utils\RankIds;

class SetSpawnCommand extends SkyblockCommand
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
        return "setspawn";
    }

    public function getAliases(): array
    {
        return ["setspawn"];
    }

    public function onCommand(Elonien $elonien, array $args): void
    {
        if ($elonien->hasIsland()) {
            if (PermManager::hasPerm($elonien->getPlayer(), "setspawn")){
                if ($elonien->getPlayer()->getLevel() === $elonien->getIsland()->getLevel()){
                    $elonien->getIsland()->setSpawnLocation($elonien->getPlayer());
                    $elonien->getIsland()->sendMessage("§cIslandChat >> §fUn nouveau point d'apparition a été définis !");
                }else{
                    $elonien->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "BAD-LEVEL-SPAWN"));
                }
            }
        } else {
            $elonien->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "YOU-NEED-ISLAND"));
        }
    }
}