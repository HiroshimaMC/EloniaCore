<?php


namespace EloniaCore\commands;


use EloniaCore\Entities\BoxEntity;
use EloniaCore\Main;
use pocketmine\command\CommandSender;
use pocketmine\entity\Entity;

use pocketmine\Server;
use pocketmine\item\Item;

use pocketmine\nbt\tag\StringTag;

class BoxCommand extends \pocketmine\command\PluginCommand
{

    public function __construct()
    {
        parent::__construct("box", Main::getInstance());
        $this->setDescription("Box - Elonia");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if(!$sender->isOp()) {
            return $sender->sendMessage("§c- §7Vous n'avez pas la permission.");
        }
        
        if(empty($args[0])) return $sender->sendMessage("Écrivez le type de box pour la faire spawn.");
        
        $types = ["Boutique", "Vote", "Premium", "Event", "Elementaire"];

       if($args[0] === "key" and (empty($args[1]) or empty($args[2]) or empty($args[3]))) return $sender->sendMessage("Écrivez : /box key (type) (joueur) (nombre)");
       if($args[0] === "key" and !empty($args[1]) and !empty($args[2]) and !empty($args[3]))
       {

           if(!in_array($args[1], $types)) return $sender->sendMessage("Cette key n'existe pas ". implode(", ", $types)); 

           $player = Server::getInstance()->getPlayer($args[2]);

           if($player === null) return $sender->sendMessage("Ce joueur n'est pas connecté");
            
           $item = Item::get(BoxEntity::KEY_ID, 0, $args[3]);
           $item->setCustomName($args[1]);

          if($player->getInventory()->canAddItem($item)) {
              $player->getInventory()->addItem($item);
          } else {
              $player->getLevel()->dropItem($player->asVector3(), $item);
          } 

          $player->sendMessage("Vous avez eu une clef {$args[1]}");
           return true;

       } 

        if(!in_array($args[0], $types)) return $sender->sendMessage("Cette box n'existe pas voilà les type : ". implode(", ", $types));

        $nbt = Entity::createBaseNBT($sender->asVector3());
        $nbt->setTag(clone $sender->namedtag->getTag("Skin"));
        $nbt->setString("type", $args[0]);

        $box = Entity::createEntity("BoxEntity", $sender->getLevel(), $nbt, null);

        $box->yaw = $sender->getYaw();
        
        if($box !== null) $box->spawnToAll();

        $sender->sendMessage("§a- §fVous avez spawn la box avec succés !");

    }

}