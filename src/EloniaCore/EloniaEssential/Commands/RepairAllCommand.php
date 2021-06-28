<?php


namespace EloniaCore\EloniaEssential\Commands;


use EloniaCore\EloniaCore;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\item\Armor;
use pocketmine\item\Tool;
use pocketmine\Player;

class RepairAllCommand extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("repairall", $core);
        $this->setPermission("repairall.cmd");
        $this->setDescription("Répare l'item dans votre main");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            if (EloniaCore::getInstance()->getGroups()->hasPermission($sender, "repairall.cmd")) {
                foreach ($sender->getInventory()->getContents() as $slot => $item) {
                    if ($item instanceof Tool || $item instanceof Armor) {
                        $sender->getInventory()->setItem($slot, $item->setDamage(0));
                    }
                }
                $sender->sendMessage("§f[§gE§f] Tout vos items ont été réparée.");
            } else $sender->sendMessage(EloniaCore::VIP_PERM);
        }else $sender->sendMessage(EloniaCore::CONSOLE);
    }
}