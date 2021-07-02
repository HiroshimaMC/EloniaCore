<?php


namespace EloniaCore\EloniaEssential\Listeners;


use EloniaCore\EloniaBoss\Entities\EloniaBoss;
use EloniaCore\EloniaCore;
use EloniaCore\EloniaEssential\Entities\EasterEgg;
use EloniaCore\EloniaEssential\Essential;
use EloniaCore\EloniaSkyBlock\Utils\RanksManager;
use pocketmine\event\block\LeavesDecayEvent;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\entity\EntityDeathEvent;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerCommandPreprocessEvent;
use pocketmine\event\player\PlayerDeathEvent;
use pocketmine\event\player\PlayerInteractEvent;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\event\player\PlayerQuitEvent;
use pocketmine\Player;
use pocketmine\Server;
use pocketmine\utils\Config;

class General implements Listener
{
    public function __construct(Essential $essential)
    {
    }

    public function onJoin(PlayerJoinEvent $event): void
    {
        $event->setJoinMessage("");
        $rank = RanksManager::getRank($event->getPlayer());
        $group = EloniaCore::getInstance()->getGroups()->getPlayerGroup($event->getPlayer());
        $grade = $group->getName();
        $gradeColor = EloniaCore::getInstance()->getGroups()->getColorGroup($group);
        $name = $event->getPlayer()->getName();
        $event->getPlayer()->setNameTag("{$gradeColor}$grade §7|§f $name\n$rank");
        foreach (Server::getInstance()->getOnlinePlayers() as $player){
            if (!$event->getPlayer()->hasPlayedBefore()){
                $player->sendMessage("[§gE§f] Bienvenue à toi $name, bonne aventure sur Elonia !");
            }
            $player->sendPopup("[§a+§f] §a$name");
        }
    }

    public function onQuit(PlayerQuitEvent $event): void
    {
        $name = $event->getPlayer()->getName();
        $event->setQuitMessage("");
        foreach (Server::getInstance()->getOnlinePlayers() as $player){
            $player->sendPopup("[§4-§f] §4$name");
        }
    }

    public function EntityDamageEvent(EntityDamageByEntityEvent $event): void
    {
        if (!$event->isCancelled()){
            if ($event->getDamager() instanceof Player && $event->getEntity() instanceof Player) {
                foreach ([$event->getDamager(), $event->getEntity()] as $entity){
                    Essential::setInCombat($entity);
                }
            }
        }
    }

    public function PlayerDeathEvent(PlayerDeathEvent $event): void
    {
        if (isset(Essential::$inCombat[$event->getPlayer()->getName()])) {
            unset(Essential::$inCombat[$event->getPlayer()->getName()]);
        }
        if (($cause = $event->getEntity()->getLastDamageCause()) instanceof EntityDamageByEntityEvent){
            if ($cause->getDamager() instanceof Player){
                $kill = Essential::$topkill->get($cause->getDamager()->getName());
                Essential::$topkill->set($cause->getDamager()->getName(), $kill+1);
                Essential::$topkill->save();
            }
        }
        $config = new Config("EloniaData/players/{$event->getPlayer()->getName()}.json", Config::JSON);
        $config->set("mort", $config->get("mort")+1);
        $config->save();
    }

    public function bossDead(EntityDeathEvent $event): void
    {
        if ($event->getEntity() instanceof EloniaBoss){
            if (($cause = $event->getEntity()->getLastDamageCause()) instanceof EntityDamageByEntityEvent){
                if($cause->getDamager() instanceof Player){
                    $player = $cause->getDamager();
                    $config = new Config("EloniaData/players/{$player->getName()}.json", Config::JSON);
                    $config->set("boss", $config->get("boss")+1);
                    $config->save();
                }
            }
        }
    }

    public function PlayerQuitEvent(PlayerQuitEvent $event): void
    {
        if (isset(Essential::$inCombat[$event->getPlayer()->getName()])){
            if ((time()-Essential::$inCombat[$event->getPlayer()->getName()]) < 15){
                $event->getPlayer()->kill();
            }
        }
        unset(Essential::$inCombat[$event->getPlayer()->getName()]);
        $config = new Config("EloniaData/players/{$event->getPlayer()->getName()}.json", Config::JSON);
        $config->set("timing", $config->get("timing")+time()-Essential::$time[$event->getPlayer()->getName()]);
        $config->save();
    }

    public function onCommand(PlayerCommandPreprocessEvent $event): void
    {
        $player = $event->getPlayer();
        $command = strtolower(explode(" ", $event->getMessage())[0]);
        if (isset(Essential::$inCombat[$event->getPlayer()->getName()]) && $event->getMessage()[0] === "/"){
            if ($command != "/heal") {
                if ($command != "/feed") {
                    $player->sendMessage(Essential::$combatMessage[2]);
                    $event->setCancelled(true);
                }
            }
        }
    }

    public function voidDamage(EntityDamageEvent $event): void
    {
        $player = $event->getEntity();
        if ($player instanceof Player && $event->getCause() == EntityDamageEvent::CAUSE_VOID){
            $player->teleport($player->getLevelNonNull()->getSafeSpawn());
            $player->sendMessage("§f[§gE§f] Vous avez été téléporté au spawn du monde.");
            $event->setCancelled(true);
        }
    }

    public function firtstJoin(PlayerJoinEvent $event): void
    {
        if (!$event->getPlayer()->hasPlayedBefore()){
            Essential::$topkill->set($event->getPlayer()->getName(), 0);
            Essential::$topkill->save();
            new Config("EloniaData/players/{$event->getPlayer()->getName()}.json", Config::JSON, [
                "name" => $event->getPlayer()->getName(),
                "time" => 0,
                "pointVote" => 0,
                "vote" => 0,
                "mort" => 0,
                "boss" => 0
            ]);
        }
        Essential::$time[$event->getPlayer()->getName()] = time();
    }

    public function onEntityInterraction(EntityDamageByEntityEvent $event): void
    {
        $player = $event->getDamager();
        if ($event->getEntity() instanceof EasterEgg && $player instanceof Player){
            $position = $event->getEntity()->getDirectionVector();
            if (in_array($position->getX().".".$position->getY().".".$position->getZ(), Essential::getEasterEgg()->get($player->getName()))){
                $player->sendMessage("§f[§gE§f] Cet easter egg a déjà été récupérer.");
            }else{
                $player->sendMessage("§f[§gE§f] Vous avez récupérer l'easter egg.");
                $data = Essential::getEasterEgg()->get($player->getName());
                $data[] = $position->getX().".".$position->getY().".".$position->getZ();
                Essential::getEasterEgg()->set($player->getName(), $data);
                Essential::getEasterEgg()->save();
                if (count($data) >= 50){
                    $player->sendMessage("§f[§gE§f] Vous avez récupérer tous les easter eggs !");
                }
            }
        }
    }

}