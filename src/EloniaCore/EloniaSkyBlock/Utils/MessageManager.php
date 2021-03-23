<?php


namespace EloniaCore\EloniaSkyBlock\Utils;


use EloniaCore\EloniaSkyBlock\Skyblock;

class MessageManager
{
    /**
     * @var array
     */
    private array $messages;

    public function __construct(Skyblock $skyblock)
    {
        $this->messages = json_decode(file_get_contents($skyblock->getCore()->getDataFolder()."SkyBlock/messages.json"), true);
    }

    public function getMessage(string $MessageId, array $args = []): string
    {
        $message = $this->messages[$MessageId] ?? "Message introuvable !";
        foreach ($args as $arg => $value){
            $message = str_replace("{".$arg."}", $value, $message);
        }
        $message = $this->messages["PREFIX"] + $message;
        return $message;
    }

}