<?php


namespace EloniaCore\EloniaModded\Forms;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaModded\Tiles\ChestTile;
use EloniaCore\EloniaModded\Tiles\FertileTile;
use EloniaCore\EloniaModded\Tiles\TotemTile;
use libs\jojoe77777\FormAPI\CustomForm;
use libs\jojoe77777\FormAPI\SimpleForm;
use pocketmine\block\SoulSand;
use pocketmine\item\Item;
use pocketmine\item\RottenFlesh;
use pocketmine\Player;

class FarmUI
{
    public static function FarmeurChest(Player $player, ChestTile $tile): void
    {
        if ($tile->getUpgrade() < 4){
            $manager = EloniaCore::getInstance()->getModded()->getFarm();
            $form = new SimpleForm(function (Player $player, ?int $data) use ($manager, $tile) {
                if (!isset($data)) return;
                switch ($data) {
                    case 0:
                        $manager->upgrade($player, $tile);
                        break;
                }
            });
            $info = $manager->getUpgrade($tile);
            $price = $info["price"];
            $limit = $info["limit"];
            $recolt = $info["recolt"];
            $form->setTitle("Améliorer votre coffre du fermier");
            $form->setContent("§7Pour améliorer votre coffre du fermier il vous faudra: \n§g{$price}\n§7La portée de votre coffre sera §g{$limit} §7par §g{$limit} §7et vous débloquerez la récolte des §7$recolt");
            $form->addButton("Améliorer");
            $form->addButton("Quitter");
            $form->sendToPlayer($player);
        }else $player->sendMessage("§f[§gE§f] Vous avez déjà atteint le niveau maximum.");
    }

    public static function Totem(Player $player, TotemTile $tile)
    {
        if($tile->getUpgrade() < 4){
            $manager = EloniaCore::getInstance()->getModded()->getFarm();
            $form = new SimpleForm(function (Player $player, ?int $data) use ($manager, $tile) {
                if (!isset($data)) return;
                switch ($data) {
                    case 0:
                        $manager->upgradeTotem($player, $tile);
                        break;
                }
            });
            $info = $manager->getUpgradeTotem($tile);
            $price = $info["price"];
            $limit = $info["limit"];
            $recolt = $info["recolt"];
            $form->setTitle("Améliorer votre totem de farm");
            $form->setContent("§7Pour améliorer votre totem il vous faudra: \n§g{$price}\n§7La portée de votre totem sera §g{$limit} §7par §g{$limit} §7et vous débloquerez la pousse des §7$recolt");
            $form->addButton("Améliorer");
            $form->addButton("Quitter");
            $form->sendToPlayer($player);
        }else $player->sendMessage("§f[§gE§f] Vous avez déjà atteint le niveau maximum.");
    }

    public static function Fertile(Player $player, FertileTile $tile): void
    {
        $form = new SimpleForm(function (Player $player, ?int $data) use ($tile) {
            if (!isset($data)) return;
            switch ($data) {
                case 0:
                    self::addRotten($player, $tile);
                    break;
            }
        });
        $amount = $tile->getRottenFlesh();
        $calcul = 15000-$amount;
        $form->setTitle("Contenue de cette terre");
        $form->setContent("§7Votre terre contient §g{$amount} §7chair putréfiée sur §g15000, §7elle pourra se transformer dans §g{$calcul} §7chair putréfiée.\n§7Chance qu'elle se putréfie: §g1 §7chance sur §g3.");
        $form->addButton("Ajouter de la chair putréfiée");
        $form->addButton("Quitter");
        $form->sendToPlayer($player);
    }

    private static function addRotten(Player $player, FertileTile $tile)
    {
        $max = 0;
        $status = false;
        foreach($player->getInventory()->getContents(false) as $item){
            if ($item instanceof RottenFlesh) {
                $status = true;
                $max = $max+$item->getCount();
            }
        }
        if ($status){
            $form = new CustomForm(function (Player $player, $data) use($tile, $max){
                if (is_null($data)) return;
                if ($data[1] !== null){
                    $player->getInventory()->removeItem(Item::get(Item::ROTTEN_FLESH, 0, (int)$data[1]));
                    $tile->setRottenFlesh($tile->getRottenFlesh()+$data[1]);
                    $player->sendMessage("§f[§gE§f] Vous avez ajouté $data[1] chair putréfiée.");
                    if ($tile->getRottenFlesh() >= 15000){
                        if (mt_rand(0,3) === 1){
                            $tile->getLevel()->setBlock($tile, new SoulSand());
                            $player->sendMessage("§dPouf ! Votre terre c'est transformée en terre fertile !");
                            $tile->close();
                        }else{
                            $player->sendMessage("§cMalheureusement votre terre n'a pas voulus se transformer ...");
                            $tile->setRottenFlesh(0);
                        }
                    }
                }
            });
            $form->setTitle("Ajouter de la chair putréfiée");
            $form->addLabel("Sélectionnez la quantité que vous voulez ajoutez.");
            $form->addSlider("Quantité", 0, $max);
            $form->sendToPlayer($player);
        }else{
            $player->sendMessage("§f[§gE§f] Vous n'avez aucune chair putréfiée dans votre inventaire.");
        }
    }
}