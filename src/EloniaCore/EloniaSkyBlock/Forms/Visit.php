<?php


namespace EloniaCore\EloniaSkyBlock\Forms;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaSkyBlock\Entities\island\Island;
use EloniaCore\EloniaSkyBlock\Skyblock;
use libs\jojoe77777\FormAPI\CustomForm;
use libs\jojoe77777\FormAPI\SimpleForm;
use pocketmine\Player;
use pocketmine\Server;

class Visit
{

    public static function VisitList(Player $player): void
    {
        $form = new SimpleForm(function(Player $player, $data = null){
            $islandTarget = $data;
            if ($islandTarget != null){
                if ($islandTarget == "search"){
                    self::SearchUI($player);
                }else{
                    IslandForm::InfoFaction($player, $islandTarget);
                }
            }
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia | Visiter");
            $form->setContent("§g> §fListe des île à visiter");
            $form->addButton("Chercher une île", 0, "textures/ui/loop", "search");
            foreach (Skyblock::getSkyblock()->getIslandManager()->getIslands() as $island) {
                if (!$island->isLocked()) {
                    $membersOnline = count($island->getElonienOnline());
                    $form->addButton($island->getName() . "\n§a$membersOnline membres connecté", 0, "textures/ui/islands", $island->getIdentifier());
                }
            }
        }else{
            $form->setTitle("Elonia | Visit");
            $form->setContent("§g> §fList of islands to visit");
            $form->addButton("Search a island", 0, "textures/ui/loop", "search");
            foreach (Skyblock::getSkyblock()->getIslandManager()->getIslands() as $island) {
                if (!$island->isLocked()) {
                    $membersOnline = count($island->getElonienOnline());
                    $form->addButton($island->getName() . "\n§a$membersOnline online members", 0, "textures/ui/islands", $island->getIdentifier());
                }
            }
        }
        $form->sendToPlayer($player);
    }

    private static function SearchUI(Player $player): void
    {
        $form = new CustomForm(function(Player $player, $data) {
            if ($data === null) {
                return;
            }
            $plElonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
            if (isset($data[1])) {
                $elonien = Skyblock::getSkyblock()->getElonienManager()->getOfflineSession($data[1]);
                if (!is_null($elonien)) {
                    if ($elonien->getIslandId() != null) {
                        Skyblock::getSkyblock()->getProvider()->loadIsland($elonien->getIslandId());
                        $island = Skyblock::getSkyblock()->getIslandManager()->getIsland($elonien->getIslandId());
                        if (!$island->isLocked()) {
                            IslandForm::InfoFaction($player, $island->getIdentifier());
                        } else {
                            $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($plElonien, "IS-LOCK"));
                        }
                    } else {
                        $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($plElonien, "UNKNOWN-IS"));
                    }
                } else {
                    $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($plElonien, "UNKNOWN-PL", ["name" => $data[1]]));
                }
            }else $player->sendMessage("Merci de mettre un nom.");
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr"){
            $form->setTitle("Elonia | Visiter");
            $form->addLabel("§g> §fRentrer le nom d'un des joueurs de l'île en question.");
            $form->addInput("Nom du joueur");
        }else{
            $form->setTitle("Elonia | Visit");
            $form->addInput("§g> §fEnter the name of one of the players from the island in question");
        }
        $form->sendToPlayer($player);
    }
}