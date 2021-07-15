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
							$count = $elonien->getIsland()->getMineChallengeProgression();
                            if ($challengeId != 0) {
                                if ($manager->getEventChallenge($challenge) === "kill" && $manager->getIdTarget($challenge) == $event->getEntity()->getId()) {
                                    $island->setMineChallengeProgression($island->getMineChallengeProgression() + 1);
                                    //$challengeId = explode("-", $island->getMineChallenge())[1];
                                    if ($count >= $manager->getCountChallenge($challenge)) $manager->sendReward($player, $island, $challenge);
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
                                    $challenge = $island->getNetherChallenge();
									$count = $elonien->getIsland()->getNetherChallengeProgression();
                                    if ($count >= $manager->getCountChallenge($challenge)) $manager->sendReward($player, $island, $challenge);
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
                                //$challengeId = explode("-", $challenge)[1];
								$count = $elonien->getIsland()->getIslandChallengeProgression();
                                if ($count >= $manager->getCountChallenge($challenge)) $manager->sendReward($player, $island, $challenge);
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
        if (!is_null($island)) {
            switch ($player->getLevel()->getName()) {
                case "Mine":
                    $manager = Challenge::getMineAPI();
                    $challenge = $island->getMineChallenge();
                    $challengeId = explode("-", $challenge)[1];
                    if ($challengeId != 0) {
                        if ($manager->getEventChallenge($challenge) === "place" && $manager->getIdTarget($challenge) == $event->getItem()->getId() . ":" . $event->getItem()->getDamage()) {
                            $island->setMineChallengeProgression($island->getMineChallengeProgression() + 1);
                            $challengeId = explode("-", $island->getMineChallenge())[1];
                            if ($challengeId === $manager->getCountChallenge($challenge)) $manager->sendReward($player, $island, $challenge);
                            Challenge::updateBossBar($player);
                        }
                    }
                    return;
                case $island->getNetherLevel()->getName():
                    $manager = Challenge::getNetherAPI();
                    $challenge = $island->getNetherChallenge();
                    if ($challenge != 0) {
                        if ($manager->getEventChallenge($challenge) === "place" && $manager->getIdTarget($challenge) == $event->getItem()->getId() . ":" . $event->getItem()->getDamage()) {
                            $island->setNetherChallengeProgression($island->getNetherChallengeProgression() + 1);
                            $challenge = $island->getNetherChallenge();
                            if ($challenge === $manager->getCountChallenge($challenge)) $manager->sendReward($player, $island, $challenge);
                            Challenge::updateBossBar($player);
                        }
                    }
                    return;
                default:
                    $manager = Challenge::getIslandAPI();
                    $challengeId = $island->getIslandChallenge();
                    if ($island->getRank() !== "...") $challenge = strtolower($island->getRank() . "-" . $challengeId); else $challenge = "no-" . $challengeId;
                    if ($manager->getEventChallenge($challenge) === "place" && $manager->getIdTarget($challenge) == $event->getItem()->getId() . ":" . $event->getItem()->getDamage()) {
                        $island->setIslandChallengeProgression($island->getIslandChallengeProgression() + 1);
                        $challengeId = explode("-", $challenge)[1];
                        if ($challengeId === $manager->getCountChallenge($challenge)) $manager->sendReward($player, $island, $challenge);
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
                        if ($manager->getEventChallenge($challenge) === "break" && $manager->getIdTarget($challenge) == $event->getItem()->getId() . ":" . $event->getItem()->getDamage()) {
                            $island->setMineChallengeProgression($island->getMineChallengeProgression() + 1);
                            $challengeId = explode("-", $challenge)[1];
                            if ($challengeId === $manager->getCountChallenge($challenge)) $manager->sendReward($player, $island, $challenge);
                            Challenge::updateBossBar($player);
                        }
                    }
                    return;
                case $island->getNetherLevel()->getName():
                    $manager = Challenge::getNetherAPI();
                    $challenge = $island->getNetherChallenge();
                    if ($challenge != 0) {
                        if ($manager->getEventChallenge($challenge) === "break" && $manager->getIdTarget($challenge) == $event->getItem()->getId() . ":" . $event->getItem()->getDamage()) {
                            $island->setNetherChallengeProgression($island->getNetherChallengeProgression() + 1);
                            $challenge = $island->getNetherChallenge();
                            if ($challenge === $manager->getCountChallenge($challenge)) $manager->sendReward($player, $island, $challenge);
                            Challenge::updateBossBar($player);
                        }
                    }
                    return;
                default:
                    $manager = Challenge::getIslandAPI();
                    $challengeId = $island->getIslandChallenge();
                    if ($island->getRank() !== "...") $challenge = strtolower($island->getRank() . "-" . $challengeId); else $challenge = "no-" . $challengeId;
                    if ($manager->getEventChallenge($challenge) === "break" && $manager->getIdTarget($challenge) == $event->getItem()->getId() . ":" . $event->getItem()->getDamage()) {
                        $island->setIslandChallengeProgression($island->getIslandChallengeProgression() + 1);
                        $challengeId = explode("-", $challenge)[1];
                        if ($challengeId === $manager->getCountChallenge($challenge)) $manager->sendReward($player, $island, $challenge);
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
                                $challengeId = explode("-", $challenge)[1];
                                if ($challengeId === $manager->getCountChallenge($challenge)) $manager->sendReward($player, $island, $challenge);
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
                                $challenge = $island->getNetherChallenge();
                                if ($challenge === $manager->getCountChallenge($challenge)) $manager->sendReward($player, $island, $challenge);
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
                            $challengeId = explode("-", $challenge)[1];
                            if ($challengeId === $manager->getCountChallenge($challenge)) $manager->sendReward($player, $island, $challenge);
                            Challenge::updateBossBar($player);
                        }
                        return;
                }
            }
        }
    }

    public function smeltEvent(InventoryTransactionEvent $event): void
    {
        foreach ($event->getTransaction()->getActions() as $transaction) {
            foreach ($event->getTransaction()->getInventories() as $inventory) {
                if ($inventory->getHolder() instanceof Player) $player = $inventory->getHolder();
                elseif ($inventory->getHolder() instanceof Furnace) $furnace = $inventory->getHolder();
                if (isset($player) && isset($furnace)) {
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
                                        $challengeId = explode("-", $challenge)[1];
                                        if ($challengeId === $manager->getCountChallenge($challenge)) $manager->sendReward($player, $island, $challenge);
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
                                        $challenge = $island->getNetherChallenge();
                                        if ($challenge === $manager->getCountChallenge($challenge)) $manager->sendReward($player, $island, $challenge);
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
                                    $challengeId = explode("-", $challenge)[1];
                                    if ($challengeId === $manager->getCountChallenge($challenge)) $manager->sendReward($player, $island, $challenge);
                                    Challenge::updateBossBar($player);
                                }
                                return;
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
            switch ($player->getLevel()->getName()) {
                case "Mine":
                    $manager = Challenge::getMineAPI();
                    $challenge = $island->getMineChallenge();
                    $challengeId = explode("-", $challenge)[1];
                    if ($challengeId != 0) {
                        if ($manager->getEventChallenge($challenge) === "eat" && $manager->getIdTarget($challenge) == $item->getId() . ":" . $item->getDamage()) {
                            $island->setMineChallengeProgression($island->getMineChallengeProgression() + 1);
                            $challengeId = explode("-", $challenge)[1];
                            if ($challengeId === $manager->getCountChallenge($challenge)) $manager->sendReward($player, $island, $challenge);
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
                            $challenge = $island->getNetherChallenge();
                            if ($challenge === $manager->getCountChallenge($challenge)) $manager->sendReward($player, $island, $challenge);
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
                        $challengeId = explode("-", $challenge)[1];
                        if ($challengeId === $manager->getCountChallenge($challenge)) $manager->sendReward($player, $island, $challenge);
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
                if (in_array($event->getTarget()->getName(), ["Mine", "Spawn", $elonien->getIsland()->getLevel()->getName(), $elonien->getIsland()->getNetherLevel()->getName()])) {

                }
            }
        }
    }
}