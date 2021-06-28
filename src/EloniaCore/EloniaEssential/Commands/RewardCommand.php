<?php


namespace EloniaCore\EloniaEssential\Commands;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaEssential\Essential;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\Player;
use pocketmine\plugin\Plugin;

class RewardCommand extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("reward", $core);
        $this->setDescription("Récupérer la récompense journalière");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        $manager = EloniaCore::getInstance()->getEssential();
        if ($sender instanceof Player){
            if ($manager->checkReward($sender)){
                $manager->giveRewardTo($sender);
            }
        }else $sender->sendMessage(EloniaCore::CONSOLE);
    }
}