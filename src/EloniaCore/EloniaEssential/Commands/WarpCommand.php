<?php


namespace EloniaCore\EloniaEssential\Commands;


use EloniaCore\EloniaCore;
use EloniaCore\Party\IContent;
use EloniaCore\Party\Loader;
use EloniaCore\Party\managers\FarmPartyManager;
use libs\jojoe77777\FormAPI\SimpleForm;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\level\Position;
use pocketmine\math\Vector3;
use pocketmine\Player;
use pocketmine\plugin\Plugin;
use pocketmine\Server;

class WarpCommand extends PluginCommand
{
    public function __construct(EloniaCore $core)
    {
        parent::__construct("warp", $core);
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args)
    {
        if ($sender instanceof Player){
            if (isset($args[0]) && isset($args[1]) && EloniaCore::getInstance()->getGroups()->hasPermission($sender, "warpadmin.cmd")) {
                if ($args[0] === "set"){
                    $level = $sender->getLevel()->getName();
                    $name = $args[1];
                    EloniaCore::getInstance()->getEssential()->warps[] = "$name:{$sender->x}:{$sender->y}:{$sender->z}:$level";
                }
                elseif($args[0] === 'del'){
                    if(isset($args[1])){
                        $isDeleted = false;
                         foreach (EloniaCore::getInstance()->getEssential()->warps as $index => $warp){
                             $nameXYZLevel = explode(':', $warp);
                             if($nameXYZLevel[0] === $args[1]){
                                 unset(EloniaCore::getInstance()->getEssential()->warps[$index]);
                                 $isDeleted = true;
                                 break;
                             }
                         }
                         if($isDeleted){
                             $sender->sendMessage("§aTu bien supprimés le warp $args[1]");
                         } else {
                             $sender->sendMessage("§cLe warp $args[1] n'existe pas");
                         }
                    } else {
                        $sender->sendMessage('§cVeillez inserer le nom du warp à supprimer');
                    }
                }
                else{
                    foreach (EloniaCore::getInstance()->getEssential()->warps as $key => $warp){
                        $explode = explode(":", $warp);
                        if ($explode[0] === $args[1]){
                            unset(EloniaCore::getInstance()->getEssential()->warps[$key]);
                            $sender->sendMessage("§f[§gE§f] Ce warp a été supprimer.");
                        }
                    }
                }
            }else{
                $this->Warps($sender);
            }
        }else $sender->sendMessage(EloniaCore::CONSOLE);
    }

    private function Warps(Player $player): void
    {
        $form = new SimpleForm(function (Player $player, $data = null){
            if (is_null($data)) return;
            $explode = explode(":", $data);
            $level = Server::getInstance()->getLevelByName($explode[4]);
            if(!$level){
            	if(!Server::getInstance()->loadLevel($explode[4])){
					$player->sendMessage("§f[§gE§f] §cLe monde du warp {$explode[0]} n'existe plus");
            		return;
				}
				$level = Server::getInstance()->getLevelByName($explode[4]);
			}
            $player->teleport(new Position($explode[1], $explode[2], $explode[3], $level));
            $player->sendMessage("§f[§gE§f] Vous avez été téléporté au warp {$explode[0]}");
        });
        $form->setTitle("Elonia - Voyage Rapide");
        foreach (EloniaCore::getInstance()->getEssential()->warps as $warp){
            $name = explode(":", $warp)[0];
            if($name === 'FarmParty'){
				/** @var FarmPartyManager $farmPartyManager */
				$farmPartyManager = Loader::getInstance()->getManagerLoader()->getManager(IContent::FARM_PARTY);
				$farmParty = $farmPartyManager->getFarmParty();
				if(!$farmParty->isStart()) continue;
			}
            $form->addButton($name, -1, "", $warp);
        }
        $form->sendToPlayer($player);
    }

}