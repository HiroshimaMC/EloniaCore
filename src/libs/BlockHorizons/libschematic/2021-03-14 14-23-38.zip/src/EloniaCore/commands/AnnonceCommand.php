<?php


namespace EloniaCore\commands;


use EloniaCore\FormAPI\CustomForm;
use EloniaCore\Main;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\item\Item;
use pocketmine\Player;
use pocketmine\plugin\Plugin;

class AnnonceCommand extends PluginCommand
{
    public $m;

    public function __construct(Main $main)
    {
        $this->m = $main;
        parent::__construct("annonce", $main);
        $this->setPermission("annonce.use");
        $this->setDescription("Annonce - Elonia");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if (!$this->testPermission($sender)){
            return false;
        }
        if ($sender instanceof Player){
            $this->AnnonceUI($sender);
        }else{
            $sender->sendMessage("Erreur : Les consoles ne peuvent pas utiliser cette commande.");
        }
        return true;
    }

    public function AnnonceUI(Player $player)
    {
        $form = new CustomForm(function(Player $player, $data){
            if($data === null){
                return ;
            }
            if ($data[1] == false){
                $this->m->getServer()->broadcastMessage("§8[§aEvent§8]§a $data[2]");
            }else{
                $this->m->getServer()->broadcastMessage("§8[§aInformation§8]§a $data[2]");
            }
        });
        $event = "event";
        $info = "info";
        $form->setTitle("§2[§aE§2] Annonce");
        $form->addLabel("§eSélectionnez le type d'annonce puis écrivez le texte que vous voulez fournir dans l'annonce.");
        $form->addToggle("Event / Information");
        $form->addInput("Texte");
        $form->sendToPlayer($player);
        return $form;
    }

}