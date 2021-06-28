<?php


namespace EloniaCore\EloniaEssential\Commands;


use EloniaCore\EloniaEssential\Essential;
use pocketmine\command\CommandSender;
use pocketmine\command\defaults\VanillaCommand;
use pocketmine\command\utils\InvalidCommandSyntaxException;
use pocketmine\Player;
use pocketmine\Server;

class TellCommand extends VanillaCommand
{
    public function __construct(string $name)
    {
        parent::__construct($name, "Envoie un message privé", "/msg Pseudo", ["msg"]);
        $this->setPermission("pocketmine.command.tell");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if(!$this->testPermission($sender)){
            return true;
        }

        if(count($args) < 2){
            throw new InvalidCommandSyntaxException();
        }

        $player = $sender->getServer()->getPlayer(array_shift($args));

        if($player === $sender){
            $sender->sendMessage("§f[§gE§f] Vous ne pouvez pas envoyer un message à vous même.");
            return true;
        }

        if($player instanceof Player){
            $sender->sendMessage("§c{$sender->getName()} §f-> §c{$player->getDisplayName()} §f>> " . implode(" ", $args));
            $name = $sender instanceof Player ? $sender->getDisplayName() : $sender->getName();
            $player->sendMessage("§c$name §f-> §c{$player->getName()}§f >> " . implode(" ", $args));
            Essential::$msg[$player->getName()] = $sender->getName();
            foreach (Server::getInstance()->getOnlinePlayers() as $plo){
                if ($plo->hasPermission("tell.view")){
                    $plo->sendMessage("[§eTellView§r] {$sender->getName()} -> {$player->getName()} : " .implode(" ", $args));
                }
            }
        }else{
            $sender->sendMessage("§f[§gE§f] Ce joueur n'est pas connecté.");
        }

        return true;
    }
}