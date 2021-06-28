<?php


namespace EloniaCore\EloniaQuest\Commands;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaQuest\Entities\other\NPC;
use EloniaCore\EloniaQuest\Quest;
use EloniaCore\EloniaQuest\Utils\SimpleChat;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\Player;
use pocketmine\Server;

class QuestCommand extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("quest", $core);
        $this->setDescription("Affiche la list des quêtes disponible");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            foreach (Quest::getQuest()->getManager()->getQuests() as $quest){
                $quest->loadCheckpoints();
            }
        }
    }
}