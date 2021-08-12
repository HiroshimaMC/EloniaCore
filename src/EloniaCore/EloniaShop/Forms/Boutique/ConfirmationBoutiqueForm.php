<?php


namespace EloniaCore\EloniaShop\Forms\Boutique;


use libs\jojoe77777\FormAPI\SimpleForm;
use libs\willydugang\SimpleForm\BaseSimpleForm;
use pocketmine\Player;

class ConfirmationBoutiqueForm extends BaseSimpleForm{

	private $callback;

	public function __construct(Player $player, callable$callback){
		$this->callback = $callback;
		parent::__construct($player);
	}

	protected function makeUI(SimpleForm $form, Player $player) : void{
		$form->setTitle("Elonia - Boutique");
		$form->setContent("Voulez-vous confirmer votre achat ?");
		$form->addButton('Acheter', 0, 'textures/ui/grade');
		$form->addButton('Annuler', 0, 'textures/ui/kit');
	}

	protected function handler(Player $player, $data) : void{
		if($data === 0){
			$callback = $this->callback;
			if($callback){
				$callback($player);
			}
		}
	}
}