<?php


namespace EloniaCore\EloniaEssential\Commands;


use EloniaCore\EloniaCore;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\inventory\CraftingRecipe;
use pocketmine\Player;
use pocketmine\plugin\Plugin;
use pocketmine\Server;

class DecraftCommand extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("decraft", $core);
        $this->setDescription("Decraft l'item dans votre main");
        $this->setPermission("decraft.cmd");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            if (EloniaCore::getInstance()->getGroups()->hasPermission($sender, "decraft.cmd")){
                $item = $sender->getInventory()->getItemInHand();
                /*foreach (Server::getInstance()->getCraftingManager()->getShapelessRecipes() as $recipes){
                    foreach ($recipes as $recipe){
                        foreach ($recipe->getResults() as $result){
                            if ($result->getId() === $item->getId() && $result->getDamage() === $item->getDamage()){
                                foreach ($recipe->getIngredientList() as $ingredient){
                                    $sender->getInventory()->addItem($ingredient);
                                }
                                $sender->getInventory()->removeItem($item);
                                return;
                            }
                        }
                    }
                }*/
                $recipes = Server::getInstance()->getCraftingManager()->matchRecipeByOutputs([$item]);
                foreach ($recipes as $recipe){
                    if ($recipe instanceof CraftingRecipe){
                        foreach ($recipe->getIngredientList() as $ingredient){
                            $sender->getInventory()->addItem($ingredient);
                        }
                        $sender->getInventory()->removeItem($item);
                        return;
                    }
                }
                $sender->sendMessage("§f[§gE§f] Cet item ne se désassemble pas.");
            }else $sender->sendMessage(EloniaCore::VIP_PERM);
        }else $sender->sendMessage(EloniaCore::CONSOLE);
    }

}