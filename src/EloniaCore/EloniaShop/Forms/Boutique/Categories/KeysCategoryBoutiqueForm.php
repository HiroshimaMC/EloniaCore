<?php

namespace EloniaCore\EloniaShop\Forms\Boutique\Categories;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaEconomy\Economy;
use libs\jojoe77777\FormAPI\SimpleForm;
use libs\willydugang\SimpleForm\BaseSimpleForm;
use pocketmine\Player;

class KeysCategoryBoutiqueForm extends BaseSimpleForm{
	protected function makeUI(SimpleForm $form, Player $player) : void{
		$form->setTitle("Elonia - Boutique crédit");
		$form->addButton("1 clé légendaire\n200 crédits");
		$form->addButton("5 clés légendaire\n1000 crédits");
		$form->addButton("10 clés légendaire\n2000 crédits");
		$form->addButton("30 clés légendaire\n6000 crédits");
		$form->addButton("1 clé rare\n150 crédits");
		$form->addButton("5 clés rare\n750 crédits");
		$form->addButton("10 clés rare\n1500 crédits");
	}

	protected function handler(Player $player, $data) : void{
		$playerCredit = Economy::getCreditMember($player);
		$canBuy = false;

		switch($data){
			case 0:
				$price = 200;
				if($playerCredit >= $price){
					//todo
					$canBuy = true;
				}
				break;
			case 1:
				$price = 1000;
				if($playerCredit >= $price){
					$canBuy = true;
				}
				break;
			case 2:
				$price = 2000;
				if($playerCredit >= $price){
					$canBuy = true;
				}
				break;
			case 3:
				$price = 6000;
				if($playerCredit >= $price){
					$canBuy = true;
				}
				break;
			case 4:
				$price = 150;
				if($playerCredit >= $price){
					$canBuy = true;
				}
				break;
			case 5:
				$price = 750;
				if($playerCredit >= $price){
					$canBuy = true;
				}
				break;
			case 6:
				$price = 1500;
				if($playerCredit >= $price){
					$canBuy = true;
				}
				break;
		}

		if(!$canBuy){
			$player->sendMessage("§f[§gE§f] §cTu n'as pas assez de crédit pour cet achat");
		}
	}
}