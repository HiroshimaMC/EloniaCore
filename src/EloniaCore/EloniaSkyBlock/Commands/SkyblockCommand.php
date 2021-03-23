<?php


namespace EloniaCore\EloniaSkyBlock\Commands;


abstract class SkyblockCommand
{
    public function getAliases(): array
    {
        return [];
    }

    public abstract function getName(): string;

    public abstract function onCommand(Elonien $elonien, array $args): void;
}