<?php


namespace EloniaCore\ui;



use EloniaCore\Entities\BoxEntity;
use EloniaCore\FormAPI\Button;

class BoxForm extends \EloniaCore\FormAPI\OtherForm\SimpleForm
{

    public function __construct(BoxEntity $box)
    {
        parent::__construct("§f§lLots de la Box",
        "§7Vous pouvez voir les lots de la box ici");

        $lotsName = $box->getLoots();
        foreach ($lotsName as $items)
        {
            $id = $items->getId();
            $type = $box->getType();
            $meta = $items->getDamage();
            $name = $items->getName();
            $pourcent = $box->getPoucentage($type, $id, $meta, $name);
            #§r- §e{$pourcent}
            $this->addButton(new Button("§e{$name} §r- §e{$pourcent}"));
        }

    }

}