<?php


namespace EloniaCore\EloniaModded\Listeners;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaModded\Blocks\Dirt;
use EloniaCore\EloniaModded\Entities\MercureBoss;
use EloniaCore\EloniaModded\Forms\Mana;
use EloniaCore\EloniaModded\Items\Farm\FarmBoots;
use EloniaCore\EloniaModded\Items\Farm\FarmChestplate;
use EloniaCore\EloniaModded\Items\Farm\FarmHelmet;
use EloniaCore\EloniaModded\Modded;
use EloniaCore\EloniaModded\Utils\ManaManager;
use pocketmine\entity\Effect;
use pocketmine\entity\EffectInstance;
use pocketmine\entity\Entity;
use pocketmine\entity\projectile\EnderPearl;
use pocketmine\entity\Skin;
use pocketmine\event\block\BlockGrowEvent;
use pocketmine\event\entity\EntityArmorChangeEvent;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDeathEvent;
use pocketmine\event\entity\ProjectileHitEvent;
use pocketmine\event\entity\ProjectileLaunchEvent;
use pocketmine\event\inventory\CraftItemEvent;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerDeathEvent;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\event\player\PlayerJumpEvent;
use pocketmine\event\player\PlayerMoveEvent;
use pocketmine\item\enchantment\Enchantment;
use pocketmine\item\enchantment\EnchantmentInstance;
use pocketmine\item\Item;
use pocketmine\level\Level;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\DoubleTag;
use pocketmine\nbt\tag\FloatTag;
use pocketmine\nbt\tag\ListTag;
use pocketmine\Player;
use pocketmine\Server;

class ArmorListener implements Listener
{
    public function ArmorEffect(EntityArmorChangeEvent $event): void
    {
        $player = $event->getEntity();
        if ($player instanceof Player){
            switch ($event->getNewItem()->getId()){
                case Item::GOLD_CHESTPLATE:
                case Item::GOLD_BOOTS:
                case Item::GOLD_LEGGINGS:
                case Item::GOLD_HELMET:
                    $this->checkArmure($player, "new");
                    break;
                case Item::CHAIN_HELMET:
                    $player->addEffect(new EffectInstance(Effect::getEffect(Effect::NIGHT_VISION), 2147483646, 0, false));
                    break;
                case Item::CHAIN_CHESTPLATE:
                    $player->addEffect(new EffectInstance(Effect::getEffect(Effect::REGENERATION), 2147483646, 1, false));
                    break;
                case Item::CHAIN_LEGGINGS:
                    $player->addEffect(new EffectInstance(Effect::getEffect(Effect::FIRE_RESISTANCE), 2147483646, 1, false));
                    break;
                case Item::CHAIN_BOOTS:
                    $player->addEffect(new EffectInstance(Effect::getEffect(Effect::SPEED), 2147483646, 1, false));
                    break;
            }
            switch ($event->getOldItem()->getId()){
                case Item::GOLD_CHESTPLATE:
                case Item::GOLD_BOOTS:
                case Item::GOLD_LEGGINGS:
                case Item::GOLD_HELMET:
                    $this->checkArmure($player, "old");
                    break;
                case Item::CHAIN_HELMET:
                    $player->removeEffect(Effect::NIGHT_VISION);
                    $player->removeEffect(Effect::LEVITATION);
                    break;
                case Item::CHAIN_CHESTPLATE:
                    $player->removeEffect(Effect::REGENERATION);
                    break;
                case Item::CHAIN_LEGGINGS:
                    $player->removeEffect(Effect::RESISTANCE);
                    break;
                case Item::CHAIN_BOOTS:
                    $player->removeEffect(Effect::SPEED);
                    break;
            }
        }
    }

    public function JoinCheckArmure(PlayerJoinEvent $ev)
    {
        $this->checkArmure($ev->getPlayer(), "new");
    }

