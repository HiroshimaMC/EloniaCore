<?php


namespace EloniaCore\EloniaEssential\Commands;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaEconomy\Economy;
use EloniaCore\EloniaEssential\Essential;
use libs\jojoe77777\FormAPI\SimpleForm;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\Player;
use pocketmine\plugin\Plugin;

class AtmCommand extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("atm", $core);
        $this->setDescription("Ouvre l'interface ATM");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            $this->AtmUi($sender);
        }else $sender->sendMessage(EloniaCore::CONSOLE);
    }

    private function AtmUi(Player $player): void
    {
        if (isset(Essential::$atm[$player->getName()])){
            $argent = Essential::$atm[$player->getName()];
        }elseif (Essential::$atmData->get($player->getName()) !== false){
            $argent = Essential::$atmData->get($player->getName());
        }else $argent = 0;
        $form = new SimpleForm(function (Player $player, $data = null)use($argent){
            if (is_null($data)) return;
            if ($argent !== 0){
                Economy::addMoneyMember($player->getName(), $argent);
                $player->sendMessage("§f{§gE§f] Vous avez récupéré {$argent}.");
                Essential::$atm[$player->getName()] = 0;
            }else $player->sendMessage("§f[§gE§f] Vous n'avez rien a récupérer.");
        });
        $form->setTitle("Elonia - ATM");
        $form->setContent("§gArgent actuelle: §f{$argent}\n\n§gVous gagné 0.80 par minutes.");
        $form->addButton("Récupérer");
    }

}