<?php


namespace EloniaCore\events;


use EloniaCore\Entities\Pigmen;
use EloniaCore\Entities\Squelette;
use EloniaCore\Entities\Vindicateur;
use EloniaCore\Entities\WitherSquelette;
use EloniaCore\Entities\Zombie;
use EloniaCore\Main;
use EloniaCore\managers\QuestManager;
use pocketmine\event\block\BlockBreakEvent;
use pocketmine\event\block\BlockPlaceEvent;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDeathEvent;
use pocketmine\event\entity\EntityLevelChangeEvent;
use pocketmine\event\entity\EntityTeleportEvent;
use pocketmine\event\inventory\CraftItemEvent;
use pocketmine\event\inventory\FurnaceSmeltEvent;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\inventory\FurnaceInventory;
use pocketmine\inventory\FurnaceRecipe;
use pocketmine\item\Item;
use pocketmine\Player;
use pocketmine\utils\Config;

class QuestEvent implements Listener
{
    public function breakBlock(BlockBreakEvent $ev)
    {
        $id = $ev->getBlock()->getId();
        $pl = $ev->getPlayer();
        $level = $ev->getBlock()->getLevel()->getName();
        $name = strtolower($pl->getName());
        $data = new Config(Main::getInstance()->getDataFolder() . "EloniaQuest/player/$name.yml", Config::YAML);
        if ($level == "Spawn") {
            $questid = $data->get("quest-spawn");
            if (QuestManager::getQuestEvent($questid) == "break") {
                if (QuestManager::getQuestObjId($questid) === $id) {
                    $objplayer = $data->get("objectif-spawn");
                    $objplayerobj = $objplayer + 1;
                    if (QuestManager::getQuestObjectif($questid) == $objplayerobj) {
                        $data->set("objectif-spawn", 0);
                        $data->save();
                        QuestManager::sendRewardQuest($pl, $questid);
                    } else {
                        $objplayer1 = $objplayer + 1;
                        $data->set("objectif-spawn", $objplayer1);
                        $data->save();
                        QuestManager::addBossBarr($pl, $questid);
                    }
                }
            }
        } else {
            $questid = $data->get("quest-ile");
            if (QuestManager::getQuestEventIle($questid) == "break") {
                if (QuestManager::getQuestObjIdIle($questid) === $id) {
                    $objplayer = $data->get("objectif-ile");
                    $objplayerobj = $objplayer + 1;
                    if (QuestManager::getQuestObjectifIle($questid) == $objplayerobj) {
                        $data->set("objectif-ile", 0);
                        $data->save();
                        QuestManager::sendRewardQuestIle($pl, $questid);
                    } else {
                        $objplayer1 = $objplayer + 1;
                        $data->set("objectif-ile", $objplayer1);
                        $data->save();
                        QuestManager::addBossBarrIle($pl, $questid);
                    }
                }
            }
        }
    }

    public function placeBlock(BlockPlaceEvent $ev)
    {
        $id = $ev->getBlock()->getId();
        $pl = $ev->getPlayer();
        $level = $ev->getBlock()->getLevel()->getName();
        $name = strtolower($pl->getName());
        $data = new Config(Main::getInstance()->getDataFolder() . "EloniaQuest/player/$name.yml", Config::YAML);
        if ($level == "Spawn") {
            $questid = $data->get("quest-spawn");
            if (QuestManager::getQuestEvent($questid) == "place") {
                if (QuestManager::getQuestObjId($questid) === $id) {
                    $objplayer = $data->get("objectif-spawn");
                    $objplayerobj = $objplayer + 1;
                    if (QuestManager::getQuestObjectif($questid) == $objplayerobj) {
                        $data->set("objectif-spawn", 0);
                        $data->save();
                        QuestManager::sendRewardQuest($pl, $questid);
                    } else {
                        $objplayer1 = $objplayer + 1;
                        $data->set("objectif-spawn", $objplayer1);
                        $data->save();
                        QuestManager::addBossBarr($pl, $questid);
                    }
                }
            }
        } else {
            $questid = $data->get("quest-ile");
            if (QuestManager::getQuestEventIle($questid) == "place") {
                if (QuestManager::getQuestObjIdIle($questid) === $id) {
                    $objplayer = $data->get("objectif-ile");
                    $objplayerobj = $objplayer + 1;
                    if (QuestManager::getQuestObjectifIle($questid) == $objplayerobj) {
                        $data->set("objectif-ile", 0);
                        $data->save();
                        QuestManager::sendRewardQuestIle($pl, $questid);
                    } else {
                        $objplayer1 = $objplayer + 1;
                        $data->set("objectif-ile", $objplayer1);
                        $data->save();
                        QuestManager::addBossBarrIle($pl, $questid);
                    }
                }
            }
        }
    }

