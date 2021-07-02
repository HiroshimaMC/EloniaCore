<?php


namespace EloniaCore\EloniaEssential\Commands;


use EloniaCore\EloniaCore;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\item\Armor;
use pocketmine\item\Tool;
use pocketmine\Player;

class RepairCommand extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("repair", $core);
        $this->setPermission("repair.cmd");
        $this->setDescription("Répare l'item dans votre main");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            if (EloniaCore::getInstance()->getGroups()->hasPermission($sender, "repair.cmd")) {
                $slot = $sender->getInventory()->getHeldItemIndex();
                $item = $sender->getInventory()->getItem($slot);
                if ($item instanceof Tool || $item instanceof Armor){
                    $sender->getInventory()->setItem($slot, $item->setDamage(0));
                    $sender->sendMessage("§f[§gE§f] Votre item a été réparée.");
                }else $sender->sendMessage("§f[§gE§f] Cet item n'est pas réparable.");
            } else $sender->sendMessage(EloniaCore::VIP_PERM);
        }else $sender->sendMessage(EloniaCore::CONSOLE);
    }

}