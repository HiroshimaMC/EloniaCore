<?php


namespace EloniaCore\EloniaVanilla\Blocks;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaVanilla\Tiles\SpawnerTile;
use libs\jojoe77777\FormAPI\SimpleForm;
use pocketmine\block\Block;
use pocketmine\block\MonsterSpawner;
use pocketmine\entity\Entity;
use pocketmine\item\enchantment\Enchantment;
use pocketmine\item\Item;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\IntTag;
use pocketmine\Player;
use pocketmine\tile\Tile;

class SpawnerBlock extends MonsterSpawner
{
    public function onActivate(Item $item, Player $player = null): bool
    {
        $tile = $this->getLevel()->getTile($this);
        if ($item->getId() !== Item::SPAWN_EGG) return false;
        $egg = [11 => Entity::COW, 12 => Entity::PIG, 13 => Entity::SHEEP, 33 => Entity::CREEPER, 38 => Entity::ENDERMAN, 35 => Entity::SPIDER, 43 => Entity::BLAZE, 32 =>Entity::ZOMBIE, 34 =>Entity::SKELETON, 36 =>Entity::ZOMBIE_PIGMAN];
        if ($tile instanceof SpawnerTile) {
         if ($tile->getSpawner() === 0){
             $tile->setSpawner($egg[$item->getDamage()] ?? 0);
             $item->pop(1);
         }else{
             if ($item->getDamage() === $tile->getSpawner()){
                 if ($tile->getUpgrade() < 3){
                     $player->getInventory()->removeItem(Item::get(Item::SPAWN_EGG, $tile->getSpawner(), 1));
                     $tile->addUpgrade();
                 }else $player->sendMessage("§f[§gE§f] Ce Spawner a déjà atteint le niveau maximum.");
             }else $player->sendMessage("§f[§gE§f] Ce n'est pas le bon type d'oeuf.");
         }
        }
        return true;
    }

    public function place(Item $item, Block $blockReplace, Block $blockClicked, int $face, Vector3 $clickVector, Player $player = null): bool
    {
        $tile = Tile::createTile("SpawnerTile", $this->getLevel(), SpawnerTile::createNBT($this, $face, $item, $player));
		$nametag = $item->getNamedTag();
		if($nametag->hasTag('SpawnerType', IntTag::class) && $nametag->hasTag('Upgrade', IntTag::class)){
			if($tile instanceof SpawnerTile){
				$tile->setSpawner($nametag->getInt('SpawnerType'));
				$i = 1;
				$upgrade = $nametag->getInt('Upgrade');
				while($i > $upgrade){
					$tile->addUpgrade();
					$i++;
				}
			}
		}

        return parent::place($item, $blockReplace, $blockClicked, $face, $clickVector, $player);
    }

    public function getDrops(Item $item): array
    {
        return [];
    }

    public function getSilkTouchDrops(Item $item): array
    {
        return [];
    }

    public function onBreak(Item $item, Player $player = null): bool
    {
        $parent = parent::onBreak($item, $player);
        if (!$item->hasEnchantment(Enchantment::SILK_TOUCH)) return $parent;
        $tile = $this->getLevel()->getTile($this);
        if ($tile instanceof SpawnerTile) {
            $spawner = Item::get(Item::MOB_SPAWNER, 0, 1);
            $spawner->getNamedTag()->setInt('SpawnerType', $tile->getSpawner());
            $spawner->getNamedTag()->setInt('Upgrade', $tile->getUpgrade());
            $spawner->setLore(["§7{$tile->getUpgrade()}x §f{$this->entityName($tile->getSpawner())}"]);
            $this->getLevel()->dropItem($this->add(0.5, 0.5, 0.5), $spawner);
			$tile->text->setInvisible(true);
			$this->level->addParticle($tile->text, $this->level->getPlayers());
        }
        return $parent;
    }

    private function entityName(?int $getSpawner): string
    {
        $egg = [11 => "Vache", 12 => "Cochon", 13 => "Mouton", 33 => "Crepper", 38 => "Enderman", 35 => "Araignée", 43 => "Blaze", 32 => "Zombie", 34 => "Squelette", 36 => "Pigmen"];
        return $egg[$getSpawner] ?? "Inconnu";
    }

    /*private function Upgrade(?Player $player, SpawnerTile $tile): void
    {
            $form = new SimpleForm(function (Player $player, ?int $data) use ($tile) {
                if (!isset($data)) return;
                switch ($data) {
                    case 0:
                        if ($tile->getUpgrade() < 3){
                            foreach ($player->getInventory()->getContents(false) as $item){
                                if ($item->getId() === Item::SPAWN_EGG && $item->getDamage() === $tile->getSpawner()){

                                }
                            }
                        }else $player->sendMessage("§f[§gE§f] Vous avez déjà ajouter le nombre d'oeuf maximum.");
                        break;
                }
            });
            $form->setTitle("Amélioration");
            $form->setContent("1 oeuf: ");
            $form->addButton("Ajouter un oeuf");
            $form->addButton("Quitter");
            $form->sendToPlayer($player);
    }*/


}