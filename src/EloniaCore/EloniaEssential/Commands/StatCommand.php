<?php


namespace EloniaCore\EloniaEssential\Commands;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaEssential\Essential;
use libs\jojoe77777\FormAPI\SimpleForm;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\Player;
use pocketmine\plugin\Plugin;

class StatCommand extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("stats", $core);
        $this->setDescription("Permet de voir les statistique d'un joueur.");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            if (isset($args[0])){
                $data = Essential::getStatFor($args[0]);
                if (!is_null($data)) {
                    $this->statForm($sender, $data);
                }else $sender->sendMessage("§f[§gE§f] Ce joueur n'existe pas !");
            }else{
                $data = Essential::getStatFor($sender->getName());
                $this->statForm($sender, $data);
            }
        }else $sender->sendMessage(EloniaCore::CONSOLE);
    }

    public function statForm(Player $player, array $data): void
    {
        $name = $data["name"];
        $grade = $data["groups"];
        $ile = "Aucune";
        if (!is_null($data["is"])) $ile = $data["is"];
        $time = $data["time"];
        $money = $data["money"];
        $credit = $data["credits"];
        $kill = $data["kill"];
        $dead = $data["mort"];
        $boss = $data["boss"];
        $vote = $data["vote"];
        $pointVote = $data["votePoint"];
        $form = new SimpleForm(function (Player $player, $data = null){});
        $form->setTitle("Elonia - Stats");
        $form->setContent("§gPseudo >>§f $name\n§gGrade >>§f $grade\n§gIle >> §f$ile\n§gTemp en jeu >>§f $time\n\n§gMonnaie >> §f$money\n§gCrédits >>§f $credit\n§gPoint de vote >>§f $pointVote\n§gVote >>§f $vote\n\n§gKill >>§f $kill\n§gMort >>§f $dead\n§gBoss tué >>§f $boss");
        $form->addButton("§4Quitter");
        $form->sendToPlayer($player);
    }

}