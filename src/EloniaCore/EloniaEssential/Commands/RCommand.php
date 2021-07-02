<?php


namespace EloniaCore\EloniaEssential\Commands;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaEssential\Essential;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\Player;
use pocketmine\Server;

class RCommand extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("r", $core);
        $this->setDescription("Répond au dernier message privé.");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if($sender instanceof Player){
            if (isset(Essential::$msg[$sender->getName()])){
                if (isset($args[0])) {
                    $receiver = Server::getInstance()->getPlayer(Essential::$msg[$sender->getName()]);
                    if ($receiver instanceof Player) {
                        $msg = implode(" ", $args);
                        Server::getInstance()->dispatchCommand($sender, "msg {$receiver->getName()} $msg");
                    } else $sender->sendMessage("§f[§gE§f] Ce joueur n'est plus connecté au serveur.");
                }else $sender->sendMessage("§f[§gE§f] Vous n'avez aucun message a envoyer.");
            }else $sender->sendMessage("§f[§gE§f] Vous n'avez aucun message privé a qui répondre.");
        }else $sender->sendMessage(EloniaCore::CONSOLE);
    }
}