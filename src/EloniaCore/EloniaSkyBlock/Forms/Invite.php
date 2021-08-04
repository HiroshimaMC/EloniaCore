<?php


namespace EloniaCore\EloniaSkyBlock\Forms;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaSkyBlock\Entities\elonien\Elonien;
use EloniaCore\EloniaSkyBlock\Skyblock;
use EloniaCore\EloniaSkyBlock\Utils\Invitation;
use libs\jojoe77777\FormAPI\CustomForm;
use libs\jojoe77777\FormAPI\ModalForm;
use libs\jojoe77777\FormAPI\SimpleForm;
use pocketmine\Player;
use pocketmine\Server;

class Invite
{
    public static function Invite(Player $player): void
    {
        $form = new CustomForm(function(Player $player, $data){
            if($data === null){
                return ;
            }
            $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
            if (isset($data)) {
                $sender = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
                $members = [];
                foreach (Server::getInstance()->getOnlinePlayers() as $member) {
                    $members[] = $member->getName();
                }
                $player2 = Server::getInstance()->getPlayer($members[$data[1]]);
                $receiver = Skyblock::getSkyblock()->getElonienManager()->getElonien($player2);
                if (!$receiver->hasIsland()) {
                    if (count($sender->getIsland()->getMembers()) < $sender->getIsland()->getMembersLimit()) {
                        Invitation::send($sender, $receiver);
                    } else {
                        $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "IS-FULL"));
                    }
                } else {
                    $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "HAS-ISLAND"));
                }
            }else{
                $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "NO-DATA"));
            }
        });
        $members = [];
        foreach (Server::getInstance()->getOnlinePlayers() as $member){
            $members[] = $member->getName();
        }
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr"){
            $form->setTitle("Elonia | Invitation");
            $form->addLabel("§g> §fChoisisez le joueur que vous voulez inviter.");
            $form->addDropdown("§8Liste des joueurs en ligne", $members);
        }else{
            $form->setTitle("Elonia | Invitation");
            $form->addLabel("§g> §fChoose the player you want to invite");
            $form->addDropdown("§8List of online players", $members);
        }
        $form->sendToPlayer($player);
    }

    public static function Invitation(Player $player): void
    {
        $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
        $form = new SimpleForm(function(Player $player, $data = null){
            $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
            $target = $data;
            if ($target != null){
                Server::getInstance()->getLogger()->info("$target");
                $sender = Server::getInstance()->getOfflinePlayer($data);
                self::InvitationConfirm($player, $sender);
            }else{
                $player->sendMessage(Skyblock::getSkyblock()->getMessageManager()->getMessage($elonien, "NO-DATA"));
            }
        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia | Invitations");
            foreach ($elonien->getInvitations() as $invitation){
                $senderName= $invitation->getSender()->getName();
                $form->addButton($senderName, 0, "textures/ui/human", $senderName);
            }
        }else{
            $form->setTitle("Elonia | Invitations");
            foreach ($elonien->getInvitations() as $invitation){
                $senderName= $invitation->getSender()->getName();
                $form->addButton($senderName, 0, "textures/ui/human", $senderName);
            }
        }
        $form->sendToPlayer($player);
    }

    private static function InvitationConfirm(Player $player, ?Player $sender): void
    {
        $form = new ModalForm(function(Player $player, bool $data) use($sender){
            if (!isset($data)) return;
            $elonien = Skyblock::getSkyblock()->getElonienManager()->getElonien($player);
            if ($data == true) {
                $invitation = $elonien->getInvitationFrom($sender->getName());
                $invitation->accept();
            } else {
                $invitation = $elonien->getInvitationFrom($sender->getName());
                $invitation->deny();
            }
        });
        $senderName = $sender->getName();
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr") {
            $form->setTitle("Elonia | Invitation");
            $form->setContent("§fÊtes vous sûr de rejoindre l'île de §g$senderName §f?");
            $form->setButton1("§8Accepter");
            $form->setButton2("§8Refuser");
        }else{
            $form->setTitle("Elonia | Invitation");
            $form->setContent("§fAre you sure you will reach the island of §g$senderName §f?");
            $form->setButton1("§8Accept");
            $form->setButton2("§8Deny");
        }
        $form->sendToPlayer($player);
    }

}