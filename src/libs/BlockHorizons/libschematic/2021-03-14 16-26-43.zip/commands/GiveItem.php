<?php


namespace EloniaCore\commands;


use EloniaCore\Main;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\item\Item;
use pocketmine\Server;

class GiveItem extends PluginCommand
{
    /**
     * @var Main
     */
    private $m;

    public function __construct(Main $main)
    {
        $this->m = $main;
        parent::__construct("giveitem", $main);
        $this->setDescription("GiveItem - Elonia");
        $this->setPermission("give.item");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if (!$this->testPermission($sender)){
            return false;
        }
        if (count($args) === 2) {
            foreach (Server::getInstance()->getOnlinePlayers() as $pl) {
                if ($pl->getName() == $args[0]) {
                    $it = explode(":", $args[1]);
                    $item = Item::get($it[0], $it[1], $it[2]);
                    if ($pl->getInventory()->canAddItem($item) == true) {
                        $pl->getInventory()->addItem($item);
                    } else {
                        $lvl = $pl->getLevel();
                        $lvl->dropItem($pl, $item);
                    }

                }else{
                    $sender->sendMessage("Ce joueur n'est pas connecté ou / n'est pas inscrit sur le serveur : $args[0].");
                }
            }
            return true;
        }else{
            $sender->sendMessage("Manque d'arguments");
            return false;
        }
    }

}