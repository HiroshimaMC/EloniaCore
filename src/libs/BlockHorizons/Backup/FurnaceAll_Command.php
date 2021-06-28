<?php
namespace KDK\Furnace;

use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\item\ItemIds;
use pocketmine\plugin\PluginBase as Plugin;
use pocketmine\Server;
use pocketmine\Player;
use pocketmine\utils\TextFormat as TF;
use pocketmine\lang\TranslationContainer;
use pocketmine\item\Item;

class FurnaceAll_Command extends Command{

	public function __construct(string $name, Plugin $caller){
		parent::__construct($name,"FurnaceAll - Elonia","/furnaceall", []);
		$this->cl = $caller;
		$this->setPermission("Furnaceall.use");
	}

	public function execute(CommandSender $sender, $command, array $args){
		$pr = $this->cl->prefix;
		if(!$this->testPermission($sender)){
			$sender->sendMessage(new TranslationContainer("commands.generic.permission"));
			return false;
		}
		if(!$sender instanceof Player){
			$sender->sendMessage($pr.TF::RED."Vous ne pouvez utiliser cette commande depuis la console...");
			return;
		}
        $player = $sender;
        for ($i=0; $i < $player->getInventory()->getSize(); ++$i) {
            $item = $player->getInventory()->getItem($i);
            if($item->getId() == ItemIds::GOLDEN_HOE || $item->getId() == ItemIds::GOLDEN_AXE || $item->getId() == ItemIds::GOLDEN_PICKAXE || $item->getId() == ItemIds::GOLDEN_SWORD
                || $item->getId() == ItemIds::GOLDEN_SHOVEL || $item->getId() == ItemIds::GOLD_BOOTS || $item->getId() == ItemIds::GOLD_CHESTPLATE || $item->getId() == ItemIds::GOLDEN_HELMET
                || $item->getId() == ItemIds::GOLDEN_LEGGINGS)
            {
                continue;
            }
            $result = $this->cl->getFurnaceResult($player->getInventory()->getItem($i));
		    if($result != null)
		    {
			    $player->getInventory()->setItem($i, $result);
		    }
        }
		$player->sendMessage($pr.TF::GREEN."Vos items ont été cuit avec succès");
		return true;
	}
}
