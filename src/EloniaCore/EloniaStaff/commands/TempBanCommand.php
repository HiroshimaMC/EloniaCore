<?php


namespace EloniaCore\EloniaStaff\commands;


use EloniaCore\EloniaCore;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\Player;
use pocketmine\plugin\Plugin;

class TempBanCommand extends PluginCommand
{
    public function __construct()
    {
        parent::__construct('tempban', EloniaCore::getInstance());
        $this->setDescription('Bannir temporairement un joueur');
        $this->setUsage('/tempban [player] [1m, 3h, 2d, 4w] [reason]');
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if($sender instanceof Player){
            if (!EloniaCore::getInstance()->getGroups()->hasPermission($sender, "ban.command")) {
                $sender->sendMessage("§cTu n'as pas la permission d'utiliser cette commande");
                return;
            }
            $argsCount = count($args);
            switch ($argsCount){

            }
        }

    }
}