<?php


namespace EloniaCore\EloniaEssential\Commands;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaSkyBlock\Skyblock;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\Player;
use pocketmine\plugin\Plugin;

class NightCommand extends PluginCommand
{

    public function __construct(EloniaCore $core)
    {
        parent::__construct("night", $core);
        $this->setDescription("Définir la nuit sur son île");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            if (EloniaCore::getInstance()->getGroups()->hasPermission($sender, "nuit.cmd")){
                $elonien = EloniaCore::getInstance()->getSkyblock()->getElonienManager()->getElonien($sender);
                if ($elonien->hasIsland()){
                    $elonien->getIsland()->getLevel()->setTime(13000);
                    $elonien->getIsland()->sendMessage("§cIslandChat >>§f Il fait désormais nuit dans votre île !");
                }else{
                    $elonien->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "NEED-ISLAND"));
                }
            }else{
                $sender->sendMessage(EloniaCore::VIP_PERM);
            }
        }else{
            $sender->sendMessage(EloniaCore::CONSOLE);
        }
    }

}