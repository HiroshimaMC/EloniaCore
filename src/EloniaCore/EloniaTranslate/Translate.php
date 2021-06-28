<?php


namespace EloniaCore\EloniaTranslate;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaTranslate\commands\LangCommand;
use EloniaCore\EloniaTranslate\events\LangListener;
use libs\jojoe77777\FormAPI\SimpleForm;
use pocketmine\Player;
use pocketmine\Server;
use pocketmine\utils\Config;

class Translate
{

    /**
     * @var EloniaCore
     */
    private EloniaCore $core;

    public function __construct(EloniaCore $core)
    {
        $this->core = $core;
        $core->getLogger()->info("§e|§r......EloniaTranslate.....§e|");
        $this->initData();
        Server::getInstance()->getPluginManager()->registerEvents(new LangListener($this), $this->core);
        Server::getInstance()->getCommandMap()->register("Elonia", new LangCommand($this->core));
    }

    public function getLanguage(Player $player): string
    {
        $data = new Config($this->core->getDataFolder()."Translate/data/".strtolower($player->getName()).".json", Config::JSON);
        return (string)$data->get("lang");
    }

    private function initData(): void
    {
        @mkdir($this->core->getDataFolder()."Translate");
        @mkdir($this->core->getDataFolder()."Translate/data");
    }

    public function setLanguage(Player $player, string $lang): void
    {
        $data = new Config($this->core->getDataFolder()."Translate/data/".strtolower($player->getName()).".json", Config::JSON);
        $data->set("lang", $lang);
        $data->save();
        if ($lang == "en"){
            $player->sendMessage("§f[§gE§f] Your default language is now english !");
        }else{
            $player->sendMessage("§f[§gE§f] votre langue par défaut est maintenant le français");
        }
    }

    public function LanguageForm(Player $player): void
    {
        $form = new SimpleForm(function(Player $player, ?int $data){
            if(!isset($data)) return;
            switch($data){
                case 0:
                    $this->setLanguage($player, "en");
                    break;
                case 1:
                    $this->setLanguage($player, "fr");
            }
        });
        $form->setTitle("Elonia - Language");
        $form->setContent("Welcome to Elonia, please choose your language !");
        $form->addButton("§gEnglish - UK\n§8English language");
        $form->addButton("§gFrançais - FR\n§8Langue française");
        $form->sendToPlayer($player);
    }

}