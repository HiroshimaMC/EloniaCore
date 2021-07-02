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
		$form->setTitle("Elonia - Boutique crédit");
		$form->addButton('Grade');
		$form->addButton('Kits');
		$form->addButton('Clé');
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