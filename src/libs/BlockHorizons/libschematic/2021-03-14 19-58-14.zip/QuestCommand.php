<?php


namespace EloniaCore\commands;


use EloniaCore\FormAPI\CustomForm;
use EloniaCore\Main;
use EloniaCore\managers\QuestManager;
use pocketmine\command\PluginCommand;
use pocketmine\Player;
use pocketmine\plugin\Plugin;
use pocketmine\command\CommandSender;
use pocketmine\Server;

class QuestCommand extends PluginCommand
{
    /**
     * @var Main
     */
    private $m;

    public function __construct(Main $main)
    {
        $this->m = $main;
        parent::__construct("createquest", $main);
        $this->setDescription("Quêtes - Elonia");
        $this->setPermission("quest.create");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if (!$this->testPermission($sender)){
            return false;
        }
        if ($sender instanceof Player){
            $this->CreateQuestUi($sender);
        }else{
            $sender->sendMessage("Vous ne pouvez pas executez cette commande a partir de la console .");
        }
        return true;
    }

    public function CreateQuestUI(Player $player)
    {
        $f = new CustomForm(function(Player $player, $data) {
            if ($data === null) {
                return;
            }
            if ($data[8] == "Spawn") {
                $path = Main::getInstance()->getDataFolder() . "EloniaQuest/Spawn/";

                $ids = 0;

                $filescount = glob($path . "*");

                if ($filescount) {
                    $ids = count($filescount);
                    $ids = $ids + 1;
                    $questid = "quest-$ids";
                    if (!$data[1] == null or !$data[2] == null or !$data[3] == null or !$data[4] == null) {
                        QuestManager::createQuest($player, $questid, $data[1], $data[2], $data[3], $data[4], $data[5], $data[6], $data[7], $data[8]);
                    } else {
                        $player->sendMessage("[§6Quest§r]§e Un élément est vide ! recommencez.");
                    }
                }
            }else{
                $path = Main::getInstance()->getDataFolder() . "EloniaQuest/Ile/";

                $ids = 0;

                $filescount = glob($path . "*");

                if ($filescount) {
                    $ids = count($filescount);
                    $ids = $ids + 1;
                    $questid = "quest-$ids";
                    if (!$data[1] == null or !$data[2] == null or !$data[3] == null or !$data[4] == null) {
                        QuestManager::createQuest($player, $questid, $data[1], $data[2], $data[3], $data[4], $data[5], $data[6], $data[7], $data[8]);
                    } else {
                        $player->sendMessage("[§6Quest§r]§e Un élément est vide ! recommencez.");
                    }
                }
            }
        });
        $f->setTitle("QuestUi - Create");
        $f->addLabel("§eDefinisez le nom de la quête, l'event, l'item/block (id:meta), et le nombre , la recompense");
        $f->addInput("Nom de la quête");
        $f->addInput("Objectif - phrase");
        $f->addInput("Objectif - nombre");
        $f->addInput("Event", "", "place, break, craft, furnace");
        $f->addInput("Block / Item (id seulement)");
        $f->addInput("Recompense - Commande");
        $f->addInput("Recompense - Item Give (id)");
        $f->addInput("Spawn ou Ile");
        $f->sendToPlayer($player);
    }

}