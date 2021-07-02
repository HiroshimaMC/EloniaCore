<?php

namespace EloniaCore\EloniaShop\Forms\Boutique\Categories;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaEconomy\Economy;
use libs\jojoe77777\FormAPI\SimpleForm;
use libs\willydugang\SimpleForm\BaseSimpleForm;
use pocketmine\Player;

class KitsCategoryBoutiqueForm extends BaseSimpleForm{
	protected function makeUI(SimpleForm $form, Player $player) : void{
		$form->setTitle("Elonia - Boutique crédit");
		$form->addButton("Viking\n300 crédits");
		$form->addButton("Archer\n200 crédits");
		$form->addButton("Druide\n200 crédits");
	}

	protected function handler(Player $player, $data) : void{
		$playerCredit = Economy::getCreditMember($player);
		$manager = EloniaCore::getInstance()->getKits();
		$canBuy = false;
		switch($data){
			case 0:
				$price = 300;
				if($playerCredit >= $price){
					$manager->claimKit($player, 'viking'); //todo kit
					$canBuy = true;
				}
				break;
			case 1:
				$price = 200;
				if($playerCredit >= $price){
					$manager->claimKit($player, 'archer');
					$canBuy = true;
				}
				break;
			case 2:
				$price = 200;

				if($playerCredit >= $price){
					$manager->claimKit($player, 'druide');
					$canBuy = true;
				}
				break;

		}

		if(!$canBuy){
			$player->sendMessage("§f[§gE§f] §cTu n'as pas assez de crédit pour cet achat");
		}
	}
}