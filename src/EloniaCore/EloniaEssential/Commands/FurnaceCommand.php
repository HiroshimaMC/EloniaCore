<?php


namespace EloniaCore\EloniaEssential\Commands;


use EloniaCore\EloniaCore;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\item\Item;
use pocketmine\Player;
use pocketmine\plugin\Plugin;
use pocketmine\Server;

class FurnaceCommand extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("furnace", $core);
        $this->setDescription("Cuit l'item dans votre main");
        $this->setPermission("furnace.cmd");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            if (EloniaCore::getInstance()->getGroups()->hasPermission($sender, "furnace.cmd")){
                $slot = $sender->getInventory()->getHeldItemIndex();
                $item = $sender->getInventory()->getItem($slot);
                $this->smelt($item, $slot, $sender);
            }
        }else $sender->sendMessage(EloniaCore::CONSOLE);
    }

    private function smelt(Item $item, int $slot, Player $player): void
    {
        $recipe = Server::getInstance()->getCraftingManager()->matchFurnaceRecipe($item);
        if ($recipe != null && $item->getId() !== 337){
            $result = $recipe->getResult()->setCount($item->getCount());
            $player->getInventory()->setItem($slot, $result);
            $player->sendMessage("§f[§gE§f] Votre item a été cuit.");
        }else $player->sendMessage("§f[§gE§f] Votre item ne peux pas être cuit.");
    }
}