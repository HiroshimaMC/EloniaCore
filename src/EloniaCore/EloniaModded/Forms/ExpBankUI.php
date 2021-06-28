<?php


namespace EloniaCore\EloniaModded\Forms;


use EloniaCore\EloniaModded\Tiles\ExpBankTile;
use libs\jojoe77777\FormAPI\CustomForm;
use libs\jojoe77777\FormAPI\SimpleForm;
use pocketmine\item\Item;
use pocketmine\Player;

class ExpBankUI
{
    public static function Main(Player $player, ExpBankTile $tile): void
    {
        $form = new SimpleForm(function (Player $player, ?int $data)use($tile){
           if (!isset($data)) return;
           switch ($data){
               case 0:
                   self::deposit($player, $tile);
                   break;
               case 1:
                   self::take($player, $tile);
                   break;
               case 2:
                   self::transform($player, $tile);
                   break;
           }
        });
        $amount = $tile->getExpAmount();
        $form->setTitle("ExpBank");
        $form->setContent("Cet ExpBank contient {$amount} niveau d'expérience.");
        $form->addButton("Déposer de l'expérience");
        $form->addButton("Récupérer de l'expérience");
        $form->addButton("Transformer de l'expérience");
        $form->addButton("§4Quitter");
        $form->sendToPlayer($player);
    }

    private static function deposit(Player $player, ExpBankTile $tile): void
    {
        if ($player->getXpLevel() !== 0){
            $form = new CustomForm(function (Player $player, $data = null)use($tile){
                if (is_null($data)) return;
                if ($data[1] !== null){
                    $player->subtractXpLevels((int)$data[1]);
                    $tile->addExpAMount((int)$data[1]);
                    $player->sendMessage("§f[§gE§f] Vous avez ajouté $data[1] niveau(x) d'expérience.");
                }
            });
            $max = $player->getXpLevel();
            $form->setTitle("Déposer - ExpBank");
            $form->addLabel("Sélectionnez la quantité d'expérience que vous voulez déposer.");
            $form->addSlider("Quantité", 1, $max);
            $form->sendToPlayer($player);
        }else{
            $player->sendMessage("§f[§gE§f] Vous n'avez pas assez d'expérience pour en déposer.");
        }
    }

    private static function take(Player $player, ExpBankTile $tile): void
    {
        if ($tile->getExpAmount() !== 0){
            $form = new CustomForm(function (Player $player, $data = null) use ($tile) {
                if (is_null($data)) return;
                if ($data[1] !== null) {
                    $tile->removeExpAmount((int)$data[1]);
                    $player->addXpLevels((int)$data[1]);
                    $player->sendMessage("§f[§gE§f] Vous avez récupéré $data[1] niveau(x) d'expérience.");
                }
            });
            $max = $tile->getExpAmount();
            $form->setTitle("Récupérer - ExpBank");
            $form->addLabel("Sélectionnez la quantité d'expérience que vous voulez récupérer.");
            $form->addSlider("Quantité", 1, $max);
            $form->sendToPlayer($player);
        }else{
            $player->sendMessage("§f[§gE§f] Cet ExpBank ne contient aucun niveau d'expérience.");
        }
    }

    private static function transform(Player $player, ExpBankTile $tile): void
    {
        if ($tile->getExpAmount() !== 0){
            $form = new CustomForm(function (Player $player, $data = null) use ($tile) {
                if (is_null($data)) return;
                if ($data[1] !== null) {
                    $tile->removeExpAmount((int)$data[1]);
                    $xpBottle = Item::get(Item::EXPERIENCE_BOTTLE, 0, 1);
                    $xpBottle->setCustomName("§fBouteille d'expérience §a({$data[1]})");
                    $player->getInventory()->addItem($xpBottle);
                    $player->sendMessage("§f[§gE§f] Vous avez transformé $data[1] niveau(x) d'expérience en une seule bouteille d'expérience.");
                }
            });
            $max = $tile->getExpAmount();
            $form->setTitle("Transformer - ExpBank");
            $form->addLabel("Sélectionnez la quantité d'expérience que vous voulez transformer en bouteille d'expérience.");
            $form->addSlider("Quantité", 1, $max);
            $form->sendToPlayer($player);
        }else{
            $player->sendMessage("§f[§gE§f] Cet ExpBank ne contient aucun niveau d'expérience.");
        }
    }


}