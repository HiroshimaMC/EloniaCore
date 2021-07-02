<?php


namespace EloniaCore\managers;


use EloniaCore\item\NetheriteAxe;
use EloniaCore\item\NetheriteBoots;
use EloniaCore\item\NetheriteChestplate;
use EloniaCore\item\NetheriteHelmet;
use EloniaCore\item\NetheriteHoe;
use EloniaCore\item\NetheriteLeggings;
use EloniaCore\item\NetheritePickaxe;
use EloniaCore\item\NetheriteShovel;
use EloniaCore\item\NetheriteSword;
use pocketmine\block\BlockFactory;
use pocketmine\inventory\ShapedRecipe;
use pocketmine\item\Item;
use pocketmine\item\ItemFactory;

class NetheriteManager
{
    public static function register()
    {
        ItemFactory ::registerItem(new NetheriteBoots(), true);
        ItemFactory ::registerItem(new NetheriteChestplate(), true);
        ItemFactory ::registerItem(new NetheriteHelmet(), true);
        ItemFactory ::registerItem(new NetheriteLeggings(), true);
        ItemFactory ::registerItem(new NetheriteSword(), true);
        ItemFactory ::registerItem(new NetheritePickaxe(), true);
        ItemFactory ::registerItem(new NetheriteShovel(), true);
        Itemfactory ::registerItem(new NetheriteAxe(), true);
        ItemFactory ::registerItem(new NetheriteHoe(), true);
        BlockFactory::registerBlock(new PortalNether(), true);
        ItemFactory ::registerItem(new Item(752, 0, "Netherite Scrap"));
        ItemFactory ::registerItem(new Item(742, 0, "Netherite Ingot"));

        Item::initCreativeItems();
    }

}