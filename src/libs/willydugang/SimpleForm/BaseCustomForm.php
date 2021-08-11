<?php

namespace libs\willydugang\SimpleForm;


use libs\jojoe77777\FormAPI\CustomForm;
use pocketmine\Player;

abstract class BaseCustomForm extends CustomForm
{
    public function __construct(Player $player)
    {
        parent::__construct(null);
        $this->send($player);
    }

    private function send(Player $player){
        $this->makeUI($this, $player);
        $this->setCallable($this->makeHandler());
        $this->sendToPlayer($player);
    }

    abstract protected function makeUI(CustomForm $form, Player $player): void;

    private function makeHandler(): ?callable{
        return function (Player $player, ?array $data = null): void{
            if (!is_null($data)) {
                $this->handler($player, $data);
            }
        };
    }

    abstract protected function handler(Player $player, array $data): void;
}