    public function craftItem(CraftItemEvent $ev)
    {
        $item = $ev->getOutputs();
        foreach ($item as $it){
            $id = $it->getId();
            $pl = $ev->getPlayer();
            $name = strtolower($pl->getName());
            $data = new Config(Main::getInstance()->getDataFolder()."EloniaQuest/player/$name.yml", Config::YAML);
            $level = $ev->getPlayer()->getLevel()->getName();
            if ($level == "Spawn") {
                $questid = $data->get("quest-spawn");
                if (QuestManager::getQuestEvent($questid) == "craft") {
                    if (QuestManager::getQuestObjId($questid) === $id) {
                        $objplayer = $data->get("objectif-spawn");
                        $objplayerobj = $objplayer + 1;
                        if (QuestManager::getQuestObjectif($questid) == $objplayerobj) {
                            $data->set("objectif-spawn", 0);
                            $data->save();
                            QuestManager::sendRewardQuest($pl, $questid);
                        } else {
                            $objplayer1 = $objplayer + 1;
                            $data->set("objectif-spawn", $objplayer1);
                            $data->save();
                            QuestManager::addBossBarr($pl, $questid);
                        }
                    }
                }
            } else {
                $questid = $data->get("quest-ile");
                if (QuestManager::getQuestEventIle($questid) == "craft") {
                    if (QuestManager::getQuestObjIdIle($questid) === $id) {
                        $objplayer = $data->get("objectif-ile");
                        $objplayerobj = $objplayer + 1;
                        if (QuestManager::getQuestObjectifIle($questid) == $objplayerobj) {
                            $data->set("objectif-ile", 0);
                            $data->save();
                            QuestManager::sendRewardQuestIle($pl, $questid);
                        } else {
                            $objplayer1 = $objplayer + 1;
                            $data->set("objectif-ile", $objplayer1);
                            $data->save();
                            QuestManager::addBossBarrIle($pl, $questid);
                        }
                    }
                }
            }
        }
    }

    /*public function cuireItem(FurnaceSmeltEvent $ev)
    {
        $ev->getFurnace()->pl
        $item = $ev->getResult();
        $id = $item->getId();
        $pla = $ev->getViewers();
        foreach ($pla as $pl) {
            $name = strtolower($pl->getName());
            $data = new Config(Main::getInstance()->getDataFolder() . "EloniaQuest/player/$name.yml", Config::YAML);
            $level = $pl->getLevel()->getName();
            if ($level == "Spawn") {
                $questid = $data->get("quest-spawn");
                if (QuestManager::getQuestEvent($questid) == "furnace") {
                    if (QuestManager::getQuestObjId($questid) === $id) {
                        $objplayer = $data->get("objectif-spawn");
                        $objplayerobj = $objplayer + 1;
                        if (QuestManager::getQuestObjectif($questid) == $objplayerobj) {
                            $data->set("objectif-spawn", 0);
                            $data->save();
                            QuestManager::sendRewardQuest($pl, $questid);
                        } else {
                            $objplayer1 = $objplayer + 1;
                            $data->set("objectif-spawn", $objplayer1);
                            $data->save();
                            QuestManager::addBossBarr($pl, $questid);
                        }
                    }
                }
            } else {
                $questid = $data->get("quest-ile");
                if (QuestManager::getQuestEventIle($questid) == "furnace") {
                    if (QuestManager::getQuestObjIdIle($questid) === $id) {
                        $objplayer = $data->get("objectif-ile");
                        $objplayerobj = $objplayer + 1;
                        if (QuestManager::getQuestObjectifIle($questid) == $objplayerobj) {
                            $data->set("objectif-ile", 0);
                            $data->save();
                            QuestManager::sendRewardQuestIle($pl, $questid);
                        } else {
                            $objplayer1 = $objplayer + 1;
                            $data->set("objectif-ile", $objplayer1);
                            $data->save();
                            QuestManager::addBossBarrIle($pl, $questid);
                        }
                    }
                }
            }
        }
    }*/

