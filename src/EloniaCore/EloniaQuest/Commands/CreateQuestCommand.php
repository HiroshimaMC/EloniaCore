<?php


namespace EloniaCore\EloniaQuest\Commands;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaQuest\Forms\Create;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\Player;

class CreateQuestCommand extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("createquest", $core);
        $this->setDescription("Crée une quête");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            if (EloniaCore::getInstance()->getGroups()->hasPermission($sender, "create.quest")){
                Create::CreatePart1($sender);
            }else{
                $sender->sendMessage(EloniaCore::NO_PERM);
            }
        }
    }

}