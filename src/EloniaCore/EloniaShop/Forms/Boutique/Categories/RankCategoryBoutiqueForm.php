<?php

namespace EloniaCore\EloniaShop\Forms\Boutique\Categories;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaEconomy\Economy;
use libs\jojoe77777\FormAPI\SimpleForm;
use libs\willydugang\SimpleForm\BaseSimpleForm;
use pocketmine\Player;

class RankCategoryBoutiqueForm extends BaseSimpleForm{
	protected function makeUI(SimpleForm $form, Player $player) : void{
		$form->setTitle("Elonia - Boutique crédit");
		$form->addButton("Vip\n500 crédits");
		$form->addButton("MVP\n1000 crédits");
		$form->addButton("Suprême\n2000 crédits");
	}

	protected function handler(Player $player, $data) : void{
		$playerCredit = Economy::getCreditMember($player);
		$canBuy = false;
		switch($data){
			case 0:
				if($playerCredit >= 500){
					$vip = EloniaCore::getInstance()->getGroups()->getGroup('vip');
					if($vip){
						EloniaCore::getInstance()->getGroups()->setPlayerGroup($player, $vip);
					}
					Economy::remCreditMember($player, 500);
					$canBuy = true;
					$player->sendMessage("§f[§gE§f] §aTu as bien acheté le rank vip");
				}
				break;
			case 1:
				if($playerCredit >= 1000){
					$mvp = EloniaCore::getInstance()->getGroups()->getGroup('mvp');
					if($mvp){
						EloniaCore::getInstance()->getGroups()->setPlayerGroup($player, $mvp);
					}
					Economy::remCreditMember($player, 1000);
					$canBuy = true;
					$player->sendMessage("§f[§gE§f] §aTu as bien acheté le rank mvp");
				}
				break;
			case 2:
				if($playerCredit >= 2000){
					$supreme = EloniaCore::getInstance()->getGroups()->getGroup('suprême');
					if($supreme){
						EloniaCore::getInstance()->getGroups()->setPlayerGroup($player, $supreme);
					}
					Economy::remCreditMember($player, 2000);
					$canBuy = true;
					$player->sendMessage("§f[§gE§f] §aTu as bien acheté le rank suprême");
				}
				break;

		}
		if(!$canBuy){
			$player->sendMessage("§f[§gE§f] §cTu n'as pas assez de crédit pour cet achat");
		}
	}
}