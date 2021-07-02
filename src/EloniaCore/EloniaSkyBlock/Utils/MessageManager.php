<?php


namespace EloniaCore\EloniaSkyBlock\Utils;


use EloniaCore\EloniaSkyBlock\Entities\elonien\Elonien;
use EloniaCore\EloniaSkyBlock\Skyblock;

class MessageManager
{
    /**
     * @var array
     */
    private array $messagesFr;
    /**
     * @var array
     */
    private $messagesEn;

    public function __construct(Skyblock $skyblock)
    {
        $this->messagesFr = json_decode(file_get_contents($skyblock->getCore()->getDataFolder()."SkyBlock/messages.json"), true);
        $this->messagesEn = json_decode(file_get_contents($skyblock->getCore()->getDataFolder()."SkyBlock/messages-en.json"), true);
    }

    public function getMessage(Elonien $elonien, string $MessageId, array $args = []): string
    {
        if (Skyblock::getSkyblock()->getCore()->getTranslate()->getLanguage($elonien->getPlayer()) == "fr") {
            $message = $this->messagesFr[$MessageId] ?? "Message introuvable !";
            foreach ($args as $arg => $value) {
                $message = str_replace("{" . $arg . "}", $value, $message);
            }
            $message = "§f[§gE§f] ".$message;
            return $message;
        }else{
            $message = $this->messagesEn[$MessageId] ?? "Message introuvable !";
            foreach ($args as $arg => $value) {
                $message = str_replace("{" . $arg . "}", $value, $message);
            }
            $message = "§f[§gE§f] ".$message;
            return $message;
        }
    }

}