<?php

namespace EloniaCore\EloniaShop\Forms\Boutique\Categories;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaEconomy\Economy;
use EloniaCore\EloniaGroups\Entities\GroupsEntity;
use EloniaCore\EloniaShop\Forms\Boutique\ConfirmationBoutiqueForm;
use libs\jojoe77777\FormAPI\SimpleForm;
use libs\willydugang\SimpleForm\BaseSimpleForm;
use pocketmine\Player;

class RankCategoryBoutiqueForm extends BaseSimpleForm{
	protected function makeUI(SimpleForm $form, Player $player) : void{
		$form->setTitle("Elonia - Boutique - Grades");
		$form->setContent("§fVoici la liste des §ggrades §fachetable sur §gElonia §f!\n§fPour savoir le contenus des §ggrades §frendez vous sur notre §gsite\ndans la catégorie §gwiki §f!");
		$form->addButton("Vip\n500 crédits", 0, 'textures/ui/vip');
		$form->addButton("MVP\n1000 crédits", 0, 'textures/ui/mvp');
		$form->addButton("Suprême\n2000 crédits", 0, 'textures/ui/supreme');
	}

	protected function handler(Player $player, $data) : void{
		$playerCredit = Economy::getCreditMember($player);
		$canBuy = false;
		switch($data){
			case 0:
				$price = 500;
				if($playerCredit >= $price){
					$callback = function(Player $player) use ($price){
						$vip = EloniaCore::getInstance()->getGroups()->getGroup('VIP');
						if($vip instanceof GroupsEntity){
							EloniaCore::getInstance()->getGroups()->setPlayerGroup($player, $vip);
						}
						$player->sendMessage("§f[§gE§f] §aTu as bien acheté le rank vip");
						Economy::remCreditMember($player->getName(), $price);
					};

					$canBuy = true;
				}
				break;
			case 1:
				$price = 1000;
				if($playerCredit >= $price){
					$callback = function(Player $player) use ($price){
						$mvp = EloniaCore::getInstance()->getGroups()->getGroup('MVP');
						if($mvp instanceof GroupsEntity){
							EloniaCore::getInstance()->getGroups()->setPlayerGroup($player, $mvp);
						}
						$player->sendMessage("§f[§gE§f] §aTu as bien acheté le rank mvp");
						Economy::remCreditMember($player->getName(), $price);
					};

					$canBuy = true;
				}
				break;
			case 2:
				$price = 2000;
				if($playerCredit >= $price){
					$callback = function(Player $player) use ($price){
						$supreme = EloniaCore::getInstance()->getGroups()->getGroup('Suprême');
						if($supreme instanceof GroupsEntity){
							EloniaCore::getInstance()->getGroups()->setPlayerGroup($player, $supreme);
						}
						$player->sendMessage("§f[§gE§f] §aTu as bien acheté le rank suprême");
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