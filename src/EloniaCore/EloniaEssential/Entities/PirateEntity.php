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
		'502:0:2',
		'335:0:25',
		'397:0:1',
	];

	public function onInteract(Player $player, Item $itemHand){
		if($itemHand->getId() === 271 and $player->isOp()){
			$this->kill();
			return;
		}
		if(EloniaCore::getInstance()->getEssential()->hasRecoverEasterEggReward($player)){
			$player->sendMessage('§5EasterEgg> §cTu as déjà récupéré la récompense !');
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
				$player->sendMessage('§5EasterEgg> §fFélicitation ! Tu as trouvé toutes les pièces, je te partage donc mon trésor !');
				EloniaCore::getInstance()->getEssential()->onRecoverEasterEggReward($player);
				return;
			}
			$player->sendMessage("§5EasterEgg> §fTu dois encore trouver §5 ". (50 - $i) ." §fpièces avant de recevoir ta récompense !");
			return;
		}
		if(!$this->namedtag->hasTag('VisitedPlayer')){
			$this->namedtag->setString('VisitedPlayer', $player->getName());
		} else {
			$visitedPlayer = explode(', ', $this->namedtag->getString('VisitedPlayer'));
			$visitedPlayer[] = $player->getName();
			$this->namedtag->setString('VisitedPlayer', implode(', ', $visitedPlayer));
		}
		$player->sendMessage('§5EasterEgg> §fMMh, es - tu prêt pour la chasse aux trésors ? Récolte les 50 pièces caché dans le spawn et reviens me voir une fois le trésor rassemblé !');
	}

	public function hasVisited(Player $player): bool{
		if(!$this->namedtag->hasTag('VisitedPlayer')){
			return false;
		}
		$visitedPlayer = explode(', ', $this->namedtag->getString('VisitedPlayer'));
		return in_array($player->getName(), $visitedPlayer);
	}
}