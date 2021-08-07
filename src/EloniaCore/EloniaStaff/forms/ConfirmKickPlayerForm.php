<?php


namespace EloniaCore\EloniaStaff\forms;


use libs\jojoe77777\FormAPI\CustomForm;
use libs\willydugang\SimpleForm\BaseCustomForm;
use pocketmine\Player;

class ConfirmKickPlayerForm extends BaseCustomForm
{

    private string $targetPlayerName;

    public function __construct(Player $player, string $targetPlayerName)
    {
        $this->targetPlayerName = $targetPlayerName;
        parent::__construct($player);
    }

    protected function makeUI(CustomForm $form, Player $player): void
    {
        $form->setTitle("Elonia staff [KICK]");
        $form->addLabel('');
        $form->addInput('Raison', 'insulte, ...');

    }

    protected function handler(Player $player, array $data): void
    {
        // TODO: Implement handler() method.
    }

}