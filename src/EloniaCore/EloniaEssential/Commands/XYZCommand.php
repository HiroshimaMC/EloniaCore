<?php


namespace EloniaCore\EloniaEssential\Commands;


use EloniaCore\EloniaCore;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\network\mcpe\protocol\GameRulesChangedPacket;
use pocketmine\Player;
use pocketmine\plugin\Plugin;

class XYZCommand extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("xyz", $core);
        $this->setDescription("Activer/Désactiver les coordonnées");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            if (isset($args[0])){
                switch ($args[0]){
                    case "on":
                        $pk = new GameRulesChangedPacket();
                        $pk->gameRules = ["showcoordinates" => [1, true]];
                        $sender->dataPacket($pk);
                        $sender->sendMessage("§f[§gE§f] Les coordonnées ont été activer");
                        break;
                    case "off":
                        $pk = new GameRulesChangedPacket();
                        $pk->gameRules = ["showcoordinates" => [1, false]];
                        $sender->dataPacket($pk);
                        $sender->sendMessage("§f[§gE§f] Les coordonnées ont été désactiver");
                }
            }else $sender->sendMessage("§f[§gE§f] Utilisez /xyz on|off");
        }else $sender->sendMessage(EloniaCore::CONSOLE);
    }
}