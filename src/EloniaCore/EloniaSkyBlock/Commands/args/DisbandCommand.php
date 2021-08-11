<?php


namespace EloniaCore\EloniaSkyBlock\Commands\args;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaSkyBlock\Commands\CommandMap;
use EloniaCore\EloniaSkyBlock\Commands\SkyblockCommand;
use EloniaCore\EloniaSkyBlock\Entities\elonien\Elonien;
use EloniaCore\EloniaSkyBlock\Forms\Disband;
use EloniaCore\EloniaSkyBlock\Skyblock;
use EloniaCore\EloniaSkyBlock\Utils\IslandFactory;

class DisbandCommand extends SkyblockCommand
{
    /**
     * @var CommandMap
     */
    private static $cooldown = [];
    private CommandMap $map;

    public function __construct(CommandMap $map)
    {
        $this->map = $map;
    }
    public function getName(): string
    {
        return "disband";
    }

    public function getAliases(): array
    {
        return ["remove", "del", "delete"];
    }

    public function onCommand(Elonien $elonien, array $args): void
    {
        if($elonien->hasIsland()) {
            if ($this->isFounder($elonien)) {
                if (empty(self::$cooldown[$elonien->getName()]) or self::$cooldown[$elonien->getName()] < time()) {
                    self::$cooldown[$elonien->getName()] = time() + 900;
                    Disband::Disband($elonien->getPlayer(), $elonien->getIsland());
                } else {
                    $time = self::$cooldown[$elonien->getName()] - time();
                    $minuteSec = $time % 86400 % 3600;
                    $minute = floor($minuteSec / 60);
                    $elonien->sendMessage("§f[§gE§f] Vous devez encore attendre $minute pour supprimer votre ile !");
                }
            }else $elonien->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "NOT-PERM"));
        }else $elonien->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "NEED-ISLAND"));
    }
}