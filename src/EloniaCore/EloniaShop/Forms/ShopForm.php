<?php


namespace EloniaCore\EloniaShop\Forms;


use EloniaCore\EloniaCore;
use libs\jojoe77777\FormAPI\CustomForm;
use libs\jojoe77777\FormAPI\SimpleForm;
use pocketmine\Player;

class ShopForm
{

    public static function Category(Player $player): void
    {
        $manager = EloniaCore::getInstance()->getShop();
        $form = new SimpleForm(function (Player $player, $data = null) {
            if (is_null($data)) return;
            self::ListItemByCategory($player, $data);
        });
        $form->setTitle("Elonia - Shop");
        foreach ($manager->getCategory() as $category){
            $form->addButton($category, -1, "", strtolower($category));
        }
        $form->sendToPlayer($player);
    }

    private static function ListItemByCategory(Player $player, string $category): void
    {
        $manager = EloniaCore::getInstance()->getShop();
        $categoryItem = $manager->getCategoryByName($category);
        $form = new SimpleForm(function (Player $player, $data = null){
            if (is_null($data)) return;
            self::BuySellItem($player, $data);
        });
        $form->setTitle("Shop - $category");
        foreach ($categoryItem as $item){
            $decode = $manager->decodeItem($item);
            $form->addButton($decode["name"]."\n"."§a{$decode["buy"]} §7|§c{$decode["sell"]}", -1, "", $item);
        }
        $form->sendToPlayer($player);
    }

    private static function BuySellItem(Player $player, string $decode): void
    {
        $manager = EloniaCore::getInstance()->getShop();
        $item = $manager->decodeItem($decode);
        $form = new CustomForm(function (Player $player, $data = null)use($manager, $item){
            if (isset($data[1]) && isset($data[2])) {
            	if(is_numeric($data[2])){
            	    if($data[2] > 0){
                        $manager->transaction($player, $item, (bool)$data[1], (int)$data[2]);
                    } else {
                        $player->sendMessage('§cLa quantité doit être supérieur à 0');
                    }

				} else{
            		$player->sendMessage('§cLa quantité doit être un nombre');
				}
            }else return;
        });
        $form->setTitle("Elonia - Shop");
        $form->addLabel("§gItem:§f {$item["name"]}\n§gPrix:§f {$item["buy"]}/u\n§gVente:§f {$item["sell"]}/u");
        $form->addToggle("Acheter/Vendre", false);
        $form->addInput("Quantité", '5, 10,...');
        $form->sendToPlayer($player);
    }
}