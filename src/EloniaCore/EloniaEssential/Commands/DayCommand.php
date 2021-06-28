<?php


namespace EloniaCore\EloniaEssential\Commands;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaSkyBlock\Skyblock;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\Player;
use pocketmine\plugin\Plugin;

class DayCommand extends PluginCommand
{

    public function __construct(EloniaCore $core)
    {
        parent::__construct("day", $core);
        $this->setDescription("Définir le jour sur son île");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            if (EloniaCore::getInstance()->getGroups()->hasPermission($sender, "day.cmd")){
                $elonien = EloniaCore::getInstance()->getSkyblock()->getElonienManager()->getElonien($sender);
                if ($elonien->hasIsland()){
                    $elonien->getIsland()->getLevel()->setTime(1000);
                    $elonien->getIsland()->sendMessage("§cIslandChat >>§f Il fait désormais jour dans votre île !");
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