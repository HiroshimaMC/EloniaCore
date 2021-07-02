<?php


namespace EloniaCore\EloniaQuest\Forms;


use EloniaCore\EloniaCore;
use EloniaCore\EloniaQuest\Entities\other\Checkpoint;
use EloniaCore\EloniaQuest\Entities\other\NPC;
use EloniaCore\EloniaQuest\Quest;
use EloniaCore\EloniaQuest\Utils\SimpleChat;
use libs\jojoe77777\FormAPI\CustomForm;
use pocketmine\entity\Skin;
use pocketmine\Player;

class Create
{

    public static function CreatePart1(Player $player): void
    {
        $form = new CustomForm(function(Player $player, $data){
            if($data === null){
                return ;
            }
            if ($data[0] && $data[1] !== null){
                self::createPart2($player, $data[0], $data[1]);
            }

        });
        if (EloniaCore::getInstance()->getTranslate()->getLanguage($player) == "fr"){
            $form->setTitle("Elonia - Create quest - 1/3");
            $form->addInput("§8Nom");
            $form->addInput("§8Description");
        }else{
            $form->setTitle("Elonia - Create quest - 1/3");
            $form->addInput("§8Name");
            $form->addInput("§8Description");
        }
        $form->sendToPlayer($player);
    }

    public static function createPart2(Player $player, string $name, string $desc): void
    {
        $form = new CustomForm(function(Player $player, $data) use($name, $desc){
            if($data === null){
                return ;
            }
            $id = count(Quest::getQuest()->getManager()->getQuests())+1;
            if ($data[0] && $data[1] && $data[2] && $data[3]  !== null) {
                $chat = new SimpleChat(function (Player $player, ?int $response) {
                });
                $chat->setTitle("$data[0]");
                $chat->setContents("$data[1]");
                $chat->addButton("$data[2]");
                $chat->addButton("$data[3]");
                $checkpointId = "quest-$id:checkpoint-1";
                $entity = NPC::create($player->asVector3(), $player->getLevel(), $chat, "$data[0]", $player, $checkpointId);
                $entity->spawnTo($player);
                $skinData = $player->getSkin()->getSkinData();
                $skinId = $player->getSkin()->getSkinId();
                Quest::getQuest()->getManager()->openQuest($id, $name, $desc, []);
                $quest = Quest::getQuest()->getManager()->getThisQuest($id);
                $uniqueId = $entity->getUniqueId()->toString();
                var_dump($uniqueId);
                $quest->addCheckpoint(new Checkpoint($quest, $player->getPosition(), 1, ["id-npc" => "$checkpointId", "title" => $data[0], "content" => $data[1], "json" => $chat->getActionJson(), "skinId" => $skinId, "button1" => $data[2], "button2" => $data[3]]));
                $quest->save();
            }

        });
            $form->setTitle("Elonia - Create quest - 2/3");
            $form->addInput("§8Nom du png");
            $form->addInput("§8Text");
            $form->addInput("Premier bouton");
            $form->addInput("Deuxième bouton");
        $form->sendToPlayer($player);
    }
}