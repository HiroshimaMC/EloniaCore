<?php


namespace EloniaCore\EloniaEssential\Entities;


use pocketmine\entity\Human;
use pocketmine\item\Item;
use pocketmine\level\Level;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\Player;
use pocketmine\Server;

class EasterEgg extends Human
{
	protected $gravity = 0;

	public function __construct(Level $level, CompoundTag $nbt){
		parent::__construct($level, $nbt);
		$this->setScale(0.75);

	}

	public function initializeEntity(){
		$this->y = $this->getFloorY() - 0.2;
	}


	public function onInteract(Player $player, Item $itemHand){
		if($itemHand->getId() === 271 and $player->isOp()){
			$this->kill();
			return;
		}
		$hasVisitedPirate = false;
		foreach(Server::getInstance()->getLevels() as $level){
			foreach($level->getEntities() as $entity){
				if($entity instanceof PirateEntity){
					if($entity->hasVisited($player)){
						$hasVisitedPirate = true;
						break 2;
					}
				}
			}
		}
		if(!$hasVisitedPirate){
			$player->sendMessage('§5EasterEgg> §cTu dois aller parler au pirate avant de débloquer la chasse aux trésors !');
			return;
		}

		if($this->hasVisited($player)){
			$player->sendMessage('§5EasterEgg> §cTu as déjà récolté cette pièce !');
			return;
		}
		if(!$this->namedtag->hasTag('VisitedPlayer')){
			$this->namedtag->setString('VisitedPlayer', $player->getName());
		} else {
			$visitedPlayer = explode(', ', $this->namedtag->getString('VisitedPlayer'));
			$visitedPlayer[] = $player->getName();
			$this->namedtag->setString('VisitedPlayer', implode(', ', $visitedPlayer));
		}
		$player->sendMessage('§5EasterEgg> §fTu as bien récolté cette pièce !');
    }

    public function hasVisited(Player $player): bool{
		if(!$this->namedtag->hasTag('VisitedPlayer')){
			return false;
		}
		$visitedPlayer = explode(', ', $this->namedtag->getString('VisitedPlayer'));
		return in_array($player->getName(), $visitedPlayer);
	}

}