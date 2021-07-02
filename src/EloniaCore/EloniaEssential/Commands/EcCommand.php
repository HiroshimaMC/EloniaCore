<?php


namespace EloniaCore\EloniaEssential\Commands;


use EloniaCore\EloniaCore;
use pocketmine\block\Block;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\IntTag;
use pocketmine\nbt\tag\StringTag;
use pocketmine\Player;
use pocketmine\plugin\Plugin;
use pocketmine\tile\EnderChest;
use pocketmine\tile\Tile;

class EcCommand extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("ec", $core);
        $this->setDescription("Ouvre votre enderchest");
        $this->setPermission("ec.cmd");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player) {
            if (EloniaCore::getInstance()->getGroups()->hasPermission($sender, "ec.cmd")) {
                $nbt = new CompoundTag("", [new StringTag("id", Tile::CHEST),
                    new StringTag("CustomName", "EnderChest"),
                    new IntTag("x", (int)floor($sender->x)),
                    new IntTag("y", (int)floor($sender->y) - 4),
                    new IntTag("z", (int)floor($sender->z))]);
                /** @var EnderChest $tile */
                $tile = Tile::createTile("EnderChest", $sender->getLevel(), $nbt);
                $block = Block::get(Block::ENDER_CHEST);
                $block->x = (int)$tile->x;
                $block->y = (int)$tile->y;
                $block->z = (int)$tile->z;
                $block->level = $tile->getLevel();
                $block->level->sendBlocks([$sender], [$block]);
                $sender->getEnderChestInventory()->setHolderPosition($tile);
                $sender->addWindow($sender->getEnderChestInventory());
            } else $sender->sendMessage(EloniaCore::VIP_PERM);
        } else $sender->sendMessage(EloniaCore::CONSOLE);
    }

}