<?php


namespace EloniaCore\EloniaSkyBlock\Forms;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaSkyBlock\Skyblock;
use libs\jojoe77777\FormAPI\SimpleForm;
use pocketmine\Player;

class IslandForm
{

    public static function IslandList(Player $player): void
    {
        $form = new SimpleForm(function(Player $player, $data = null){
            $islandTarget = $data;
            if ($islandTarget != null){
                self::InfoFaction($player, $islandTarget);
            }
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia | Liste des iles");
            $form->setContent("§g> §fListe des île en ligne");
            foreach (Skyblock::getSkyblock()->getIslandManager()->getIslands() as $island){
                $membersOnline = count($island->getElonienOnline());
                $form->addButton($island->getName()."\n§a$membersOnline membres connecté", -1, "", $island->getIdentifier());
            }
        }else{
            $form->setTitle("Elonia | List of islands");
            $form->setContent("§g> §fList of online islands");
            foreach (Skyblock::getSkyblock()->getIslandManager()->getIslands() as $island){
                $membersOnline = count($island->getElonienOnline());
                $form->addButton($island->getName()."\n§a$membersOnline online members", -1, "", $island->getIdentifier());
            }
        }
        $form->sendToPlayer($player);
    }

    public static function InfoFaction(Player $player, string $islandTarget): void
    {
        Skyblock::getSkyblock()->getProvider()->loadIsland($islandTarget);
        $island = Skyblock::getSkyblock()->getIslandManager()->getIsland($islandTarget);
        $form = new SimpleForm(function(Player $player, ?int $data) use($island){
            if (!isset($data)) return;
            $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
            switch ($data){
                case 0:
                    $player->teleport($island->getLevel()->getSpawnLocation());
                    $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "IS-VISIT"));
                    break;
            }
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $name = $island->getName();
            $desc = $island->getDesc();
            $members = [];
            foreach($island->getMembers() as $member){
                $members[] = $member->getLowerCaseName();
            }
            $members = implode(", ", $members);
            $countMember = count($island->getMembers());
            $maxMember = $island->getMembersLimit();
            $rank = $island->getRank();
            if ($island->isLocked()){
                $status = "Fermée";
            }else{
                $status = "Ouverte";
            }
            $bank = $island->getBank();
            $ch = $island->getIslandChallenge();
            $form->setTitle("Elonia | Liste des iles");
            $form->setContent("§gNom: §f$name\n§gDescription: §f$desc\n§gRank: §f$rank\n§gMembres ($countMember/$maxMember): §f$members\n§gStatut: §f$status\n§gBanque: §f$bank\n§gChallenges: §fchallenge n°$ch");
            if (!$island->isLocked()){
                $form->addButton("§gVisiter");
            }
        }else{
            $name = $island->getName();
            $desc = $island->getDesc();
            $members = [];
            foreach($island->getMembers() as $member){
                $members[] = $member->getLowerCaseName();
            }
            $members = implode(", ", $members);
            $countMember = count($island->getMembers());
            $maxMember = $island->getMembersLimit();
            $rank = $island->getRank();
            if ($island->isLocked()){
                $status = "Close";
            }else{
                $status = "Open";
            }
            $bank = $island->getBank();
            $ch = $island->getIslandChallenge();
            $form->setTitle("Elonia | Liste of islands");
            $form->setContent("§gNom: §f$name\n§gDescription: §f$desc\n§gRank: §f$rank\n§gMembres ($countMember/$maxMember): §f$members\n§gStatut: §f$status\n§gBanque: §f$bank\n§gChallenges: §fchallenge n°$ch");
            if (!$island->isLocked()){
                $form->addButton("§gVisit");
            }
        }
        $form->sendToPlayer($player);
    }
}