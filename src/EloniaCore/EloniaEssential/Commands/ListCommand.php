<?php


namespace EloniaCore\EloniaEssential\Commands;


use EloniaCore\EloniaCore;
use libs\jojoe77777\FormAPI\SimpleForm;
use pocketmine\command\CommandSender;
use pocketmine\command\defaults\VanillaCommand;
use pocketmine\Player;
use pocketmine\Server;

class ListCommand extends VanillaCommand
{
    public function __construct(string $name)
    {
        parent::__construct($name, "Liste des joueurs", "/list", ["/players"]);
        $this->setPermission("pocketmine.command.list");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            $this->ListUi($sender);
        }else $sender->sendMessage(EloniaCore::CONSOLE);
    }

    private function ListUi(Player $player): void
    {
        $form = new SimpleForm(function (Player $player, ?int $data){

        });
        $form->setTitle("Joueurs Connecté");
        foreach (Server::getInstance()->getOnlinePlayers() as $online){
            $name = $online->getName();
            $grade = EloniaCore::getInstance()->getGroups()->getPlayerGroup($online)->getName();
            $form->addButton($name."\n".$grade);
        }
        $form->sendToPlayer($player);
    }
}