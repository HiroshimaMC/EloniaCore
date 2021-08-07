<?php


namespace EloniaCore\EloniaEssential\Entities;


use EloniaCore\EloniaCore;
use pocketmine\entity\Human;
use pocketmine\item\Item;
use pocketmine\Player;
use pocketmine\Server;

class PirateEntity extends Human{
	protected $gravity = 0;

	const REWARD = [
		'1:0:1',
		'2:0:1',
		'3:0:1',
	];

	public function onInteract(Player $player, Item $itemHand){
		if($itemHand->getId() === 271 and $player->isOp()){
			$this->kill();
			return;
		}
		if(EloniaCore::getInstance()->getEssential()->hasRecoverEasterEggReward($player)){
			$player->sendMessage('§aTu es trop gourmand ! Tu as déjà reçu ta récompense');
			return;
		}
		if($this->hasVisited($player)){
			$i = 0;
			foreach(Server::getInstance()->getLevels() as $level){
				foreach($level->getEntities() as $entity){
					if($entity instanceof EasterEgg){
						if($entity->hasVisited($player)){
							$i++;
						}
					}
				}
			}
			if($i >= 50){
				$items = array_map(function($encodedItem){
					$idMetaAmount = explode(':', $encodedItem);
					return Item::get($idMetaAmount[0], $idMetaAmount[1], $idMetaAmount[2]);
				}, self::REWARD);
				$player->getInventory()->addItem(...$items);
				$player->sendMessage('§aTu as trouvé tout les easters eggs ! Voici ta récompense');
				EloniaCore::getInstance()->getEssential()->onRecoverEasterEggReward($player);
				return;
			}
			$player->sendMessage("§cTu dois encore trouver ". (50 - $i) ." easter egg avant la récompense");
			return;
		}
		if(!$this->namedtag->hasTag('VisitedPlayer')){
			$this->namedtag->setString('VisitedPlayer', $player->getName());
		} else {
			$visitedPlayer = explode(', ', $this->namedtag->getString('VisitedPlayer'));
			$visitedPlayer[] = $player->getName();
			$this->namedtag->setString('VisitedPlayer', implode(', ', $visitedPlayer));
		}
		$player->sendMessage('§aTu viens de débloquer la chasse au trésor !');
	}

	public function hasVisited(Player $player): bool{
		if(!$this->namedtag->hasTag('VisitedPlayer')){
			return false;
		}
		$visitedPlayer = explode(', ', $this->namedtag->getString('VisitedPlayer'));
		return in_array($player->getName(), $visitedPlayer);
	}
}