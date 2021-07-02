<?php


namespace EloniaCore\EloniaEssential\Commands;


use EloniaCore\EloniaCore;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\entity\Entity;
use pocketmine\Player;
use pocketmine\plugin\Plugin;

class EastereggCommand extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("easteregg", $core);
        $this->setDescription("Spawn un easteregg");
        $this->setPermission("easteregg.cmd");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            if (EloniaCore::getInstance()->getGroups()->hasPermission($sender, "easteregg.cmd")){
                $entity = Entity::createEntity("easterEgg", $sender->getLevel(), Entity::createBaseNBT($sender));
                $entity->spawnToAll();
            }
        }else $sender->sendMessage(EloniaCore::CONSOLE);
    }

}