    public function killEvent(EntityDeathEvent $ev)
    {
        $entity = $ev->getEntity();
        $damage = $entity->getLastDamageCause();
        if ($damage instanceof EntityDamageByEntityEvent){
            $pl = $damage->getDamager();
            if ($pl instanceof Player){
                if ($entity instanceof Zombie){
                    $id = "zombie";
                }
                if ($entity instanceof Squelette){
                    $id = "squelette";
                }
                if ($entity instanceof WitherSquelette){
                    $id = "withersquelette";
                }
                if ($entity instanceof Pigmen){
                    $id = "pigmen";
                }
                if ($entity instanceof Vindicateur){
                    $id = "vindicateur";
                }
                $name = strtolower($pl->getName());
                $data = new Config(Main::getInstance()->getDataFolder()."EloniaQuest/player/$name.yml", Config::YAML);
                $level = $pl->getLevel();
                if ($level == "Spawn") {
                    $questid = $data->get("quest-spawn");
                    if (QuestManager::getQuestEvent($questid) == "kill") {
                        if (QuestManager::getQuestObjId($questid) === $id) {
                            $objplayer = $data->get("objectif-spawn");
                            $objplayerobj = $objplayer + 1;
                            if (QuestManager::getQuestObjectif($questid) == $objplayerobj) {
                                $data->set("objectif-spawn", 0);
                                $data->save();
                                QuestManager::sendRewardQuest($pl, $questid);
                            } else {
                                $objplayer1 = $objplayer + 1;
                                $data->set("objectif-spawn", $objplayer1);
                                $data->save();
                                QuestManager::addBossBarr($pl, $questid);
                            }
                        }
                    }
                } else {
                    $questid = $data->get("quest-ile");
                    if (QuestManager::getQuestEventIle($questid) == "kill") {
                        if (QuestManager::getQuestObjIdIle($questid) === $id) {
                            $objplayer = $data->get("objectif-ile");
                            $objplayerobj = $objplayer + 1;
                            if (QuestManager::getQuestObjectifIle($questid) == $objplayerobj) {
                                $data->set("objectif-ile", 0);
                                $data->save();
                                QuestManager::sendRewardQuestIle($pl, $questid);
                            } else {
                                $objplayer1 = $objplayer + 1;
                                $data->set("objectif-ile", $objplayer1);
                                $data->save();
                                QuestManager::addBossBarrIle($pl, $questid);
                            }
                        }
                    }
                }
            }
        }
    }

    public function Join(PlayerJoinEvent $ev)
    {
        $pl = $ev->getPlayer();
        $name = strtolower($pl->getName());
        if ($pl->hasPlayedBefore() == false){
            $data = new Config(Main::getInstance()->getDataFolder()."EloniaQuest/player/$name.yml", Config::YAML, [
                "name" => $pl->getName(),
                "quest-spawn" => "quest-1",
                "quest-ile" => "quest-1",
                "objectif-spawn" => 1,
                "objectif-ile" => 1
            ]);
            $questid = $data->get("quest-spawn");
            $data->save();
            QuestManager::addBossBarr($pl, $questid);
        }else {
            $level = $pl->getLevel()->getName();
            if ($level == "Spawn") {
                $data = new Config(Main::getInstance()->getDataFolder() . "EloniaQuest/player/$name.yml", Config::YAML);
                $questid = $data->get("quest-spawn");
                QuestManager::addBossBarr($pl, $questid);
            }else{
                $data = new Config(Main::getInstance()->getDataFolder() . "EloniaQuest/player/$name.yml", Config::YAML);
                $questid = $data->get("quest-ile");
                QuestManager::addBossBarrIle($pl, $questid);
            }
        }
    }

    public function changeLevel(EntityLevelChangeEvent $ev)
    {
        $oldlevel = $ev->getOrigin();
        $newlevel = $ev->getTarget();
        $pl = $ev->getEntity();
        if ($pl instanceof Player){
            if ($newlevel->getName() == "Spawn"){
                $bp = QuestManager::$bari->getPlayers();
                foreach ($bp as $p) {
                    if ($p->getName() === $pl->getName()) {
                        QuestManager::$bari->removePlayer($pl);
                    }
                    $name = strtolower($pl->getName());
                    $data = new Config(Main::getInstance()->getDataFolder() . "EloniaQuest/player/$name.yml", Config::YAML);
                    $questid = $data->get("quest-spawn");
                    QuestManager::addBossBarr($pl, $questid);
                }
            }else {
                $bp = QuestManager::$bar->getPlayers();
                foreach ($bp as $p) {
                    if ($p->getName() === $pl->getName()){
                        QuestManager::$bar->removePlayer($pl);
                    }
                    $name = strtolower($pl->getName());
                    $data = new Config(Main::getInstance()->getDataFolder() . "EloniaQuest/player/$name.yml", Config::YAML);
                    $questid = $data->get("quest-ile");
                    QuestManager::addBossBarrIle($pl, $questid);
                }
            }
        }
    }
}