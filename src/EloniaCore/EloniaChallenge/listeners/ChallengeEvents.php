<?php


namespace EloniaCore\EloniaChallenge\listeners;

use EloniaCore\EloniaChallenge\Challenge;
use EloniaCore\EloniaCore;
use EloniaCore\EloniaSkyBlock\Skyblock;
use pocketmine\event\block\BlockBreakEvent;
use pocketmine\event\block\BlockPlaceEvent;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDeathEvent;
use pocketmine\event\entity\EntityLevelChangeEvent;
use pocketmine\event\inventory\CraftItemEvent;
use pocketmine\event\inventory\InventoryTransactionEvent;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerItemConsumeEvent;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\inventory\FurnaceInventory;
use pocketmine\item\ItemIds;
use pocketmine\Player;
use pocketmine\tile\Furnace;

class ChallengeEvents implements Listener
{
    public function killEvent(EntityDeathEvent $event): void
    {
        $newEvent = $event->getEntity()->getLastDamageCause();
        if ($newEvent instanceof EntityDamageByEntityEvent) {
            if ($newEvent->getDamager() instanceof Player) {
                /** @var Player $player */
                $player = $newEvent->getDamager();
                $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
                $island = $elonien->getIsland();
                if (!is_null($island)) {
                    switch ($player->getLevel()->getName()) {
                        case "Mine":
                            $manager = Challenge::getMineAPI();
                            $challenge = $island->getMineChallenge();
                            $challengeId = explode("-", $challenge)[1];
                            if ($challengeId != 0) {
                                if ($manager->getEventChallenge($challenge) === "kill" && $manager->getIdTarget($challenge) == $event->getEntity()->getId()) {
                                    $island->setMineChallengeProgression($island->getMineChallengeProgression() + 1);

                                    Challenge::updateBossBar($player);
                                }
                            }
                            return;
                        case $island->getNetherLevel()->getName():
                            $manager = Challenge::getNetherAPI();
                            $challenge = $island->getNetherChallenge();
                            if ($challenge != 0) {
                                if ($manager->getEventChallenge($challenge) === "kill" && $manager->getIdTarget($challenge) == $event->getEntity()->getId()) {
                                    $island->setNetherChallengeProgression($island->getNetherChallengeProgression() + 1);
                                    Challenge::updateBossBar($player);
                                }
                            }
                            return;
                        default:
                            $manager = Challenge::getIslandAPI();
                            $challengeId = $island->getIslandChallenge();
                            if ($island->getRank() !== "...") $challenge = strtolower($island->getRank() . "-" . $challengeId); else $challenge = "no-" . $challengeId;
                            if ($manager->getEventChallenge($challenge) === "kill" && $manager->getIdTarget($challenge) == $event->getEntity()->getId()) {
                                $island->setIslandChallengeProgression($island->getIslandChallengeProgression() + 1);
                                Challenge::updateBossBar($player);
                            }
                            return;
                    }
                }
            }
        }
        return;
    }

    public function placeEvent(BlockPlaceEvent $event): void
    {
        $player = $event->getPlayer();
        $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
        $island = $elonien->getIsland();
        if ($event->isCancelled()) return;
        if (!is_null($island)) {
            switch ($player->getLevel()->getName()) {
                case "Mine":
                    $manager = Challenge::getMineAPI();
                    $challenge = $island->getMineChallenge();
                    $challengeId = explode("-", $challenge)[1];
                    if ($challengeId != 0) {
                        if ($manager->getEventChallenge($challenge) === "place" && $manager->getIdTarget($challenge) == $event->getBlock()->getId() . ":" . $event->getBlock()->getDamage()) {
                            $island->setMineChallengeProgression($island->getMineChallengeProgression() + 1);
                            Challenge::updateBossBar($player);
                        }
                    }
                    return;
                case $island->getNetherLevel()->getName():
                    $manager = Challenge::getNetherAPI();
                    $challenge = $island->getNetherChallenge();
                    if ($challenge != 0) {
                        if ($manager->getEventChallenge($challenge) === "place" && $manager->getIdTarget($challenge) == $event->getBlock()->getId() . ":" . $event->getBlock()->getDamage()) {
                            $island->setNetherChallengeProgression($island->getNetherChallengeProgression() + 1);
                            Challenge::updateBossBar($player);
                        }
                    }
                    return;
                default:
                    $manager = Challenge::getIslandAPI();
                    $challengeId = $island->getIslandChallenge();
                    if ($island->getRank() !== "...") $challenge = strtolower($island->getRank() . "-" . $challengeId); else $challenge = "no-" . $challengeId;
                    if ($manager->getEventChallenge($challenge) === "place" && $manager->getIdTarget($challenge) == $event->getBlock()->getId() . ":" . $event->getBlock()->getDamage()) {
                        $island->setIslandChallengeProgression($island->getIslandChallengeProgression() + 1);
                        Challenge::updateBossBar($player);
                    }
                    return;
            }
        }
        return;
    }

