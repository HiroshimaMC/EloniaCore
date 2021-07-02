<?php


namespace EloniaCore\commands;


use MongoDB\Driver\Server;
use pocketmine\command\CommandSender;
use pocketmine\command\defaults\VanillaCommand;
use pocketmine\command\utils\InvalidCommandSyntaxException;
use pocketmine\lang\TranslationContainer;
use pocketmine\Player;
use pocketmine\utils\TextFormat;

class TellCommand extends VanillaCommand{

    public function __construct(string $name){
        parent::__construct(
            $name,
            "%pocketmine.command.tell.description",
            "%commands.message.usage",
            ["w", "msg"]
        );
        $this->setPermission("pocketmine.command.tell");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args){
        if(!$this->testPermission($sender)){
            return true;
        }

        if(count($args) < 2){
            throw new InvalidCommandSyntaxException();
        }

        $player = $sender->getServer()->getPlayer(array_shift($args));

        if($player === $sender){
            $sender->sendMessage(new TranslationContainer(TextFormat::RED . "%commands.message.sameTarget"));
            return true;
        }

        if($player instanceof Player){
            $sender->sendMessage("[{$sender->getName()} -> {$player->getDisplayName()}] " . implode(" ", $args));
            $name = $sender instanceof Player ? $sender->getDisplayName() : $sender->getName();
            $player->sendMessage("[$name -> {$player->getName()}] " . implode(" ", $args));
            foreach (\pocketmine\Server::getInstance()->getOnlinePlayers() as $plo){
                if ($plo->hasPermission("tell.view")){
                    $plo->sendMessage("[§eTellView§r] {$sender->getName()} -> {$player->getName()} : " .implode(" ", $args));
                }
            }
        }else{
            $sender->sendMessage(new TranslationContainer("commands.generic.player.notFound"));
        }

        return true;
    }
}