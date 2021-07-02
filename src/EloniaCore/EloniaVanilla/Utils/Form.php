<?php


namespace EloniaCore\EloniaVanilla\Utils;


use EloniaCore\EloniaVanilla\Tiles\HopperTile;
use libs\jojoe77777\FormAPI\SimpleForm;
use pocketmine\Player;

class Form
{
    public static function Hopper(Player $player, HopperTile $tile): void
    {
        if ($tile->getUpgrade() !== 4){
            $form = new SimpleForm(function (Player $player, ?int $data)use($tile){
                if (!isset($data)) return;
            });
            $form->setTitle("Entonnoir - Niveau 1");
            $form->setContent("coucou");
        }else $player->sendMessage("§f[§gE§f] Cet entonnoir est au niveau maximum.");
    }

}