    public function breakEvent(BlockBreakEvent $event): void
    {
        $player = $event->getPlayer();
        $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
        $island = $elonien->getIsland();
        if (!is_null($island)) {
            switch ($player->getLevel()->getName()) {
                case "Mine":
                    $manager = Challenge::getMineAPI();
                    $challenge = $island->getMineChallenge();
                    $challengeId = explode("-", $challenge)[1];
                    if ($challengeId != 0) {
                        if ($manager->getEventChallenge($challenge) === "break" && $manager->getIdTarget($challenge) == $event->getBlock()->getId().":0"){
                            $island->setMineChallengeProgression($island->getMineChallengeProgression() + 1);
                            Challenge::updateBossBar($player);
                            return;
                        }
                        if ($manager->getEventChallenge($challenge) === "break" && $manager->getIdTarget($challenge) == $event->getBlock()->getId() . ":" . $event->getBlock()->getDamage()) {
                            $island->setMineChallengeProgression($island->getMineChallengeProgression() + 1);
                            Challenge::updateBossBar($player);
                        }
                    }
                    return;
                case $island->getNetherLevel()->getName():
                    $manager = Challenge::getNetherAPI();
                    $challenge = $island->getNetherChallenge();
                    if ($challenge != 0) {
                        if ($manager->getEventChallenge($challenge) === "break" && $manager->getIdTarget($challenge) == $event->getBlock()->getId().":0"){
                            $island->setNetherChallengeProgression($island->getNetherChallengeProgression() + 1);
                            Challenge::updateBossBar($player);
                            return;
                        }
                        if ($manager->getEventChallenge($challenge) === "break" && $manager->getIdTarget($challenge) == $event->getBlock()->getId() . ":" . $event->getBlock()->getDamage()) {
                            $island->setNetherChallengeProgression($island->getNetherChallengeProgression() + 1);
                            Challenge::updateBossBar($player);
                        }
                    }
                    return;
                default:
                    $manager = Challenge::getIslandAPI();
                    $challengeId = $island->getIslandChallenge();
                    if ($island->getRank() !== "...") $challenge = strtolower($island->getRank() . "-" . $challengeId); else $challenge = "no-" . $challengeId;
                    if ($manager->getEventChallenge($challenge) === "break" && $manager->getIdTarget($challenge) == $event->getBlock()->getId().":0"){
                        $island->setIslandChallengeProgression($island->getIslandChallengeProgression() + 1);
                        Challenge::updateBossBar($player);
                        return;
                    }
                    if ($manager->getEventChallenge($challenge) === "break" && $manager->getIdTarget($challenge) == $event->getBlock()->getId() . ":" . $event->getBlock()->getDamage()) {
                        $island->setIslandChallengeProgression($island->getIslandChallengeProgression() + 1);
                        Challenge::updateBossBar($player);
                    }
                    return;
            }
        }
        return;
    }

    public function craftEvent(CraftItemEvent $event): void
    {
        $items = $event->getOutputs();
        foreach ($items as $item) {
            $player = $event->getPlayer();
            $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
            $island = $elonien->getIsland();
            if (!is_null($island)) {
                switch ($player->getLevel()->getName()) {
                    case "Mine":
                        $manager = Challenge::getMineAPI();
                        $challenge = $island->getMineChallenge();
                        $challengeId = explode("-", $challenge)[1];
                        if ($challengeId != 0) {
                            if ($manager->getEventChallenge($challenge) === "craft" && $manager->getIdTarget($challenge) == $item->getId() . ":" . $item->getDamage()) {
                                $island->setMineChallengeProgression($island->getMineChallengeProgression() + 1);
                                Challenge::updateBossBar($player);
                            }
                        }
                        return;
                    case $island->getNetherLevel()->getName():
                        $manager = Challenge::getNetherAPI();
                        $challenge = $island->getNetherChallenge();
                        if ($challenge != 0) {
                            if ($manager->getEventChallenge($challenge) === "craft" && $manager->getIdTarget($challenge) == $item->getId() . ":" . $item->getDamage()) {
                                $island->setNetherChallengeProgression($island->getNetherChallengeProgression() + 1);
                                Challenge::updateBossBar($player);
                            }
                        }
                        return;
                    default:
                        $manager = Challenge::getIslandAPI();
                        $challengeId = $island->getIslandChallenge();
                        if ($island->getRank() !== "...") $challenge = strtolower($island->getRank() . "-" . $challengeId); else $challenge = "no-" . $challengeId;
                        if ($manager->getEventChallenge($challenge) === "craft" && $manager->getIdTarget($challenge) == $item->getId() . ":" . $item->getDamage()) {
                            $island->setIslandChallengeProgression($island->getIslandChallengeProgression() + 1);
                            Challenge::updateBossBar($player);
                        }
                        return;
                }
            }
        }
    }

