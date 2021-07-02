<?php


namespace EloniaCore\EloniaModded\Forms;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaSkyBlock\Skyblock;
use libs\jojoe77777\FormAPI\SimpleForm;
use pocketmine\item\Item;
use pocketmine\Player;

class Forge
{
    public static function Forge(Player $player): void
    {
        $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
        $elonienRank = $elonien->getIsland()->getRank();
        if ($elonienRank === "Wizard" or $elonienRank === "Legend") {
            $form = new SimpleForm(function (Player $player, ?int $data) {
                if (!isset($data)) return;
                switch ($data) {
                    case 0:
                        self::Alimenter($player);
                        break;
                    case 1:
                        self::ListItem($player);
                        break;
                    case 2:
                        self::Assembler($player);
                        break;
                    case 3:
                        self::Upgrade($player);
                }
            });
            $manager = EloniaCore::getInstance()->getModded()->getForge();
            $alimenter = $manager->getLavaBucket($player);
            $status = $manager->getStatus($player);
            $craft = "10"; // soon
            $lvl = $manager->getForgeAmelioration($player);
            $form->setTitle("Forge");
            $form->addButton("Alimenter la forge\n§8$alimenter/5 sceau de lave");
            $form->addButton("Fondre un fragment\n§8$status");
            $form->addButton("Assembler un item\n§8$craft assemblage disponible");
            $form->addButton("Améliorer la forge\n§8Niveau(x) $lvl");
            $form->addButton("§4Quitter");
            $form->sendToPlayer($player);
        }else{
            $player->sendMessage("§f[§gE§f] Vous devez posséder minimum le rand Wizard pour utiliser la forge !");
        }
    }

    private static function Alimenter(Player $player): void
    {
        $manager = EloniaCore::getInstance()->getModded()->getForge();
        $bucket = false;
        if ($manager->getLavaBucket($player) < 5) {
            foreach ($player->getInventory()->getContents(false) as $item) {
                if ($item->getId() === Item::BUCKET && $item->getDamage() === 10) $bucket = true;
            }
            if ($bucket) {
                $player->getInventory()->removeItem(Item::get(Item::BUCKET, 10,1));
                $manager->addLavaBucket($player);
                $player->sendMessage("§f[§gE§f] Vous avez ajouté un sceau de lave à la forge !");
            } else {
                $player->sendMessage("§f[§gE§f] Vous n'avez aucun seau de lave pour alimenter la forge !");
            }
        }else{
            $player->sendMessage("§f[§gE§f] Vous avez déjà mis le maximum de sceau possible !");
        }
    }

    private static function ListItem(Player $player): void
    {
        $manager = EloniaCore::getInstance()->getModded()->getForge();
        $form = new SimpleForm(function (Player $player, $data = null) use($manager){
           if ($data === null) return;
           switch ($data) {
               case "smelt":
                   if (count($manager->getItemLoad($player))+count($manager->getItemDone($player)) < $manager->getUpgrade($player)["count"]) {
                       if ($manager->getLavaBucket($player) === 5) {
                           $player->getInventory()->removeItem(Item::get(Item::NAUTILUS_SHELL));
                           $manager->addItemLoad($player);
                           $player->sendMessage("§f[§gE§f] Votre fragment de mercure est entrain de fondre dans la forge !");
                       }else $player->sendMessage("§f[§gE§f] La forge n'est pas suffisamment alimenter !");
                   }else $player->sendMessage("§f[§gE§f] Vous avez déjà mis un maximum de chose dans la forge !");
                   break;
               default:
                   $decompose = explode(":", $data);
                   if ($decompose[0] === "done") {
                       $player->getInventory()->addItem(new Item(Item::RABBIT_FOOT, 0));
                       $player->sendMessage("§f[§gE§f] Vous avez récupérez votre Goutte de Mercure");
                       $manager->removeItemDone($player, $manager->getItemDone($player)[$decompose[1]]);
                   } else {
                       $item = $manager->getItemLoad($player)[$decompose[1]];
                       $time = $manager->getTimeRemaining($player, $item);
                       $player->sendMessage("§f[§gE§f] Votre item n'est pas encore prêt, merci d'attendre encore $time minutes.");
                   }
                   break;
           }
        });
        $form->setTitle("Forge - Items");
        $form->addButton("Fondre un fragment", -1, "", "smelt");
        $int = 0;
        foreach ($manager->getItemDone($player) as $index => $time){
            $form->addButton("Goutte de Mercure\n§8Récupérer", -1, "", "done:$int");
            $int++;
        }
        foreach ($manager->getItemLoad($player) as $index => $time){
            $timeRemaining = $manager->getTimeRemaining($player, $time);
            $form->addButton("Fragment de Mercure\n§8$timeRemaining minutes restante", -1, "", "load:$int");
            $int++;
        }
        $form->sendToPlayer($player);
    }