    private function checkArmure(Player $player, string $status): void
    {
        /*$mercure = [];
        if ($player->getArmorInventory()->getHelmet()->getId() === Item::GOLD_HELMET) $mercure["helmet"] = true; else $mercure["helmet"] = false;
        if ($player->getArmorInventory()->getBoots()->getId() === Item::GOLD_BOOTS) $mercure["boots"] = true; else $mercure["boots"] = false;
        if ($player->getArmorInventory()->getChestplate()->getId() === Item::GOLD_CHESTPLATE) $mercure["chestplate"] = true; else $mercure["chestplate"] = false;
        if ($player->getArmorInventory()->getLeggings()->getId() === Item::GOLD_LEGGINGS) $mercure["legging"] = true; else $mercure["legging"] = false;*/
        if ($status === "new") {
            $mercure = 1;
            if ($player->getArmorInventory()->getHelmet()->getId() === Item::GOLD_HELMET) $mercure++;
            if ($player->getArmorInventory()->getBoots()->getId() === Item::GOLD_BOOTS) $mercure++;
            if ($player->getArmorInventory()->getChestplate()->getId() === Item::GOLD_CHESTPLATE) $mercure++;
            if ($player->getArmorInventory()->getLeggings()->getId() === Item::GOLD_LEGGINGS) $mercure++;
            if ($mercure === 4) {
                $player->addEffect(new EffectInstance(Effect::getEffect(Effect::RESISTANCE), 2147483646, 1, false));
            } elseif ($mercure >= 2) {
                $player->addEffect(new EffectInstance(Effect::getEffect(Effect::RESISTANCE), 2147483646, 0, false));
            } else {
                if ($player->hasEffect(Effect::RESISTANCE)) {
                    $player->removeEffect(Effect::RESISTANCE);
                }
            }
        }else{
            $mercure = 0;
            if ($player->getArmorInventory()->getHelmet()->getId() === Item::GOLD_HELMET) $mercure++;
            if ($player->getArmorInventory()->getBoots()->getId() === Item::GOLD_BOOTS) $mercure++;
            if ($player->getArmorInventory()->getChestplate()->getId() === Item::GOLD_CHESTPLATE) $mercure++;
            if ($player->getArmorInventory()->getLeggings()->getId() === Item::GOLD_LEGGINGS) $mercure++;
            if ($mercure === 4) {
                $player->addEffect(new EffectInstance(Effect::getEffect(Effect::RESISTANCE), 2147483646, 2, false));
            } elseif ($mercure >= 2) {
                $player->addEffect(new EffectInstance(Effect::getEffect(Effect::RESISTANCE), 2147483646, 1, false));
            } else {
                if ($player->hasEffect(Effect::RESISTANCE)) {
                    $player->removeEffect(Effect::RESISTANCE);
                }
            }
        }
    }

    public function Hit(EntityDamageByEntityEvent $event): void
    {
        $victim = $event->getEntity();
        $damager = $event->getDamager();
        if ($victim instanceof Player && $damager instanceof Player){
            $this->spawnMiniBoss($victim);
            return;
        }
    }

    public function PlayerDeath(PlayerDeathEvent $event): void
    {
        $victim = $event->getPlayer();
        $damager = $event->getPlayer()->getLastDamageCause();
        if ($damager instanceof EntityDamageByEntityEvent) {
            $damager = $damager->getDamager();
            if ($damager instanceof MercureBoss) {
                $ownerboss = $damager->getPlayer();
                $ownerboss->addEffect(new EffectInstance(Effect::getEffect(Effect::REGENERATION), 3 * 20));
                $ownerboss->sendPopup("§cVotre Gnome a tué un joueur !");
            }
            if ($this->hasMercureBoss($victim) !== false){
                $MercureBoss = $this->hasMercureBoss($victim);
                if (Server::getInstance()->getLevelByName("Arene")->getEntity($MercureBoss) !== null){
                    $MercureBoss = Server::getInstance()->getLevelByName("Arene")->getEntity($MercureBoss);
                    $MercureBoss->kill();
                    unset(Modded::$MercureBoss[$victim->getName()]);
                }
            }
        }
    }

