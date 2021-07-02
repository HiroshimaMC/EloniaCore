<?php


namespace EloniaCore\EloniaModded\Items\Tools;


use EloniaCore\EloniaCore;
use pocketmine\entity\Entity;
use pocketmine\entity\projectile\Projectile;
use pocketmine\event\entity\EntityShootBowEvent;
use pocketmine\event\entity\ProjectileLaunchEvent;
use pocketmine\item\Bow as PmBow;
use pocketmine\item\enchantment\Enchantment;
use pocketmine\item\Item;
use pocketmine\item\ItemFactory;
use pocketmine\network\mcpe\protocol\LevelSoundEventPacket;
use pocketmine\Player;
use pocketmine\entity\projectile\Arrow as ArrowEntity;

class Bow extends PmBow
{
    public function onReleaseUsing(Player $player) : bool{
        if($player->isSurvival() and !$player->getInventory()->contains(ItemFactory::get(Item::ARROW, 0))){
            if (!$player->getInventory()->contains(ItemFactory::get(Item::ARROW, 6))){
                if (!$player->getInventory()->contains(ItemFactory::get(Item::ARROW, 8))){
                    if (!$player->getInventory()->contains(ItemFactory::get(Item::ARROW, 10))){
                        $player->getInventory()->sendContents($player);
                        return false;
                    }
                }
            }
        }

        $nbt = Entity::createBaseNBT(
            $player->add(0, $player->getEyeHeight(), 0),
            $player->getDirectionVector(),
            ($player->yaw > 180 ? 360 : 0) - $player->yaw,
            -$player->pitch
        );

        $diff = $player->getItemUseDuration();
        $p = $diff / 20;
        $baseForce = min((($p ** 2) + $p * 2) / 3, 1);
        //wither arrow
        if ($player->getInventory()->contains(ItemFactory::get(Item::ARROW, 6, 1))) {
            $entity = Entity::createEntity("WitherArrow", $player->getLevelNonNull(), $nbt, $player, $baseForce >= 1);
            if ($entity instanceof Projectile) {
                $infinity = $this->hasEnchantment(Enchantment::INFINITY);
                if ($entity instanceof ArrowEntity) {
                    if ($infinity) {
                        $entity->setPickupMode(ArrowEntity::PICKUP_CREATIVE);
                    }
                    if (($punchLevel = $this->getEnchantmentLevel(Enchantment::PUNCH)) > 0) {
                        $entity->setPunchKnockback($punchLevel);
                    }
                }
                if (($powerLevel = $this->getEnchantmentLevel(Enchantment::POWER)) > 0) {
                    $entity->setBaseDamage($entity->getBaseDamage() + (($powerLevel + 1) / 2));
                }
                if ($this->hasEnchantment(Enchantment::FLAME)) {
                    $entity->setOnFire(intdiv($entity->getFireTicks(), 20) + 100);
                }
                $ev = new EntityShootBowEvent($player, $this, $entity, $baseForce * 3);

                if ($baseForce < 0.1 or $diff < 5 or $player->isSpectator()) {
                    $ev->setCancelled();
                }

                $ev->call();

                $entity = $ev->getProjectile(); //This might have been changed by plugins

                if ($ev->isCancelled()) {
                    $entity->flagForDespawn();
                    $player->getInventory()->sendContents($player);
                } else {
                    $entity->setMotion($entity->getMotion()->multiply($ev->getForce()));
                    if ($player->isSurvival()) {
                        if (!$infinity) { //TODO: tipped arrows are still consumed when Infinity is applied
                            $player->getInventory()->removeItem(ItemFactory::get(Item::ARROW, 6, 1));
                        }
                        $this->applyDamage(1);
                    }

                    if ($entity instanceof Projectile) {
                        $projectileEv = new ProjectileLaunchEvent($entity);
                        $projectileEv->call();
                        if ($projectileEv->isCancelled()) {
                            $ev->getProjectile()->flagForDespawn();
                        } else {
                            $ev->getProjectile()->spawnToAll();
                            $player->getLevelNonNull()->broadcastLevelSoundEvent($player, LevelSoundEventPacket::SOUND_BOW);
                        }
                    } else {
                        $entity->spawnToAll();
                    }
                }
            } else {
                $entity->spawnToAll();
            }
            return true;
        }
        // tp arrow
        if ($player->getInventory()->contains(ItemFactory::get(Item::ARROW, 8, 1))) {
            $entity = Entity::createEntity("TpArrow", $player->getLevelNonNull(), $nbt, $player, $baseForce >= 1);
            if ($entity instanceof Projectile) {
                $infinity = $this->hasEnchantment(Enchantment::INFINITY);
                if ($entity instanceof ArrowEntity) {
                    if ($infinity) {
                        $entity->setPickupMode(ArrowEntity::PICKUP_CREATIVE);
                    }
                    if (($punchLevel = $this->getEnchantmentLevel(Enchantment::PUNCH)) > 0) {
                        $entity->setPunchKnockback($punchLevel);
                    }
                }
                if (($powerLevel = $this->getEnchantmentLevel(Enchantment::POWER)) > 0) {
                    $entity->setBaseDamage($entity->getBaseDamage() + (($powerLevel + 1) / 2));
                }
                if ($this->hasEnchantment(Enchantment::FLAME)) {
                    $entity->setOnFire(intdiv($entity->getFireTicks(), 20) + 100);
                }
                $ev = new EntityShootBowEvent($player, $this, $entity, $baseForce * 3);

                if ($baseForce < 0.1 or $diff < 5 or $player->isSpectator()) {
                    $ev->setCancelled();
                }

                $ev->call();

                $entity = $ev->getProjectile(); //This might have been changed by plugins

                if ($ev->isCancelled()) {
                    $entity->flagForDespawn();
                    $player->getInventory()->sendContents($player);
                } else {
                    $entity->setMotion($entity->getMotion()->multiply($ev->getForce()));
                    if ($player->isSurvival()) {
                        if (!$infinity) { //TODO: tipped arrows are still consumed when Infinity is applied
                            $player->getInventory()->removeItem(ItemFactory::get(Item::ARROW, 8, 1));
                        }
                        $this->applyDamage(1);
                    }

                    if ($entity instanceof Projectile) {
                        $projectileEv = new ProjectileLaunchEvent($entity);
                        $projectileEv->call();
                        if ($projectileEv->isCancelled()) {
                            $ev->getProjectile()->flagForDespawn();
                        } else {
                            $ev->getProjectile()->spawnToAll();
                            $player->getLevelNonNull()->broadcastLevelSoundEvent($player, LevelSoundEventPacket::SOUND_BOW);
                        }
                    } else {
                        $entity->spawnToAll();
                    }
                }
            } else {
                $entity->spawnToAll();
            }
            return true;
        }
        if ($player->getInventory()->contains(ItemFactory::get(Item::ARROW, 10, 1))) {
            $entity = Entity::createEntity("ChangeArrow", $player->getLevelNonNull(), $nbt, $player, $baseForce >= 1);
            if ($entity instanceof Projectile) {
                $infinity = $this->hasEnchantment(Enchantment::INFINITY);
                if ($entity instanceof ArrowEntity) {
                    if ($infinity) {
                        $entity->setPickupMode(ArrowEntity::PICKUP_CREATIVE);
                    }
                    if (($punchLevel = $this->getEnchantmentLevel(Enchantment::PUNCH)) > 0) {
                        $entity->setPunchKnockback($punchLevel);
                    }
                }
                if (($powerLevel = $this->getEnchantmentLevel(Enchantment::POWER)) > 0) {
                    $entity->setBaseDamage($entity->getBaseDamage() + (($powerLevel + 1) / 2));
                }
                if ($this->hasEnchantment(Enchantment::FLAME)) {
                    $entity->setOnFire(intdiv($entity->getFireTicks(), 20) + 100);
                }
                $ev = new EntityShootBowEvent($player, $this, $entity, $baseForce * 3);

                if ($baseForce < 0.1 or $diff < 5 or $player->isSpectator()) {
                    $ev->setCancelled();
                }

                $ev->call();

                $entity = $ev->getProjectile(); //This might have been changed by plugins

                if ($ev->isCancelled()) {
                    $entity->flagForDespawn();
                    $player->getInventory()->sendContents($player);
                } else {
                    $entity->setMotion($entity->getMotion()->multiply($ev->getForce()));
                    if ($player->isSurvival()) {
                        if (!$infinity) { //TODO: tipped arrows are still consumed when Infinity is applied
                            $player->getInventory()->removeItem(ItemFactory::get(Item::ARROW, 10, 1));
                        }
                        $this->applyDamage(1);
                    }

                    if ($entity instanceof Projectile) {
                        $projectileEv = new ProjectileLaunchEvent($entity);
                        $projectileEv->call();
                        if ($projectileEv->isCancelled()) {
                            $ev->getProjectile()->flagForDespawn();
                        } else {
                            $ev->getProjectile()->spawnToAll();
                            $player->getLevelNonNull()->broadcastLevelSoundEvent($player, LevelSoundEventPacket::SOUND_BOW);
                        }
                    } else {
                        $entity->spawnToAll();
                    }
                }
            } else {
                $entity->spawnToAll();
            }
            return true;
        }
        // ARROW NORMAL
        if ($player->getInventory()->contains(ItemFactory::get(Item::ARROW, 0, 1))) {
            $entity = Entity::createEntity("Arrow", $player->getLevelNonNull(), $nbt, $player, $baseForce >= 1);
            if ($entity instanceof Projectile) {
                $infinity = $this->hasEnchantment(Enchantment::INFINITY);
                if ($entity instanceof ArrowEntity) {
                    if ($infinity) {
                        $entity->setPickupMode(ArrowEntity::PICKUP_CREATIVE);
                    }
                    if (($punchLevel = $this->getEnchantmentLevel(Enchantment::PUNCH)) > 0) {
                        $entity->setPunchKnockback($punchLevel);
                    }
                }
                if (($powerLevel = $this->getEnchantmentLevel(Enchantment::POWER)) > 0) {
                    $entity->setBaseDamage($entity->getBaseDamage() + (($powerLevel + 1) / 2));
                }
                if ($this->hasEnchantment(Enchantment::FLAME)) {
                    $entity->setOnFire(intdiv($entity->getFireTicks(), 20) + 100);
                }
                $ev = new EntityShootBowEvent($player, $this, $entity, $baseForce * 3);

                if ($baseForce < 0.1 or $diff < 5 or $player->isSpectator()) {
                    $ev->setCancelled();
                }

                $ev->call();

                $entity = $ev->getProjectile(); //This might have been changed by plugins

                if ($ev->isCancelled()) {
                    $entity->flagForDespawn();
                    $player->getInventory()->sendContents($player);
                } else {
                    $entity->setMotion($entity->getMotion()->multiply($ev->getForce()));
                    if ($player->isSurvival()) {
                        if (!$infinity) { //TODO: tipped arrows are still consumed when Infinity is applied
                            $player->getInventory()->removeItem(ItemFactory::get(Item::ARROW, 0, 1));
                        }
                        $this->applyDamage(1);
                    }

                    if ($entity instanceof Projectile) {
                        $projectileEv = new ProjectileLaunchEvent($entity);
                        $projectileEv->call();
                        if ($projectileEv->isCancelled()) {
                            $ev->getProjectile()->flagForDespawn();
                        } else {
                            $ev->getProjectile()->spawnToAll();
                            $player->getLevelNonNull()->broadcastLevelSoundEvent($player, LevelSoundEventPacket::SOUND_BOW);
                        }
                    } else {
                        $entity->spawnToAll();
                    }
                }
            } else {
                $entity->spawnToAll();
            }
        }
        return true;
    }

}