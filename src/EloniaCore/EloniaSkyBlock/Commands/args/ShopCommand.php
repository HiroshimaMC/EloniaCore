<?php


namespace EloniaCore\EloniaSkyBlock\Commands\args;


use EloniaCore\EloniaSkyBlock\Commands\SkyblockCommand;
use EloniaCore\EloniaSkyBlock\Entities\elonien\Elonien;
use EloniaCore\EloniaSkyBlock\Forms\Settings;
use EloniaCore\EloniaSkyBlock\Skyblock;

class ShopCommand extends SkyblockCommand
{
    public function getName(): string
    {
        return "shop";
    }

    public function onCommand(Elonien $elonien, array $args): void
    {
        if ($elonien->hasIsland()) {
            if ($elonien->getIsland()->getRank() === "Adventurer"){
                ShopUI::main($elonien->getPlayer(), $elonien->getIsland());
            }else $elonien->sendMessage("§f[§gE§f] Vous n'avez pas le rang requis.");
        }else{
            $elonien->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "NEED-ISLAND"));
        }
    }
}