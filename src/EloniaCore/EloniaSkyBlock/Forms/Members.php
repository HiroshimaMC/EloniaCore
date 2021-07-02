<?php


namespace EloniaCore\EloniaSkyBlock\Forms;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaSkyBlock\Entities\elonien\Elonien;
use EloniaCore\EloniaSkyBlock\Entities\elonien\OfflineElonien;
use EloniaCore\EloniaSkyBlock\Entities\island\Island;
use EloniaCore\EloniaSkyBlock\Skyblock;
use EloniaCore\EloniaSkyBlock\Utils\PermManager;
use EloniaCore\EloniaSkyBlock\Utils\RankIds;
use EloniaCore\EloniaSkyBlock\Utils\RanksManager;
use libs\jojoe77777\FormAPI\CustomForm;
use libs\jojoe77777\FormAPI\ModalForm;
use libs\jojoe77777\FormAPI\SimpleForm;
use pocketmine\Player;
use pocketmine\Server;

class Members
{
    public static function MembersList(Player $player, Island $island): void
    {
        $members = $island->getMembers();
        $form = new SimpleForm(function(Player $player, $data = null) use($island){
            $target = $data;
            if ($target != null) {
                if ($target == "invite") {
                    Server::getInstance()->dispatchCommand($player, "is invite");
                } else {
                    $elotarget = Skyblock::getSkyblock()->getElonienManager()->getOfflineSession($target);
                    if ($elotarget->getIslandId() !== $island->getIdentifier()){
                        if (PermManager::hasPerm($player, "kick")){
                            $visitor = $elotarget->getOnlineElonien();
                            $visitor->getPlayer()->teleport(Server::getInstance()->getDefaultLevel()->getSpawnLocation());
                            $visitor->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($visitor, "YOU-ARE-KICKED"));
                            $nameVisitor = $visitor->getName();
                            $namePlayer = $player->getName();
                            $island->sendMessage("§cIslandChat >>§f Le visiteur $nameVisitor a été exclue de l'île par $namePlayer");
                        }else{
                            $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage(Skyblock::getSkyblock()->getElonienManager()->getElonien($player), "NOT-PERM"));
                        }
                    }else{
                        self::InfoMember($player, $island, $target);
                    }
                }
            }
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia - Membres -Skyblock");
            $form->setContent("§gListe des membres de l'île");
            $form->addButton("Invitez un joueur", 0, "textures/ui/invite", "invite");
            $visitor = [];
            foreach ($members as $member){
                $elonien = $member->getOnlineElonien();
                if ($elonien != null){
                    $visitor[] = $elonien->getPlayer();
                    $rank = RankIds::TranslateRank($player, $elonien->getRank());
                    $form->addButton($elonien->getName()." - $rank\n§aEn ligne", 0, "textures/ui/online", $elonien->getName());
                }else {
                    $rank = RankIds::TranslateRank($player, $member->getRank());
                    $name = Server::getInstance()->getOfflinePlayer($member->getLowerCaseName())->getName();
                    $form->addButton($name . " - $rank\n§cHors Ligne", 0, "textures/ui/offline", $name);
                }
            }
            $visitors = array_diff($island->getPlayersOnline(), $visitor);
            foreach ($visitors as $value){
                $form->addButton($value->getName()."- Visiteur\n§cExclure", 0, "textures/ui/online", $value->getName());
            }
        }else{
            $form->setTitle("Elonia - Members - Skyblock");
            $form->setContent("§gList of island members");
            $form->addButton("Invite a player", 0, "textures/ui/invite", "invite");
            $visitor = [];
            foreach ($members as $member){
                $elonien = $member->getOnlineElonien();
                if ($elonien != null){
                    $visitor[] = $elonien->getPlayer();
                    $rank = RankIds::TranslateRank($player, $elonien->getRank());
                    $form->addButton($elonien->getName()." - $rank\n§aOnline", 0, "textures/ui/online", $elonien->getName());
                }else{
                    $rank = RankIds::TranslateRank($player, $member->getRank());
                    $name = Server::getInstance()->getOfflinePlayer($member->getLowerCaseName())->getName();
                    $form->addButton($name." - $rank\n§cOffline", 0, "textures/ui/offline", $name);
                }
            }
            $visitors = array_diff($island->getPlayersOnline(), $visitor);
            foreach ($visitors as $value){
                $form->addButton($value->getName()."- Visiteur\n§cExclure", 0, "textures/ui/online", $value->getName());
            }
        }
        $form->sendToPlayer($player);
    }

    private static function InfoMember(Player $player, Island $island, $target): void
    {
        setlocale(LC_ALL, "fr_FR");
        $elonien = Skyblock::getSkyblock()->getElonienManager()->getOfflineSession($target);
        $form = new SimpleForm(function(Player $player, ?int $data) use($island, $elonien){
            if (!isset($data)) return;
            $plElonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
            switch ($data) {
                case 0:
                    if (PermManager::hasPerm($player, "kick")) {
                        if (strtolower($player->getName()) != strtolower($elonien->getLowerCaseName())) {
                            if ($plElonien->getRank() > $elonien->getRank()) {
                                self::KickUI($player, $elonien);
                            } else {
                                $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($plElonien, "NOT-PERM"));
                            }
                        } else {
                            $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($plElonien, "SELF"));
                        }
                    } else {
                        $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($plElonien, "NOT-PERM"));
                    }
                    break;
                case 1:
                    if (PermManager::hasPerm($player, "promote")) {
                        if (strtolower($player->getName()) != strtolower($elonien->getLowerCaseName())) {
                            if ($plElonien->getRank() > $elonien->getRank()) {
                                self::Promote($player, $elonien);
                            } else {
                                $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($plElonien, "NOT-PERM"));
                            }
                        } else {
                            $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($plElonien, "SELF"));
                        }
                    } else {
                        $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($plElonien, "NOT-PERM"));
                    }
                    break;
                case 2:
                    if (PermManager::hasPerm($player, "demote")) {
                        if (strtolower($player->getName()) != strtolower($elonien->getLowerCaseName())) {
                            if ($plElonien->getRank() > $elonien->getRank()) {
                                self::Demote($player, $elonien);
                            } else {
                                $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($plElonien, "NOT-PERM"));
                            }
                        } else {
                            $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($plElonien, "SELF"));
                        }
                    }else{
                        $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($plElonien, "NOT-PERM"));
                    }
                    break;
            }
        });
        $name = Server::getInstance()->getOfflinePlayer($target)->getName();
        $grade = RankIds::TranslateRank($player, $elonien->getRank());
        $status = self::checkStatus($player, $elonien);
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia - Membres -Skyblock");
            $form->setContent("§gNom: §f$name\n§gGrade: §f$grade\n§gStatut: §f$status\n§gJoin: §f". strftime("%A %d %b %Y à %H:%M:%S").".");
            $form->addButton("Ejecter", 0, "textures/ui/leave");
            $form->addButton("Promouvoir",0, "textures/ui/promote");
            $form->addButton("Rétrograder", 0, "textures/ui/demote");
        }else{
            $form->setTitle("Elonia - Members - Skyblock");
            $form->setContent("§gName: §f$name\n§gGrade: §f$grade\n§gStatus: §f$status\n§gJoin: §f". strftime("%A %d %b %Y à %H:%M:%S").".");
            $form->addButton("Kick",  0, "textures/ui/leave");
            $form->addButton("Promote", 0, "textures/ui/promote");
            $form->addButton("Demote", 0, "textures/ui/demote");
        }
        $form->sendToPlayer($player);
    }

    private static function checkStatus(Player $player, ?OfflineElonien $elonien): string
    {
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            if ($elonien->getOnlineElonien() != null) {
                return "En ligne";
            }else{
                return "Hors ligne";
            }
        }else{
            if ($elonien->getOnlineElonien() != null) {
                return "Online";
            }else{
                return "Offline";
            }
        }
    }

    private static function Promote(Player $player, ?OfflineElonien $elonien): void
    {
        $form = new CustomForm(function(Player $player, $data) use($elonien){
            if($data === null){
                return ;
            }
            $plElonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
            if ($data[1] != null) {
                if ($data[1] === 3) {
                    if ($plElonien->getRank() === 3) {
                        $plElonien->setRank(0);
                        if ($elonien->getOnlineElonien() != null) {
                            $rank = RankIds::TranslateRank($player, $data[1]);
                            $elonien->getOnlineElonien()->getIsland()->sendMessage("§cIslandChat >> §f{$elonien->getOnlineElonien()->getName()} a été promu {$rank} par {$plElonien->getName()}");
                            $elonien->getOnlineElonien()->setRank($data[1]);
                            $elonien->getOnlineElonien()->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien->getOnlineElonien(), "PROMOTE", ["rank" => RankIds::TranslateRank($elonien->getOnlineElonien()->getPlayer(), $data[1]), "player" => $player->getName()]));
                            $elonien->getOnlineElonien()->save();
                        } else {
                            $rank = RankIds::TranslateRank($player, $data[1]);
                            $plElonien->getIsland()->sendMessage("§cIslandChat >> §f{$elonien->getLowerCaseName()} a été promu {$rank} par {$plElonien->getName()}");
                            $elonien->setRank($data[1]);
                            $elonien->save();
                        }
                    }else{
                        $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($plElonien, "NOT-PERM"));
                    }
                }elseif ($data[1] <= $plElonien->getRank()) {
                    if ($elonien->getOnlineElonien() != null) {
                        $rank = RankIds::TranslateRank($player, $data[1]);
                        $plElonien->getIsland()->sendMessage("§cIslandChat >> §f{$elonien->getOnlineElonien()->getName()} a été promu {$rank} par {$plElonien->getName()}");
                        $elonien->getOnlineElonien()->setRank($data[1]);
                        $elonien->getOnlineElonien()->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien->getOnlineElonien(), "PROMOTE", ["rank" => RankIds::TranslateRank($elonien->getOnlineElonien()->getPlayer(), $data[1]), "player" => $player->getName()]));
                        $elonien->getOnlineElonien()->save();
                    } else {
                        $rank = RankIds::TranslateRank($player, $data[1]);
                        $plElonien->getIsland()->sendMessage("§cIslandChat >> §f{$elonien->getLowerCaseName()} a été promu {$rank} par {$plElonien->getName()}");
                        $elonien->setRank($data[1]);
                        $elonien->save();
                    }
                } else {
                    $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($plElonien, "NOT-PERM"));
                }
            }
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr"){
            $grade = [];
            $grade = ["Membre", "Officier", "Chef", "Fondateur"];
            $form->setTitle("Elonia - Promouvoir - Skyblock");
            $form->addLabel("§gSélectionnez à quel rang vous voulez le promouvoir");
            $form->addDropdown("Rang", $grade);
        }else{
            $grade = [];
            $grade = ["Member", "Officer", "Leader", "Founder"];
            $form->setTitle("Elonia - Promote - Skyblock");
            $form->addLabel("§gSelect to which rank you want to promote it");
            $form->addDropdown("Rank", $grade);
        }
        $form->sendToPlayer($player);
    }

    private static function Demote(Player $player, ?OfflineElonien $elonien): void
    {
        $form = new CustomForm(function(Player $player, $data) use($elonien){
            if($data === null){
                return ;
            }
            $plElonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
            if ($data[1] != null) {
                if ($data[1] <= $plElonien->getRank()) {
                    if ($elonien->getOnlineElonien() != null) {
                        $rank = RankIds::TranslateRank($player, $data[1]);
                        $plElonien->getIsland()->sendMessage("§cIslandChat >> §f{$elonien->getOnlineElonien()->getName()} a été rétrogradé {$rank} par {$plElonien->getName()}");
                        $elonien->getOnlineElonien()->setRank($data[1]);
                        $elonien->getOnlineElonien()->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien->getOnlineElonien(), "DEMOTE", ["rank" => RankIds::TranslateRank($elonien->getOnlineElonien()->getPlayer(), $data[1]), "player" => $player->getName()]));
                        $elonien->getOnlineElonien()->save();
                    } else {
                        $rank = RankIds::TranslateRank($player, $data[1]);
                        $plElonien->getIsland()->sendMessage("§cIslandChat >> §f{$elonien->getLowerCaseName()} a été promu {$rank} par {$plElonien->getName()}");
                        $elonien->setRank($data[1]);
                        $elonien->save();
                    }
                } else {
                    $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($plElonien, "NOT-PERM"));
                }
            }
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr"){
            $grade = [];
            $grade = ["Membre", "Officier"];
            $form->setTitle("Elonia - Promouvoir - Skyblock");
            $form->addLabel("§gSélectionnez à quel rang vous voulez le rétrograder");
            $form->addDropdown("Rang", $grade);
        }else{
            $grade = [];
            $grade = ["Member", "Officer"];
            $form->setTitle("Elonia - Promote - Skyblock");
            $form->addLabel("§gSelect to which rank you want to demote it");
            $form->addDropdown("Rank", $grade);
        }
        $form->sendToPlayer($player);
    }

    private static function KickUI(Player $player, ?OfflineElonien $elonien): void
    {
        $plElonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);

        $form = new ModalForm(function(Player $player, bool $data) use($plElonien, $elonien) {
            if (!isset($data)) return;
            $island = $plElonien->getIsland();
            if ($data == true) {
                if ($elonien->getOnlineElonien() != null) {
                    $plElonien->getIsland()->sendMessage("§cIslandChat >> §f{$elonien->getOnlineElonien()->getName()} a été éjecter par {$plElonien->getName()}");
                    $elonien->getOnlineElonien()->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien->getOnlineElonien(), "YOU-ARE-KICK"));
                    $elonien->setRank(RankIds::MEMBER);
                    $elonien->getOnlineElonien()->setIsland(null);
                    $elonien->getOnlineElonien()->getPlayer()->teleport(Server::getInstance()->getDefaultLevel()->getSpawnLocation());
                    $elonien->getOnlineElonien()->save();
                } else {
                    $plElonien->getIsland()->sendMessage("§cIslandChat >> §f{$elonien->getLowerCaseName()} a été éjecter par {$plElonien->getName()}");
                    $elonien->setRank(0);
                    $elonien->setIslandID(null);
                    $elonien->save();
                }
                $island->remMember($elonien);
            } else {
                $plElonien->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($plElonien, "NOT-KICK"));
            }
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia - Ejecter - Skyblock");
            $form->setContent("§gÊtes-vous sûr de vouloir éjecter ce joueur de votre île ?");
            $form->setButton1("§8Oui");
            $form->setButton2("§8Non");
        }else{
            $form->setTitle("Elonia - Kick - Skyblock");
            $form->setContent("§gAre you sure you want to kick this player of your island ?");
            $form->setButton1("§8Yes");
            $form->setButton2("§8No");
        }
        $form->sendToPlayer($player);
    }
}