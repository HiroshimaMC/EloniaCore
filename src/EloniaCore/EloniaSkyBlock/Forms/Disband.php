<?php


namespace EloniaCore\EloniaSkyBlock\Forms;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaSkyBlock\Entities\island\Island;
use EloniaCore\EloniaSkyBlock\Skyblock;
use EloniaCore\EloniaSkyBlock\Utils\IslandFactory;
use libs\jojoe77777\FormAPI\ModalForm;
use pocketmine\Player;

class Disband
{
    public static function Disband(Player $player, Island $island): void
    {
        $form = new ModalForm(function(Player $player, bool $data) use($island) {
            if (!isset($data)) return;
            $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
            if ($data == true) {
                IslandFactory::disbandIsland($island);
            } else {
                $elonien->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "ISLAND-NOT-DISBAND"));
            }
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia - Supression - 1/1");
            $form->setContent("§gÊtes-vous sûr de vouloir supprimer votre île ?\n§gVous ne pourrez pas la récupérer.");
            $form->setButton1("§8Oui");
            $form->setButton2("§8Non");
        }else{
            $form->setTitle("Elonia - Disband your island - 1/1");
            $form->setContent("§gAre you sure you want to delete your island ?\n§gYou won't be able to get it back.");
            $form->setButton1("§8Yes");
            $form->setButton2("§8No");
        }
        $form->sendToPlayer($player);
    }

}