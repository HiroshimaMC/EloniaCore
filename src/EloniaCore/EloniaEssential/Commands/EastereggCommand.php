<?php


namespace EloniaCore\EloniaEssential\Commands;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaEssential\Entities\EasterEgg;
use EloniaCore\EloniaEssential\Entities\PirateEntity;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\command\utils\InvalidCommandSyntaxException;
use pocketmine\entity\Entity;
use pocketmine\Player;
use pocketmine\plugin\Plugin;

class EastereggCommand extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("easteregg", $core);
        $this->setDescription("Spawn un easteregg piece ou pirate");
        $this->setPermission("easteregg.cmd");
        $this->setUsage('/easteregg [piece|pirate] [name]');
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {


		if (!($sender instanceof Player)) {
			$sender->sendMessage(EloniaCore::CONSOLE);
			return;
		}
    	if(count($args) === 0){
    		throw new InvalidCommandSyntaxException();
		}
		$target = array_shift($args);
		$nameToSet = array_shift($args);
    	switch($target){
			case 'pirate':
				$nbt = Entity::createBaseNBT($sender, null, $sender->getYaw(), $sender->getPitch());
				$skinTag = $sender->namedtag->getCompoundTag("Skin");
				assert($skinTag !== null);
				$nbt->setTag(clone $skinTag);
				$nbt->setString("CustomName", $nameToSet ?? $sender->getName());
				$slapper = new PirateEntity($sender->getLevel(), $nbt);
				$slapper->getInventory()->setItemInHand($sender->getInventory()->getItemInHand());
				$slapper->spawnToAll();
				$sender->sendMessage('§aTu as bien fait spawn le pirate du easterEgg');
				break;
			case 'piece':
				$piece = new EasterEgg($sender->getLevel(), EloniaCore::getInstance()->getEssential()->getPieceNbt($sender));
				$piece->initializeEntity();
				$piece->spawnToAll();
				$sender->sendMessage('§aTu as bien fait spawn la pièce du easterEgg');
				break;
			default:
				throw new InvalidCommandSyntaxException();
		}

    }

}