    public function MercureBossDeath(EntityDeathEvent $event): void
    {
        $entity = $event->getEntity();
        if ($entity instanceof MercureBoss){
            $player = $entity->getPlayer();
            $player->sendPopup("§cVotre Gnome est mort au combat !");
            unset(Modded::$MercureBoss[$player->getName()]);
        }
    }

    private function spawnMiniBoss(Player $player)
    {
        $level = $player->getLevel();
        if ($this->pvpLevel($level)) {
            if ($this->hasMercureBoss($player) === false) {
                if ($this->asFullArmor($player) === 4) {
                    if (mt_rand(0, 3) === 1) {
                        $skin = $this->buildSkin();
                        $nbt = new CompoundTag("", [
                            new ListTag("Pos", [
                                new DoubleTag("", $player->getX()),
                                new DoubleTag("", $player->getY()),
                                new DoubleTag("", $player->getZ())
                            ]),
                            new ListTag("Rotation", [
                                new FloatTag("", 0),
                                new FloatTag("", 0)
                            ]),
                            new ListTag("Motion", [
                                new DoubleTag("", 0),
                                new DoubleTag("", 0),
                                new DoubleTag("", 0)
                            ])
                        ]);
                        $skinTag = $player->namedtag->getCompoundTag("Skin");
                        assert($skinTag !== null);
                        $nbt->setTag($skinTag);
                        $entity = Entity::createEntity("MercureBoss", $player->getLevel(), $nbt, $player);
                        if ($entity instanceof MercureBoss) {
                            #$entity->setSkin(new Skin("BossSkin", $skin[0], "", "geometry.mercureBoss", $skin[1]));
                            #$entity->sendSkin();
                            $entity->setHealth(150);
                            $entity->setMaxHealth(150);
                            $entity->setScale(1);
                            $entity->spawnToAll();
                            $entity->setPlayer($player);
                            $entity->sendData($entity->getViewers());
                        }
                        Modded::$MercureBoss[$player->getName()] = $entity->getId();
                        $player->sendTip("§cUn Gnome est apparu pour vous aider !");
                    }
                }
            }
        }
    }

    public function buildSkin(): array{
        $path = "EloniaData/skin/";
        $nameSkin = "MercureBoss.png";
        $nameGeo = "MercureBossGeo.json";
        if(!file_exists($path .$nameSkin)) return [];
        if(!file_exists($path .$nameGeo)) return [];
        $image = imagecreatefrompng($path .$nameSkin);
        $l = (int)@getimagesize($path .$nameSkin)[1];
        if(!$l or !$image) return [];
        $bytes = "";
        for($y = 0; $y < $l; $y++){
            for($x = 0; $x < 64; $x++){
                $rgba = @imagecolorat($image, $x, $y);
                $a = ((~((int)($rgba >> 24))) << 1) & 0xff;
                $r = ($rgba >> 16) & 0xff;
                $g = ($rgba >> 8) & 0xff;
                $b = $rgba & 0xff;
                $bytes .= chr($r) . chr($g) . chr($b) . chr($a);
            }
        }
        @imagedestroy($image);
        return [$bytes, file_get_contents($path.$nameGeo)];
    }

    private function pvpLevel(Level $level): bool
    {
        return Modded::$PvpLevel[$level->getName()] ?? false;
    }

    private function asFullArmor(Player $player): int
    {
        $mercure = 0;
        if ($player->getArmorInventory()->getHelmet()->getId() === Item::GOLD_HELMET) $mercure++;
        if ($player->getArmorInventory()->getBoots()->getId() === Item::GOLD_BOOTS) $mercure++;
        if ($player->getArmorInventory()->getChestplate()->getId() === Item::GOLD_CHESTPLATE) $mercure++;
        if ($player->getArmorInventory()->getLeggings()->getId() === Item::GOLD_LEGGINGS) $mercure++;
        return $mercure;
    }


    public function hasMercureBoss(Player $player): ?bool
    {
        return Modded::$MercureBoss[$player->getName()] ?? false;
    }

