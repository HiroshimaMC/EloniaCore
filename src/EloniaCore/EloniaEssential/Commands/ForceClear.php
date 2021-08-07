<?php


namespace EloniaCore\EloniaEssential\Commands;


use EloniaCore\EloniaBox\Listeners\BoxAnimation;
use EloniaCore\EloniaCore;
use EloniaCore\EloniaEssential\Entities\EasterEgg;
use EloniaCore\EloniaEssential\Essential;
use EloniaCore\EloniaModded\Entities\CauldronEntity;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\entity\Creature;
use pocketmine\entity\Human;
use pocketmine\entity\Monster;
use pocketmine\entity\object\ItemEntity;
use pocketmine\Player;
use pocketmine\plugin\Plugin;
use pocketmine\Server;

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
            }else{
                $sender->sendMessage(EloniaCore::NO_PERM);
            }
        }else{
            $this->clear();
        }
    }

    private function clear()
    {
        $clear = 0;
        foreach (Server::getInstance()->getLevels() as $level){
            foreach ($level->getEntities() as $entity){
                if (
                    $entity instanceof CauldronEntity
                    OR $entity instanceof Monster
                    OR $entity instanceof BoxAnimation
                    OR $entity instanceof EasterEgg
                ){
                    continue;
                }
                if($entity instanceof ItemEntity){
                    $entity->close();
                    $clear++;
                }else if($entity instanceof Creature && !$entity instanceof Human){
                    $entity->close();
                    $clear++;
                }
            }
        }
        Server::getInstance()->broadcastMessage(str_replace("{clear}", $clear, $this->message[0]));
    }
}