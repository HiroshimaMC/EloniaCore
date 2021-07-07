<?php

namespace libs\willydugang\SimpleForm;



use libs\jojoe77777\FormAPI\SimpleForm;
use pocketmine\Player;

abstract class BaseSimpleForm extends SimpleForm
{

    public function __construct(Player $player)
    {
        parent::__construct(null);
        $this->send($player);
    }

    final private function send(Player $player){
        $this->makeUI($this, $player);
        $this->setCallable($this->makeHandler());
        $this->sendToPlayer($player);
    }

    abstract protected function makeUI(SimpleForm $form, Player $player): void;

    final private function makeHandler(): ?callable{
        return function (Player $player, $data = null): void{
            if(!is_null($data)){
                $this->handler($player, $data);
            }
        };
    }
    abstract protected function handler(Player $player, $data): void;
}