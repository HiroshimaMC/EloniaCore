<?php


namespace EloniaCore\EloniaVanilla\Inventory\Beacon;


use pocketmine\network\mcpe\NetworkBinaryStream as PacketSerializer;
use pocketmine\network\mcpe\protocol\types\inventory\NormalTransactionData as PMNormalTransactionData;

class NormalTransactionData extends PMNormalTransactionData
{
    protected function decodeData(PacketSerializer $stream) : void{
        $stream->offset = $stream->preDecodeOffset;
        $this->actions = [];
        $actionCount = $stream->getUnsignedVarInt();
        for($i = 0; $i < $actionCount; ++$i){
            $this->actions[] = (new NetworkInventoryAction())->read($stream);
        }
    }
}