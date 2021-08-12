<?php

namespace EloniaCore\EloniaShop\Forms\Boutique\Categories;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaEconomy\Economy;
use EloniaCore\EloniaShop\Forms\Boutique\ConfirmationBoutiqueForm;
use libs\jojoe77777\FormAPI\SimpleForm;
use libs\willydugang\SimpleForm\BaseSimpleForm;
use pocketmine\Player;

class KitsCategoryBoutiqueForm extends BaseSimpleForm{
	protected function makeUI(SimpleForm $form, Player $player) : void{
		$form->setTitle("Elonia - Boutique - Kits");
		$form->setContent("§fPour voir le contenus des §gkits §ffaites §g/kits §fet séléctionner le §gkit\n§fque vous souhaitez voir !\n§Les kits s'utilise que une seule fois.");
		$form->addButton("Viking\n300 crédits", 0, 'textures/ui/viking');
		$form->addButton("Archer\n200 crédits", 0, 'textures/ui/archer');
		$form->addButton("Druide\n200 crédits", 0, 'textures/ui/druide');
	}

	protected function handler(Player $player, $data) : void{
		$playerCredit = Economy::getCreditMember($player);
		$manager = EloniaCore::getInstance()->getKits();
		$canBuy = false;
		switch($data){
			case 0:
				$price = 300;
				if($playerCredit >= $price){
					$callback = function(Player $player) use ($price, $manager){
						$isClaim = $manager->claimKit($player, 'viking');
						if($isClaim){
							Economy::remCreditMember($player->getName(), $price);
						}
					};
					$canBuy = true;
				}
				break;
			case 1:
				$price = 200;
				if($playerCredit >= $price){
					$callback = function(Player $player) use ($price, $manager){
						$isClaim = $manager->claimKit($player, 'archer');
						if($isClaim){
							Economy::remCreditMember($player->getName(), $price);
						}
					};
					$canBuy = true;
				}
				break;
			case 2:
				$price = 200;

				if($playerCredit >= $price){
					$callback = function(Player $player) use ($price, $manager){
						$isClaim = $manager->claimKit($player, 'druide');
						if($isClaim){
							Economy::remCreditMember($player->getName(), $price);
						}
					};
					$canBuy = true;
				}
				break;

		}

		if(!$canBuy){
			$player->sendMessage("§f[§gE§f] §cTu n'as pas assez de crédit pour cet achat");
		} else {
			new ConfirmationBoutiqueForm($player, $callback);
		}
	}
}