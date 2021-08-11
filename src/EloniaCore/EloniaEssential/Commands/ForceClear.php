<?php

namespace EloniaCore\EloniaEssential\Commands;

use pocketmine\command\CommandSender;
use EloniaCore\EloniaEssential\Entities\PirateEntity;
use pocketmine\command\PluginCommand;
use pocketmine\entity\Human;
use pocketmine\entity\Monster;
use pocketmine\entity\object\ExperienceOrb;
use pocketmine\entity\object\ItemEntity;
use pocketmine\Player;
use pocketmine\Server;

use EloniaCore\EloniaCore;

use EloniaCore\EloniaBox\Listeners\BoxAnimation;
use EloniaCore\EloniaEssential\Entities\EasterEgg;
use EloniaCore\EloniaModded\Entities\CauldronEntity;

class ForceClear extends PluginCommand
{
    private array $message;

    public function __construct(EloniaCore $core, array $message)
    {
        $this->message = $message;
        parent::__construct("forceclear", $core);
        $this->setDescription("ForceClear");
        $this->setPermission("forceclear.cmd");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            if (EloniaCore::getInstance()->getGroups()->hasPermission($sender, "forceclear.cmd")){
                $this->clear();
            }else $sender->sendMessage(EloniaCore::NO_PERM);
        }else $this->clear();
    }

    private function clear()
    {
        $clear = 0;
        foreach (Server::getInstance()->getLevels() as $level){
            foreach ($level->getEntities() as $entity){
                if (($entity instanceof ItemEntity or
                    $entity instanceof ExperienceOrb) and
                    !($entity instanceof Human) and
                    !($entity instanceof CauldronEntity) and
                    !($entity instanceof Monster) and
                    !($entity instanceof BoxAnimation) and
                    !($entity instanceof EasterEgg) and
                    !($entity instanceof PirateEntity)) {
                    $entity->flagForDespawn();
                    $clear++;
                }
            }
        }
        Server::getInstance()->broadcastMessage(str_replace("{clear}", $clear, $this->message[0]));
    }
}