<?php


namespace EloniaCore\EloniaEssential\Commands;


use EloniaCore\EloniaCore;
use pocketmine\block\Block;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\inventory\CraftingGrid;
use pocketmine\network\mcpe\protocol\ContainerOpenPacket;
use pocketmine\network\mcpe\protocol\types\WindowTypes;
use pocketmine\Player;
use pocketmine\plugin\Plugin;
use pocketmine\utils\BinaryStream;

class CraftCommand extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("craft", $core);
        $this->setPermission("craft.cmd");
        $this->setDescription("Ouvre l'interface de l'établie.");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if($sender instanceof Player){
            if (EloniaCore::getInstance()->getGroups()->hasPermission($sender, "craft.cmd")){
                $block = Block::get(Block::CRAFTING_TABLE);
                $block->x = (int)floor($sender->x);
                $block->y = (int)floor($sender->y) - 2;
                $block->z = (int)floor($sender->z);
                $block->level = $sender->getLevel();
                $block->level->sendBlocks([$sender], [$block]);
                $sender->setCraftingGrid(new CraftingGrid($sender, CraftingGrid::SIZE_BIG));
                if (!array_key_exists($windowId = Player::HARDCODED_CRAFTING_GRID_WINDOW_ID, $sender->openHardcodedWindows)) {
                    $pk = new ContainerOpenPacket();
                    $pk->windowId = $windowId;
                    $pk->type = WindowTypes::WORKBENCH;
                    $pk->x = $sender->getFloorX();
                    $pk->y = $sender->getFloorY() - 2;
                    $pk->z = $sender->getFloorZ();
                    $sender->sendDataPacket($pk);
                    $sender->openHardcodedWindows[$windowId] = true;
                }
            }else $sender->sendMessage(EloniaCore::VIP_PERM);
        }else $sender->sendMessage(EloniaCore::CONSOLE);
    }
}