<?php


namespace EloniaCore\EloniaSkyBlock\Forms;


use EloniaCore\EloniaCore;
use libs\jojoe77777\FormAPI\SimpleForm;
use pocketmine\Player;
use pocketmine\Server;
use pocketmine\utils\Config;

class Top
{
    public static function Top(Player $player): void
    {
        $form = new SimpleForm(function(Player $player, ?int $data){
            if(!isset($data)) return;
            switch ($data){
                case 0:
                    self::TopBlock($player);
                    break;
                case 1:
                    self::TopBank($player);
                    break;
            }
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia - Top - Skyblock");
            $form->setContent("2 Top sont disponible.");
            $form->addButton("§8Top Blocks", 0,"textures/ui/block");
            $form->addButton("§8Top Banque", 0, "textures/ui/recup");
            $form->addButton("§4Quitter");
        }else{
            $form->setTitle("Elonia - Top - Skyblock");
            $form->addButton("§8Top Blocks", 0, "textures/ui/block");
            $form->addButton("§8Top Bank", 0, "textures/ui/recup");
            $form->addButton("§4Exit");
        }
        $form->sendToPlayer($player);
    }

    private static function TopBlock(Player $player): void
    {
        $data = [];
        $path = EloniaCore::getInstance()->getDataFolder()."SkyBlock/data/island";
        $Files = scandir($path, SCANDIR_SORT_NONE);
        foreach ($Files as $file){
            if (pathinfo($path."/$file", PATHINFO_EXTENSION) == "json") {
                $FileData = new Config($path . "/$file", Config::JSON);
                $nameis = $FileData->get("name");
                $data[$nameis] = (int)$FileData->get("blocks");
            }
        }
        arsort($data);
        $TopBlock = 1;
        $f = new SimpleForm(function (Player $player, ?int $data) {
            if (!isset($data)) return;
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $f->setTitle("Elonia - Top Block - Skyblock");
            foreach ($data as $TopName => $block) {
                if ($TopBlock == 11) break;
                $f->addButton("§g$TopName - Top $TopBlock\n§8$block blocks");
                $TopBlock++;
            }
        }else{
            $f->setTitle("Elonia - Top Block - Skyblock");
            foreach ($data as $TopName => $block) {
                if ($TopBlock == 11) break;
                $f->addButton("§8$TopName - Top $TopBlock\n§g$block blocks");
                $TopBlock++;
            }
        }
        $f->sendToPlayer($player);
    }

    private static function TopBank(Player $player): void
    {
        $data = [];
        $path = EloniaCore::getInstance()->getDataFolder()."SkyBlock/data/island";
        $Files = scandir($path, SCANDIR_SORT_NONE);
        foreach ($Files as $file){
            if (pathinfo($path."/$file", PATHINFO_EXTENSION) == "json") {
                $FileData = new Config($path . "/$file", Config::JSON);
                $nameis = $FileData->get("name");
                $data[$nameis] = (int)$FileData->get("bank");
            }
        }
        arsort($data);
        $TopBank = 1;
        $f = new SimpleForm(function (Player $player, ?int $data) {
            if (!isset($data)) return;
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $f->setTitle("Elonia - Top Bank - Skyblock");
            $f->setContent("S'actualise tout les redemarrage.");
            foreach ($data as $TopName => $bank) {
                if ($TopBank == 11) break;
                $f->addButton("§g$TopName - Top $TopBank\n§8$bank blocks ");
                $TopBank++;
            }
        }else{
            $f->setTitle("Elonia - Top Bank - Skyblock");
            $f->setContent("S'actualise tout les redemarrage.");
            foreach ($data as $TopName => $bank) {
                if ($TopBank == 11) break;
                $f->addButton("§8$TopName - Top $TopBank\n§g$bank blocks ");
                $TopBank++;
            }
        }
        $f->sendToPlayer($player);
    }

}