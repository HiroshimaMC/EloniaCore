<?php


namespace EloniaCore\EloniaEssential\Commands;


use EloniaCore\EloniaCore;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\entity\Entity;
use pocketmine\Player;
use pocketmine\plugin\Plugin;

class LeaderboardCommand extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("leaderboard", $core);
        $this->setDescription("Leaderboard");
        $this->setPermission("leaderboard.cmd");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            if (EloniaCore::getInstance()->getGroups()->hasPermission($sender, "leaderboard.cmd")){
                if (isset($args[0])){
                    switch ($args[0]){
                        case "money":
                            $entity = Entity::createEntity("moneytop", $sender->getLevel(), Entity::createBaseNBT($sender));
                            $entity->spawnToAll();
                            break;
                        case "credit":
                            $entity = Entity::createEntity("credittop", $sender->getLevel(), Entity::createBaseNBT($sender));
                            $entity->spawnToAll();
                            break;
                        case "kill":
                            $entity = Entity::createEntity("killtop", $sender->getLevel(), Entity::createBaseNBT($sender));
                            $entity->spawnToAll();
                            break;
                        case "vote":
                            $entity = Entity::createEntity("votetop", $sender->getLevel(), Entity::createBaseNBT($sender));
                            $entity->spawnToAll();
                            break;
                    }
                }else $sender->sendMessage("§[§gE§f] Il manque un argument à la commande (/leaderboard money, vote, credit, kill)");
            }else $sender->sendMessage(EloniaCore::NO_PERM);
        }else $sender->sendMessage(EloniaCore::CONSOLE);
    }

}