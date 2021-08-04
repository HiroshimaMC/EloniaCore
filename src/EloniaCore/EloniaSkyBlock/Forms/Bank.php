<?php


namespace EloniaCore\EloniaSkyBlock\Forms;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaEconomy\Economy;
use EloniaCore\EloniaSkyBlock\Entities\island\Island;
use EloniaCore\EloniaSkyBlock\Skyblock;
use EloniaCore\EloniaSkyBlock\Utils\PermManager;
use libs\jojoe77777\FormAPI\CustomForm;
use libs\jojoe77777\FormAPI\SimpleForm;
use pocketmine\item\Item;
use pocketmine\Player;

class Bank
{
    public static function Bank(Player $player, Island $island): void
    {
        $form = new SimpleForm(function(Player $player, ?int $data) use($island){
            if(!isset($data)) return;
            $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
            switch ($data){
                case 0:
                    if (PermManager::hasPerm($player, "deposit-money")){
                        self::Deposit($player, $island);
                    }else{
                        $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "NO-PERM"));
                    }
                    break;
                case 1:
                    if (PermManager::hasPerm($player, "recup-money")){
                        self::Take($player, $island);
                    }else{
                        $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "NO-PERM"));
                    }
                    break;
            }
        });
        $bank = $island->getBank();
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia | Banque");
            $form->setContent("§fLa banque de l'île contient: §g{$bank}§f.");
            $form->addButton("§8Déposer", 0, "textures/ui/deposit");
            $form->addButton("§8Récupérer", 0, "textures/ui/recup");
            $form->addButton("§4Quitter");
        }else{
            $form->setTitle("Elonia | Bank");
            $form->setContent("§fThe island bank contains: §g{$bank}§f.");
            $form->addButton("§8Deposit");
            $form->addButton("§8Take");
            $form->addButton("§4Exit");
        }
        $form->sendToPlayer($player);
    }

    public static function Deposit(Player $player, Island $island): void
    {
        $money = Economy::getMoneyMember($player);
        $form = new CustomForm(function(Player $player, $data) use($money, $island){
            if($data === null){
                return ;
            }
            $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
            if ($data[1] != null){
                if ($data[1] <= $money){
                    $island->addBank($data[1]);
                    Economy::remMoneyMember($player->getName(), $data[1]);
                }else{
                    $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "NOT-MONEY"));
                }
            }else{
                $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "NO-DATA"));
            }
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr"){
            $form->setTitle("Elonia | Banque");
            $form->addLabel("§g> §fVotre solde est de §g{$money}.\n§fChoisissez la somme que vous voulez déposer");
            $form->addInput("§8Somme");
        }else{
            $form->setTitle("Elonia | Bank");
            $form->addLabel("§g> §fYour balance is §g{$money}\n§fChoose the amount you want to deposit.");
            $form->addInput("§8Amount");
        }
        $form->sendToPlayer($player);
    }

    private static function Take(Player $player, Island $island): void
    {
        $money = $island->getBank();
        $form = new CustomForm(function(Player $player, $data) use($money, $island){
            if($data === null){
                return ;
            }
            $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
            if ($data[1] != null){
                if ($data[1] <= $money){
                    $island->remBank($data[1]);
                    Economy::addMoneyMember($player->getName(), $data[1]);
                }else{
                    $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "BANK-NOT-MONEY"));
                }
            }else{
                $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "NO-DATA"));
            }
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr"){
            $form->setTitle("Elonia | Banque");
            $form->addLabel("§g> §fLa banque de l'île contient §g{$money}.\n§fChoose the amount of money you want to withdraw.");
            $form->addInput("§8Somme");
        }else{
            $form->setTitle("Elonia | Bank");
            $form->addLabel("§g> §fThe island bank contains §g{$money}\n§fChoose the amount of money you want to withdraw.");
            $form->addInput("§8Amount");
        }
        $form->sendToPlayer($player);
    }

}