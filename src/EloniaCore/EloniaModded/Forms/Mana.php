<?php


namespace EloniaCore\EloniaModded\Forms;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaModded\Items\Food\ManaBucket;
use libs\jojoe77777\FormAPI\CustomForm;
use libs\jojoe77777\FormAPI\SimpleForm;
use pocketmine\item\Item;
use pocketmine\Player;

class Mana
{
    public static function Main(Player $player): void
    {
        $form = new SimpleForm(function (Player $player, ?int $data){
            if (!isset($data)) return;
            switch ($data){
                case 0:
                    self::TakeItem($player);
                    break;
                case 1:
                    self::ReloadItem($player);
                    break;
                case 2:
                    self::TakeMana($player);
                    break;
            }
        });
        $manager = EloniaCore::getInstance()->getModded()->getMana();
        $itemDone = count($manager->getItemDone($player));
        $itemLoad = 3-count($manager->getItemLoad($player));
        $form->setTitle("Chaudron de Mana");
        $calcul = $itemDone+count($manager->getItemLoad($player));
        $form->addButton("Récupérer un item\n{$itemDone} items prêt sur {$calcul} items");
        $form->addButton("Recharger un item\n{$itemLoad} place libre");
        $form->addButton("Récupérer du mana\nNécessite un seau vide");
        $form->addButton("§4Quitter");
        $form->sendToPlayer($player);
    }

    private static function TakeItem(Player $player): void
    {
        $manager = EloniaCore::getInstance()->getModded()->getMana();
        $itemDone = count($manager->getItemDone($player));
        $itemLoad = count($manager->getItemLoad($player));
        if ($itemDone !== 0 or $itemLoad !== 0){
            $form = new SimpleForm(function (Player $player, ?int $data) use($manager){
                if ($data === null) return;
                switch ($data){
                    case 0:
                        self::InfoMana($player, 0);
                        break;
                    case 1:
                        self::InfoMana($player, 1);
                        break;
                    case 2:
                        self::InfoMana($player, 2);
                        break;
                    case 3:
                        self::InfoMana($player, 3);
                        break;
                    case 4:
                        self::InfoMana($player, 4);
                        break;
                    case 5:
                        self::InfoMana($player, 5);
                        break;
                }
            });
            $form->setTitle("Chaudron - Récupérer un item");
            foreach ($manager->getItemDone($player) as $item){
                $form->addButton($item->getName()."\n§8Terminé");
            }
            foreach ($manager->getItemLoad($player) as $item){
                $time = $manager->getTimeRemaining($player, $item);
                $form->addButton($item->getName()."\n§8{$time} minutes restante");
            }
            $form->sendToPlayer($player);
        }else{
            $player->sendMessage("[§gE§f] Vous n'avez aucun items qui a terminé de se rechargez.");
        }
    }

    private static function ReloadItem(Player $player): void
    {
        $step = false;
        foreach ($player->getInventory()->getContents(false) as $item) {
            if ($item->getId() === Item::GOLD_SHOVEL && $item->getDamage() === 0) $step = true;
        }
        $manager = EloniaCore::getInstance()->getModded()->getMana();
        $itemLoad = count($manager->getItemLoad($player));
        if($step === true) {
            if ($itemLoad < 3) {
                $form = new CustomForm(function (Player $player, $data) use ($manager) {
                    if ($data === null) return;
                    if ($data[0] !== null) {
                        $items = [];
                        $count = 0;
                        foreach ($player->getInventory()->getContents(false) as $item) {
                            if ($item->getId() === Item::GOLD_SHOVEL) $items[$count] = $item;
                            $count++;
                        }
                        $ItemLoad = $items[$data[0]];
                        $player->getInventory()->remove($ItemLoad);
                        $manager->addItemLoad($player, $ItemLoad);
                    }
                });
                $items = [];
                foreach ($player->getInventory()->getContents(false) as $item) {
                    if ($item->getId() === Item::GOLD_SHOVEL) $items[] = $item->getName();
                }
                $form->setTitle("Chaudron - Recharger un item");
                $form->addDropdown("Items à recharger", $items);
                $form->sendToPlayer($player);
            } else {
                $player->sendMessage("[§gE§f] Vous avez déjà mis le maximum d'item !");
            }
        }else{
            $player->sendMessage("[§gE§f] Vous n'avez aucun item qui peut se recharger.");
        }
    }

    private static function TakeMana(Player $player): void
    {
        $manager = EloniaCore::getInstance()->getModded()->getMana();
        $bucket = false;
        foreach ($player->getInventory()->getContents(false) as $item) {
            if ($item->getId() === Item::BUCKET && $item->getDamage() === 0) $bucket = true;
        }
        if ($bucket === true){
            if (!$manager->checkFillBucket($player)){
                foreach ($player->getInventory()->getContents(false) as $item) {
                    if ($item->getId() === Item::BUCKET && $item->getDamage() === 0){
                        $player->getInventory()->remove($item);
                        $manaBucket = new ManaBucket();
                        $player->getInventory()->addItem($manaBucket);
                        $manager->addToCoolDown($player);
                        $player->sendMessage("§f[§gE§f] Votre sceau a été remplit de mana !");
                    }
                }
            }else{
                $time = $manager->getTimeRemainingCooldown($player)["minute"];
                $player->sendMessage("§f[§gE§f] Vous devez attendre encore {$time} minutes avant de pouvoir remplir un sceau.");
            }
        }else{
            $player->sendMessage("§f[§gE§f] Vous avez besoin d'un seau vide !");
        }
    }

    private static function InfoMana(Player $player, int $number): void
    {
        $items = [];
        $count = 0;
        $manager = EloniaCore::getInstance()->getModded()->getMana();
        if (count($manager->getItemDone($player)) !== 0) {
            foreach ($manager->getItemDone($player) as $item) {
                $items[$count] = $item;
                $count++;
            }
            foreach ($manager->getItemLoad($player) as $item) {
                $count++;
                $items[$count] = $item;
            }
        }else{
            foreach ($manager->getItemLoad($player) as $item) {
                $items[$count] = $item;
                $count++;
            }
        }
        $itemtarget = $items[$number];
        $form = new SimpleForm(function (Player $player, $data = null) use($itemtarget, $manager){
            if ($data === null) return;
            if ($data === "take"){
                $manager->removeItemDone($player, $itemtarget);
                $player->getInventory()->addItem($itemtarget);
                $manager->setHammerUse($player);
                $player->sendMessage("[§gE§f] Vous avez récupérer votre Marteau !");
            }
        });
        $name = $itemtarget->getName();
        $timepure = $manager->getTimeRemaining($player, $itemtarget);
        if ($timepure === 0){
            $time = "Terminé";
        }else{
            $time = $timepure;
        }
        $form->setTitle("Chaudron - {$name}");
        $form->setContent("§gItem: §f{$name}\n§gTemp Restant:§f {$time} minutes");
        if ($timepure === 0){
            $form->addButton("Récupérer", -1, "", "take");
        }else{
            $form->addButton("Quitter", -1, "", "quit");
        }
        $form->sendToPlayer($player);
    }

}