    private static function Assembler(Player $player): void
    {
        $manager = EloniaCore::getInstance()->getModded()->getForge();
        $form = new SimpleForm(function (Player $player, $data = null)use($manager){
            if ($data ===  null) return;
            self::Craft($player, $data);
        });
        $form->setTitle("Forge - Assembler");
        foreach ($manager->getAssemblagesCrafts() as $index => $value){
            $form->addButton($value, -1, "", $index);
        }
        $form->sendToPlayer($player);
    }

    private static function Craft(Player $player, $data): void
    {
        $dataCraft = $data;
        $manager = EloniaCore::getInstance()->getModded()->getForge();
        $form = new SimpleForm(function (Player $player, $data = null) use($manager, $dataCraft){
            if ($data === null) return;
            switch ($data){
                case "assembler":
                    if ($manager->getLavaBucket($player) === 5) {
                        $manager->AssembleItem($player, $dataCraft);
                    }else $player->sendMessage("§f[§gE§f] La forge n'est pas suffisamment alimenter !");
                    break;
                case "take":
                    $manager->sendAssemblage($player, $dataCraft);
            }
        });
        $info = $manager->getAssemblageContent($player, $dataCraft);
        $form->setTitle("Forge - Assembler");
        if ($info["status"] === false) {
            $form->setContent("§gItem final: §f{$info["name"]}\n§gItems nécessaire: §f{$info["necessity"]}\n§gTemps: §f{$info["time"]} minutes");
            $form->addButton("Assembler", -1, "", "assembler");

        }else{
            if ($info["time"] > time()) {
                $times = $manager->getTimeRemaining($player, $info["time"]);
                $form->setContent("Cet item est en préparation, il sera prêt dans $times minutes.");
            }else{
                $form->setContent("Votre Item est prêt ! Récupérez le.");
                $form->addButton("Récupérer", -1, "", "take");
            }
        }
        $form->addButton("§4Quitter", -1, "", "quit");
        $form->sendToPlayer($player);
    }

    private static function Upgrade(Player $player)
    {
        $manager = EloniaCore::getInstance()->getModded()->getForge();
        if ($manager->getForgeAmelioration($player) !== 4){
            $form = new SimpleForm(function (Player $player, ?int $data) use ($manager) {
                if (!isset($data)) return;
                switch ($data) {
                    case 0:
                        $manager->upgrade($player);
                        break;
                }
            });
            $info = $manager->getInfoUpgrade($player);
            $price = $info["price"];
            $amount = $info["nombre"];
            $newtime = $info["time"];
            $form->setTitle("Améliorer la forge");
            $form->setContent("§7Pour améliorer la forge il vous faudra: \n§g{$price}\n§7Vous pourrez mettre jusqu'à §g{$amount}§7 fragments en même temp et le temp de fonte diminuera à {$newtime} minutes.");
            $form->addButton("Améliorer");
            $form->addButton("Quitter");
            $form->sendToPlayer($player);
        }else $player->sendMessage("§f[§gE§f] Vous avez déjà atteint le niveau maximum.");
    }
}