<?php


namespace EloniaCore\EloniaEssential\Commands;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaEssential\Essential;
use EloniaCore\EloniaModded\Entities\CauldronEntity;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\entity\Human;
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
                if (!($entity instanceof Human OR $entity instanceof CauldronEntity)){
                    $entity->flagForDespawn();
                    $clear++;
                }
            }
        }
        Server::getInstance()->broadcastMessage(str_replace("{clear}", $clear, $this->message[0]));
    }
}