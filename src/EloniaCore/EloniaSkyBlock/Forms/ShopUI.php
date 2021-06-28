<?php


namespace EloniaCore\EloniaSkyBlock\Forms;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaSkyBlock\Utils\ShopManager;
use libs\jojoe77777\FormAPI\CustomForm;
use libs\jojoe77777\FormAPI\SimpleForm;
use pocketmine\Player;

class ShopUI
{
    public static function main(Player $player): void
    {
        $form = new SimpleForm(function (Player $player, $data = null){
            if (is_null($data)) return;
            self::ListItemByCategory($player, $data);
        });
        $form->setTitle("Elonia - Shop");
        foreach (ShopManager::getCategory() as $category){
            $form->addButton($category, -1, "", strtolower($category));
        }
        $form->sendToPlayer($player);
    }

    private static function ListItemByCategory(Player $player, string $category): void
    {
        $categoryItem = ShopManager::getCategoryByName($category);
        $form = new SimpleForm(function (Player $player, $data = null){
            if (is_null($data)) return;
            $decode = ShopManager::decodeItem($data);
            if ($decode["unlock"] <= ShopManager::getAvancedFor($player, $decode["id"], $decode["meta"])){
                self::BuySellItem($player, $data);
            }else $player->sendMessage("§f[§gE§f] Vous n'avez pas encore débloqué cette item dans la vente.");
        });
        $form->setTitle("Shop - $category");
        foreach ($categoryItem as $item){
            $decode = ShopManager::decodeItem($item);
            $advanced = ShopManager::getAvancedFor($player, $decode["id"], $decode["meta"]);
            if ($decode["unlock"] <= $advanced) {
                $form->addButton($decode["name"] . "\n" . "§a{$decode["buy"]} §7|§c{$decode["sell"]}", -1, "", $item);
            }else{
                $form->addButton($decode["name"] . "\n" . "§c$advanced/{$decode["unlock"]}", -1, "", $item);
            }
        }
        $form->sendToPlayer($player);
    }

    private static function BuySellItem(Player $player, $data)
    {
        $item = ShopManager::decodeItem($data);
        $form = new CustomForm(function (Player $player, $data = null)use($item){
            if (isset($data[1]) && isset($data[2])) {
                ShopManager::transaction($player, $item, (bool)$data[1], (int)$data[2]);
            }else return;
        });
        $form->setTitle("Elonia - Shop");
        $form->addLabel("§gItem:§f {$item["name"]}\n§gPrix:§f {$item["buy"]}/u\n§gVente:§f {$item["sell"]}/u");
        $form->addToggle("Acheter/Vendre", false);
        $form->addSlider("Quantité", 1, 10000, -1, 1);
        $form->sendToPlayer($player);
    }
}