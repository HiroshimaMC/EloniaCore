<?php


namespace EloniaCore\EloniaEssential\Commands;


use EloniaCore\EloniaCore;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\item\Item;
use pocketmine\Player;
use pocketmine\plugin\Plugin;
use pocketmine\Server;

class FurnaceAllCommand extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("furnaceall", $core);
        $this->setPermission("furnaceall.cmd");
        $this->setDescription("Cuit le contenue de votre inventaire");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            if (EloniaCore::getInstance()->getGroups()->hasPermission($sender, "furnaceall.cmd")){
                foreach ($sender->getInventory()->getContents() as $slot => $item){
                    $this->smelt($item, $slot, $sender);
                }
                $sender->sendMessage("§f[§gE§f] Tout les items ont été cuits.");
            }else $sender->sendMessage(EloniaCore::VIP_PERM);
        }else $sender->sendMessage(EloniaCore::CONSOLE);
    }

    private function smelt(Item $item, int $slot, Player $player): void
    {
        $recipe = Server::getInstance()->getCraftingManager()->matchFurnaceRecipe($item);
        if ($recipe != null && $item->getId() !== 337){
            $result = $recipe->getResult()->setCount($item->getCount());
            $player->getInventory()->setItem($slot, $result);
        }
    }
}