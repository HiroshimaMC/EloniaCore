<?php


namespace EloniaCore\EloniaKits\Forms;


use EloniaCore\EloniaCore;
use libs\jojoe77777\FormAPI\SimpleForm;
use pocketmine\Player;

class Kit
{
    public static function ListKit(Player $player): void
    {
        $manager = EloniaCore::getInstance()->getKits();
        $form = new SimpleForm(function (Player $player, $data = null){
           if (is_null($data)) return;
           self::InfoKit($player, $data);
        });
        $form->setTitle("Elonia - Kit");
        foreach ($manager->getKits() as $kit){
            $status = $manager->getStatusFor($player, strtolower($kit));
            $form->addButton("Kit $kit\n$status", -1, "", $kit);
        }
        $form->sendToPlayer($player);
    }

    private static function InfoKit(Player $player, $kit): void
    {
        $manager = EloniaCore::getInstance()->getKits();
        $kitName = strtoupper($kit);
        if ($player->hasPermission("kit.$kit")){
            $form = new SimpleForm(function (Player $player, ?int $data)use($manager, $kit) {
                if (is_null($data)) return;
                if ($data === 0){
                    $manager->claimKit($player, strtolower($kit));
                }
            });
            $form->setTitle("Elonia - Kit");
            $status = $manager->getStatusFor($player, strtolower($kit));
            $contenu = $manager->getContenuFor($kit);
            $form->setContent("§fStatut: $status\n\n§fContenu: $contenu");
            $form->addButton("Récupérer le kit");
            $form->addButton("§4Quitter");
            $form->sendToPlayer($player);
        }else $player->sendMessage("§f[§gE§f] Ce Kit nécessite le grade $kitName");
    }

}