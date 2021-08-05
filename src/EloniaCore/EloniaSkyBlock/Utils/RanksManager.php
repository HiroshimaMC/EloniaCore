<?php


namespace EloniaCore\EloniaSkyBlock\Utils;


use EloniaCore\EloniaSkyBlock\Entities\elonien\Elonien;
use EloniaCore\EloniaSkyBlock\Entities\island\Island;
use EloniaCore\EloniaSkyBlock\Generator\GeneratorManager;
use EloniaCore\EloniaSkyBlock\Skyblock;
use pocketmine\Player;

class RanksManager
{
	const RANK_LEVEL = [
		'...' => 0,
		'Starter' => 1,
		'Adventurer' => 2,
		'Knight' => 3,
		'Viking' => 4,
		'Expert' => 5,
		'Warrior' => 6,
		'King' => 7,
		'Lord' => 8,
		'Wizard' => 9,
		'Legend' => 10,
	];

    public static function getRank(Player $player): string
    {
        $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
        if ($elonien->hasIsland()){
            return $elonien->getIsland()->getRank();
        }else{
            return "...";
        }
    }

    public static function giveRank(Island $island, string $rank): void
    {
        switch ($rank){
			case "Starter":
				$island->sendMessage("§cIslandChat >>§f Votre île a débloqué le Rank $rank !\nVous pouvez désormais avoir accés aux Prunes, Oranges, Pommes et Pêches !");
				GeneratorManager::generateStarter($island);
				break;
			case "Adventurer":
                $island->sendMessage("§cIslandChat >>§f Votre île a débloqué le Rank $rank !\nVous pouvez désormais avoir accés aux FarmeurChest, SellChest et Soupe Magique !");
                GeneratorManager::generateAdventurer($island);
                break;
			case "Knight":
                $island->sendMessage("§cIslandChat >>§f Votre île a débloqué le Rank $rank !\nVous pouvez désormais avoir accés aux Graines de Maïs, Terre Fertile et Popcorn !");
                GeneratorManager::generateKnight($island);
                self::unlockTraitement($island);
                break;
            case "Viking":
                $island->sendMessage("§cIslandChat >>§f Votre île a débloqué le Rank $rank !\nVous pouvez désormais avoir accés aux Totem de Farm, Houe du Fermier et Grappin !");
                GeneratorManager::generateViking($island);
                break;
            case "Expert":
                $island->sendMessage("§cIslandChat >>§f Votre île a débloqué le Rank $rank !\nVous pouvez désormais avoir accés aux Ascenseur, Soupe de combat et Armure Farm !");
                GeneratorManager::generateExpert($island);
                self::unlockNether($island);
                break;
            case "Warrior":
                $island->sendMessage("§cIslandChat >>§f Votre île a débloqué le Rank $rank !\nVous pouvez désormais avoir accés aux Arc, flêche wither, flêche Tp et flêche echange !");
                GeneratorManager::generateWarrior($island);
                break;
            case "King":
                $island->sendMessage("§cIslandChat >>§f Votre île a débloqué le Rank $rank !\nVous pouvez désormais avoir accés aux Marteau !");
                GeneratorManager::generateKing($island);
                break;
            case "Lord":
                $island->sendMessage("§cIslandChat >>§f Votre île a débloqué le Rank $rank !\nVous pouvez désormais avoir accés aux Minerais de mercure, pépite de mercure et fragment de mercure !");
                GeneratorManager::generateLord($island);
                self::unlockMine($island);
                break;
            case "Wizard":
                $island->sendMessage("§cIslandChat >>§f Votre île a débloqué le Rank $rank !\nVous pouvez désormais avoir accés aux goutte de mercure, lingot de mercure et forge !");
                GeneratorManager::generateWizard($island);
                break;
            case "Legend":
                $island->sendMessage("§cIslandChat >>§f Votre île a débloqué le Rank $rank !\nVous pouvez désormais avoir accés aux armure mercure, tool mercure !");
                GeneratorManager::generateLegend($island);
                self::unlockEnd($island);
                break;
        }
        $island->setRank($rank);
    }

    private static function unlockTraitement(Island $island)
    {
        $island->setTraitement(true);
    }

    private static function unlockNether(Island $island)
    {
        $island->setNether(true);
    }

    private static function unlockMine(Island $island)
    {
        $island->setMine(true);
    }

    private static function unlockEnd(Island $island)
    {
        $island->setEnd(true);
    }


	/**
	 * @param Elonien $elonien
	 * @param string  $rank
	 *
	 * @return bool
	 */
    public static function elonienHasRank(Elonien $elonien, string $rank): bool{
		$island = $elonien->getIsland();
		if($island){
			$elonienRank = $island->getRank();
			$rankLevel = isset(RanksManager::RANK_LEVEL[$elonienRank]) ? RanksManager::RANK_LEVEL[$elonienRank] : 0;
			if($rankLevel < RanksManager::RANK_LEVEL[$rank]){
				return false;
			} else {
				return true;
			}
		} else {
			return false;
		}
	}

}