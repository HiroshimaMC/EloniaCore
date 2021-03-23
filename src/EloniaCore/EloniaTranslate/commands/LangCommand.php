<?php


namespace EloniaCore\EloniaTranslate\commands;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaTranslate\Translate;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\Player;

class LangCommand extends PluginCommand
{
    private Translate $translate;

    public function __construct(EloniaCore $core)
    {
        $this->translate = $core->getTranslate();
        parent::__construct("lang", $core);
        $this->setDescription("Change the default language.");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            $this->translate->LanguageForm($sender);
        }else{
            $sender->sendMessage("Pas dans la console!");
        }
    }

}