    public function onMove(PlayerMoveEvent $event): void
    {
        $player = $event->getPlayer();
        if ($event->getTo()->distance($event->getFrom()) >= 0.5) {
            if (($block = $player->getLevel()->getBlockAt($player->getX(), $player->getY() - 1, $player->getZ())) instanceof Dirt) {
                if ($player->getArmorInventory()->getChestplate() instanceof FarmChestplate) {
                    if (mt_rand(0, 20) === 1) {
                        $block->getLevel()->dropItem($block, Item::get(Item::WHEAT));
                        $block->getLevel()->dropItem($block, Item::get(Item::CARROT));
                        $block->getLevel()->dropItem($block, Item::get(Item::POTATO));
                        $block->getLevel()->dropItem($block, Item::get(Item::PUMPKIN));
                        $block->getLevel()->dropItem($block, Item::get(Item::BEETROOT));
                        $block->getLevel()->dropItem($block, Item::get(Item::SUGARCANE));
                        $block->getLevel()->dropItem($block, Item::get(Item::CACTUS));
                        $block->getLevel()->dropItem($block, Item::get(Item::MELON));
                        $block->getLevel()->dropItem($block, Item::get(Item::DYE, 3));
                    }
                }
                return;
            }
            if ($player->getArmorInventory()->getBoots() instanceof FarmBoots) {
                $bone = false;
                foreach ($player->getInventory()->getContents(false) as $item) {
                    if ($item->getId() === Item::DYE && $item->getDamage() === 15) {
                        $bone = true;
                        break;
                    }
                }
                if ($bone) {
                    switch (($block = $player->getLevel()->getBlockAt($player->getX(), $player->getY(), $player->getZ()))->getId()) {
                        case 59:
                        case 142:
                        case 141:
                        case 244:
                            $meta = $block->getDamage();
                            $meta += mt_rand(2, 5);
                            if ($meta > 7) {
                                $meta = 7;
                            }
                            $newblock = $block;
                            $newblock->setDamage($meta);
                            $block->getLevelNonNull()->setBlock($block, $newblock, true, true);
                            $player->getInventory()->removeItem(Item::get(Item::DYE, 15, 1));
                            return;
                    }
                }
            }
        }
        #if ($event->getTo()->distance($event->getFrom()) >= 0.1){
        if ($player->getArmorInventory()->getHelmet() instanceof FarmHelmet) {
            if (($block = $player->getLevel()->getBlockAt($player->getX(), $player->getY() +2, $player->getZ(), false))->getId() !== Item::AIR) {
                $player->addEffect(new EffectInstance(Effect::getEffect(Effect::LEVITATION), 2147483646, 0, false));
            } elseif (($block = $player->getLevel()->getBlockAt($player->getX(), $player->getY() +1, $player->getZ(), false))->getId() !== Item::AIR) {
                $player->addEffect(new EffectInstance(Effect::getEffect(Effect::LEVITATION), 2147483646, 0, false));
            } else {
                $player->removeEffect(Effect::LEVITATION);
            }
        }     #}
    }

    public function onJump(PlayerJumpEvent $event): void
    {
        $player = $event->getPlayer();
        if ($player->getArmorInventory()->getHelmet() instanceof FarmHelmet) {
            if (($block = $player->getLevel()->getBlockAt($player->getX(), $player->getY() +2, $player->getZ(), false))->getId() !== Item::AIR) {
                $player->addEffect(new EffectInstance(Effect::getEffect(Effect::LEVITATION), 2147483646, 0, false));
            }elseif (($block = $player->getLevel()->getBlockAt($player->getX(), $player->getY() +1, $player->getZ(), false))->getId() !== Item::AIR) {
                $player->addEffect(new EffectInstance(Effect::getEffect(Effect::LEVITATION), 2147483646, 0, false));
            } else {
                $player->removeEffect(Effect::LEVITATION);
            }
        }
    }

    public function launch(ProjectileHitEvent $event): void
    {
        $entity = $event->getEntity()->getOwningEntity();
        if ($entity instanceof Player && $event->getEntity() instanceof EnderPearl){
            $entity->removeEffect(Effect::LEVITATION);
        }
    }
}
