<?php


namespace EloniaCore\EloniaQuest\Utils;


use pocketmine\Player;

class BaseChat
{
    public string $contents = "";
    public string $title = "";
    public array $buttons = [];

    public function __construct(){

    }

    public function setTitle(string $title){
        $this->title = $title;
    }

    public function getTitle(): string{
        return $this->title;

    }

    public function setContents(string $contents){
        $this->contents = $contents;
    }

    public function getContents(): string{
        return $this->contents;
    }


    public function addButton(string $label){
        $this->buttons[] = [
            "button_name" => $label,
            "data" => null,
            "mode" => 0,
            "text" => "",
            "type" => 1,
        ];
    }

    public function getActionArray(): array{
        return $this->buttons;
    }

    public function getActionJson(): string{
        return json_encode($this->buttons, JSON_UNESCAPED_UNICODE);
    }

    public function setActionJson(string $json): void
    {
        $this->buttons = json_decode($json);
    }

    public function handleResponse(Player $player, ?int $response){
    }

}