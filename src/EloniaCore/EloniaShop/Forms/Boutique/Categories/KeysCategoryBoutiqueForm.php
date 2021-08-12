<?php

namespace EloniaCore\EloniaShop\Forms\Boutique\Categories;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaEconomy\Economy;
use EloniaCore\EloniaShop\Forms\Boutique\ConfirmationBoutiqueForm;
use libs\jojoe77777\FormAPI\SimpleForm;
use libs\willydugang\SimpleForm\BaseSimpleForm;
use pocketmine\item\Item;
use pocketmine\Player;

class KeysCategoryBoutiqueForm extends BaseSimpleForm{
	protected function makeUI(SimpleForm $form, Player $player) : void{
		$form->setTitle("Elonia - Boutique - Clés");
		$form->setContent("§fPour voir le §gcontenus §fdes §gboxs §frendez vous sur notre site dans la catégorie §gwiki §f!");
		$form->addButton("1 clé légendaire\n200 crédits", 0, 'textures/ui/l1');
		$form->addButton("5 clés légendaire\n1000 crédits", 0, 'textures/ui/l2');
		$form->addButton("10 clés légendaire\n2000 crédits", 0, 'textures/ui/l3');
		$form->addButton("30 clés légendaire\n6000 crédits", 0, 'textures/ui/l4');
		$form->addButton("1 clé rare\n150 crédits", 0, 'textures/ui/r1');
		$form->addButton("5 clés rare\n750 crédits", 0, 'textures/ui/r2');
		$form->addButton("10 clés rare\n1500 crédits", 0, 'textures/ui/r3');
	}

	protected function handler(Player $player, $data) : void{
		$playerCredit = Economy::getCreditMember($player);
		$canBuy = false;

		switch($data){
			case 0:
				$price = 200;
				if($playerCredit >= $price){
					$callback = function(Player $player) use ($price){
						$player->getInventory()->addItem(Item::get(502, 0, 1));
						$player->sendMessage('§aTu as bien acheté 1 clé légendaire pour 200 crédits');
						Economy::remCreditMember($player->getName(), $price);
					};
					$canBuy = true;
				}
				break;
			case 1:
				$price = 1000;
				if($playerCredit >= $price){
					$callback = function(Player $player) use ($price){
						$player->getInventory()->addItem(Item::get(502, 0, 5));
						$player->sendMessage('§aTu as bien acheté 5 clés légendaire pour 1000 crédits');
						Economy::remCreditMember($player->getName(), $price);
					};

					$canBuy = true;
				}
				break;
			case 2:
				$price = 2000;
				if($playerCredit >= $price){
					$callback = function(Player $player) use ($price){
						$player->getInventory()->addItem(Item::get(502, 0, 10));
						$player->sendMessage('§aTu as bien acheté 10 clés légendaire pour 2000 crédits');
						Economy::remCreditMember($player->getName(), $price);
					};

					$canBuy = true;
				}
				break;
			case 3:
				$price = 6000;
				if($playerCredit >= $price){
					$callback = function(Player $player) use ($price){
						$player->getInventory()->addItem(Item::get(502, 0, 30));
						$player->sendMessage('§aTu as bien acheté 10 clés légendaire pour 6000 crédits');
						Economy::remCreditMember($player->getName(), $price);
					};

					$canBuy = true;
				}
				break;
			case 4:
				$price = 150;
				if($playerCredit >= $price){
					$callback = function(Player $player) use ($price){
						$player->getInventory()->addItem(Item::get(500, 0, 1));
						$player->sendMessage('§aTu as bien acheté 1 clé légendaire pour 150 crédits');
						Economy::remCreditMember($player->getName(), $price);
					};

					$canBuy = true;
				}
				break;
			case 5:
				$price = 750;
				if($playerCredit >= $price){
					$callback = function(Player $player) use ($price){
						$player->getInventory()->addItem(Item::get(500, 0, 5));
						$player->sendMessage('§aTu as bien acheté 5 clés légendaire pour 750 crédits');
						Economy::remCreditMember($player->getName(), $price);
					};
					$canBuy = true;
				}
				break;
			case 6:
				$price = 1500;
				if($playerCredit >= $price){
					$callback = function(Player $player) use ($price){
						$player->getInventory()->addItem(Item::get(500, 0, 10));
						$player->sendMessage('§aTu as bien acheté 10 clés légendaire pour 1500 crédits');
						Economy::remCreditMember($player->getName(), $price);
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