<?php

namespace EloniaCore\EloniaShop\Forms\Boutique;

use EloniaCore\EloniaShop\Forms\Boutique\Categories\KeysCategoryBoutiqueForm;
use EloniaCore\EloniaShop\Forms\Boutique\Categories\KitsCategoryBoutiqueForm;
use EloniaCore\EloniaShop\Forms\Boutique\Categories\RankCategoryBoutiqueForm;
use libs\jojoe77777\FormAPI\SimpleForm;
use libs\willydugang\SimpleForm\BaseSimpleForm;
use pocketmine\Player;

class CategoryBoutiqueForm extends BaseSimpleForm{

	protected function makeUI(SimpleForm $form, Player $player) : void{
		$form->setTitle("Elonia - Boutique");
		$form->setContent("§fLes §gachat §fsur la boutique ne sont pas §gremboursable §fdonc \nréfléchissez bien avant d'acheter !\n§fPour acheter des §gcrédits §frendez vous sur §gwww.eloniaskyblock.fr §f!");
		$form->addButton('Grade', 0, 'textures/ui/grade');
		$form->addButton('Kits', 0, 'textures/ui/kit');
		$form->addButton('Clé', 0, 'textures/ui/keyk');
	}

	protected function handler(Player $player, $data) : void{
		switch($data){
			case 0:
				new RankCategoryBoutiqueForm($player);
				break;
			case 1:
				new KitsCategoryBoutiqueForm($player);
				break;
			case 2:
				new KeysCategoryBoutiqueForm($player);
				break;
		}
	}
}