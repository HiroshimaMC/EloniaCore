<?php


namespace EloniaCore\EloniaEssential\Commands;


use EloniaCore\EloniaCore;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\Player;
use pocketmine\plugin\Plugin;
use pocketmine\utils\TextFormat;

class HealCommand extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("heal", $core);
        $this->setDescription("Permet de régénérer sa vie entièrement.");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            if (EloniaCore::getInstance()->getGroups()->hasPermission($sender, "heal.cmd")){
                if(empty($this->cooldown[$sender->getName()])) $this->cooldown[$sender->getName()] = 0;

                if($this->cooldown[$sender->getName()] < time()) {
                    $this->cooldown[$sender->getName()] = time() + 40;
                    $sender->setHealth(20);
                    $sender->sendMessage("§f[§gE§f] Votre vie est désormais pleine !");
                }else{
                    $time = $this->cooldown[$sender->getName()] - time();
                    $sender->sendMessage(TextFormat::RED . "Vous devez encore attendre " . $time . " secondes avant de pouvoir réutiliser cette commande...");
                }
            }else{
                $sender->sendMessage(EloniaCore::VIP_PERM);
            }
        }else{
            $sender->sendMessage(EloniaCore::CONSOLE);
        }
    }
}