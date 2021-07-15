<?php


namespace EloniaCore\EloniaBoss\Commands;


use EloniaCore\EloniaCore;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\Player;
use pocketmine\plugin\Plugin;

class SpawnBossCommand extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("spawnboss", $core);
        $this->setDescription("Spawn l'EloniaBoss");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player) {
            if (EloniaCore::getInstance()->getGroups()->hasPermission($sender, "spawn.boss")) {
                EloniaCore::getInstance()->getBoss()->spawn();
            }
        }else{
         $sender->sendMessage(EloniaCore::CONSOLE);
        }
    }
}