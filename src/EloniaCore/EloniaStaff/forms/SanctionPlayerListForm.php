<?php

namespace EloniaCore\EloniaStaff\forms;

use libs\jojoe77777\FormAPI\SimpleForm;
use libs\willydugang\SimpleForm\BaseSimpleForm;
use pocketmine\Player;
use pocketmine\Server;

class SanctionPlayerListForm extends BaseSimpleForm
{

    private string $type;

    public function __construct(Player $player, string $type)
    {
        $this->type = $type;
        parent::__construct($player);
    }

    protected function makeUI(SimpleForm $form, Player $player): void
    {
        $form->setTitle("Elonia staff [{$this->type}]");
        $form->setContent('Sélectionnez un joueur');
        foreach (Server::getInstance()->getOnlinePlayers() as $player){
            $playerName = $player->getName();
            $form->addButton($playerName, -1, '', $playerName);
        }
    }

    protected function handler(Player $player, $data): void
    {
        switch ($this->type){
            case 'KICK':
                new ConfirmKickPlayerForm($player, $data);
                break;
        }
    }
}