<?php


namespace EloniaCore\EloniaSkyBlock\Forms;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaSkyBlock\Entities\island\Island;
use EloniaCore\EloniaSkyBlock\Skyblock;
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
            $form->setTitle("Elonia | Top");
            $form->setContent("§g> §fVoici les 2 tops disponible !");
            $form->addButton("§8Top Blocs", 0,"textures/ui/block");
            $form->addButton("§8Top Banque", 0, "textures/ui/recup");
            $form->addButton("§4Quitter");
        }else{
            $form->setTitle("Elonia | Top");
            $form->setContent("§g> §fHere are the 2 tops available!");
            $form->addButton("§8Top Blocks", 0, "textures/ui/block");
            $form->addButton("§8Top Bank", 0, "textures/ui/recup");
            $form->addButton("§4Exit");
        }
        $form->sendToPlayer($player);
    }

    private static function TopBlock(Player $player): void
    {
    	$islands = Skyblock::getSkyblock()->getIslandManager()->getIslands();
    	/** @var Island $is */
		foreach($islands as $is){
    		$is->save();
		}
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
            $f->setTitle("Elonia | Top blocs");
            $f->setcontent("§g> §fPlacer des blocs pour obtenir plus de points,\nattention, seulement des blocs précis vous ferons gagner des points !");
            foreach ($data as $TopName => $block) {
                if ($TopBlock == 11) break;
                $f->addButton("§g$TopName - Top $TopBlock\n§8$block points");
                $TopBlock++;
            }
        }else{
            $f->setTitle("Elonia | Top Block");
            $f->setcontent("§g> §fPlace blocks to get more points,\nbe careful, only specific blocks will earn you points!");
            foreach ($data as $TopName => $block) {
                if ($TopBlock == 11) break;
                $f->addButton("§8$TopName - Top $TopBlock\n§g$block points");
                $TopBlock++;
            }
        }
        $f->sendToPlayer($player);
    }

    private static function TopBank(Player $player): void
    {
		$islands = Skyblock::getSkyblock()->getIslandManager()->getIslands();
		/** @var Island $is */
		foreach($islands as $is){
			$is->save();
		}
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
            $f->setTitle("Elonia | Top banque");
            $f->setContent("§g> §fLe top banque sera mis à jour à chaques redémarrage du serveur.");
            foreach ($data as $TopName => $bank) {
                if ($TopBank == 11) break;
                $f->addButton("§g$TopName - Top $TopBank\n§8$bank ");
                $TopBank++;
            }
        }else{
            $f->setTitle("Elonia | Top bank");
            $f->setContent("§g> §fThe top bank will update each time the server is restarted.");
            foreach ($data as $TopName => $bank) {
                if ($TopBank == 11) break;
                $f->addButton("§8$TopName - Top $TopBank\n§g$bank ");
                $TopBank++;
            }
        }
        $f->sendToPlayer($player);
    }

}