<?php


namespace EloniaCore\EloniaModded\Listeners;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaModded\Items\Tools\Hammer;
use EloniaCore\EloniaModded\Tasks\HammerCooldown;
use EloniaCore\EloniaSkyBlock\Utils\RanksManager;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerInteractEvent;
use pocketmine\item\Item;
use pocketmine\math\Vector3;
use pocketmine\Player;

class ToolListener implements Listener
{
    public function HammerPvp(PlayerInteractEvent $event): void
    {
        $manager = EloniaCore::getInstance()->getModded()->getMana();
        $player = $event->getPlayer();
        $item = $event->getItem();
        if ($player->isSneaking()){
            if ($player->getLevel()->getName() === "Arene") {
                if ($item instanceof Hammer) {
					$elonien = EloniaCore::getInstance()->getSkyblock()->getElonienManager()->getElonien($player);
					if(!RanksManager::elonienHasRank($elonien, 'King')){
						$event->setCancelled();
						$player->sendTip('§cTu dois posséder le rank King');
						return;
					}
                    if ($manager->checkHammerPower($player, $item) === true) {
                        $manager->removeManaHammer($player);
                        $manager->addToHammerCooldown($player);
                        $player->sendTip("§aVous venez d'utiliser le pouvoir de votre marteau !");
                        EloniaCore::getInstance()->getScheduler()->scheduleDelayedTask(new HammerCooldown($manager, $player), 20 * 40);
                        foreach ($player->getLevel()->getEntities() as $entity) {
                            if ($entity instanceof Player && $entity !== $player) {
                                if ($player->distanceSquared($entity) <= 20) {
                                    // Code repris de Gaëtan => https://github.com/Steellgold/Server/blob/main/src/Steellg0ld/Core/managers/Spells.php
                                    $vector = new Vector3(($entity->getX() - $player->getX()), 1, ($entity->getZ() - $player->getZ()));
                                    $vector->normalize()->multiply(3);
                                    $entity->setMotion($vector);
                                }
                            }
                        }
                    }
                }
            }
        }
    }
}