    public function smeltEvent(InventoryTransactionEvent $event): void {
        $transactions = $event->getTransaction()->getActions();
        $player = $event->getTransaction()->getSource();
        foreach ($transactions as $transaction) {
            $item = $transaction->getSourceItem();
            foreach ($event->getTransaction()->getInventories() as $inv) {
                if ($inv instanceof FurnaceInventory) {
                    $result = $inv->getHolder()->getInventory()->getResult();
                    if ($result->getId() === $item->getId() and $result->getDamage() === $item->getDamage() and $result->getCount() === $item->getCount()) {
                        $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
                        $island = $elonien->getIsland();
                        $item = $transaction->getTargetItem();
                        if (!is_null($island)) {
                            switch ($player->getLevel()->getName()) {
                                case "Mine":
                                    $manager = Challenge::getMineAPI();
                                    $challenge = $island->getMineChallenge();
                                    $challengeId = explode("-", $challenge)[1];
                                    if ($challengeId != 0) {
                                        if ($manager->getEventChallenge($challenge) === "smelt" && $manager->getIdTarget($challenge) == $item->getId() . ":" . $item->getDamage()) {
                                            $island->setMineChallengeProgression($island->getMineChallengeProgression() + 1);
                                            Challenge::updateBossBar($player);
                                        }
                                    }
                                    return;
                                case $island->getNetherLevel()->getName():
                                    $manager = Challenge::getNetherAPI();
                                    $challenge = $island->getNetherChallenge();
                                    if ($challenge != 0) {
                                        if ($manager->getEventChallenge($challenge) === "smelt" && $manager->getIdTarget($challenge) == $item->getId() . ":" . $item->getDamage()) {
                                            $island->setNetherChallengeProgression($island->getNetherChallengeProgression() + 1);
                                            Challenge::updateBossBar($player);
                                        }
                                    }
                                    return;
                                default:
                                    $manager = Challenge::getIslandAPI();
                                    $challengeId = $island->getIslandChallenge();
                                    if ($island->getRank() !== "...") $challenge = strtolower($island->getRank() . "-" . $challengeId); else $challenge = "no-" . $challengeId;
                                    if ($manager->getEventChallenge($challenge) === "smelt" && $manager->getIdTarget($challenge) == $item->getId() . ":" . $item->getDamage()) {
                                        $island->setIslandChallengeProgression($island->getIslandChallengeProgression() + 1);

                                        Challenge::updateBossBar($player);
                                    }
                                    return;
                            }
                        }
                    }
                }
            }
        }
    }

    public function eatEvent(PlayerItemConsumeEvent $event): void
    {
        $item = $event->getItem();
        $player = $event->getPlayer();
        $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
        $island = $elonien->getIsland();
        if (!is_null($island)) {
            if (($item->getId()!== ItemIds::GOLDEN_APPLE) and ($player->getFood() === 20)) return;
            switch ($player->getLevel()->getName()) {
                case "Mine":
                    $manager = Challenge::getMineAPI();
                    $challenge = $island->getMineChallenge();
                    $challengeId = explode("-", $challenge)[1];
                    if ($challengeId != 0) {
                        if ($manager->getEventChallenge($challenge) === "eat" && $manager->getIdTarget($challenge) == $item->getId() . ":" . $item->getDamage()) {
                            $island->setMineChallengeProgression($island->getMineChallengeProgression() + 1);
                            $challengeId = explode("-", $challenge)[1];
                            
                            Challenge::updateBossBar($player);
                        }
                    }
                    return;
                case $island->getNetherLevel()->getName():
                    $manager = Challenge::getNetherAPI();
                    $challenge = $island->getNetherChallenge();
                    if ($challenge != 0) {
                        if ($manager->getEventChallenge($challenge) === "eat" && $manager->getIdTarget($challenge) == $item->getId() . ":" . $item->getDamage()) {
                            $island->setNetherChallengeProgression($island->getNetherChallengeProgression() + 1);
                            Challenge::updateBossBar($player);
                        }
                    }
                    return;
                default:
                    $manager = Challenge::getIslandAPI();
                    $challengeId = $island->getIslandChallenge();
                    if ($island->getRank() !== "...") $challenge = strtolower($island->getRank() . "-" . $challengeId); else $challenge = "no-" . $challengeId;
                    if ($manager->getEventChallenge($challenge) === "eat" && $manager->getIdTarget($challenge) == $item->getId() . ":" . $item->getDamage()) {
                        $island->setIslandChallengeProgression($island->getIslandChallengeProgression() + 1);
                        Challenge::updateBossBar($player);
                    }
                    return;
            }
        }
    }

    public function onJoin(PlayerJoinEvent $ev): void
    {
        Challenge::updateBossBar($ev->getPlayer());
    }

    public function onLevelChange(EntityLevelChangeEvent $event): void
    {
        $entity = $event->getEntity();
        if ($entity instanceof Player) {
            $elonien = EloniaCore::getInstance()->getSkyblock()->getElonienManager()->getElonien($entity);
            if ($elonien->hasIsland()) {
            	$entity->setLevel($event->getTarget());
				if(substr( $entity->getLevel()->getName(), 0, strlen('nether-') ) !== 'nether-'){
					Challenge::updateBossBar($entity);
				}
            }
        }
    }
}