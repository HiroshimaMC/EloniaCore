<?php


namespace EloniaCore\Party;


class Core201
{

    const NAME = 'Core201-HiroTeam';

    /**
     * @var Loader
     */
    private $loader;

    public static $prefix;
    public static $successColor;
    public static $failColor;

    public function __construct(Loader $loader)
    {
        $this->loader = $loader;
        $resource = $loader->getResourceManager()
            ->getResource(IContent::CORE201);
        self::$prefix = $resource->get('prefix');
        self::$successColor = $resource->get('successColor');
        self::$failColor = $resource->get('failColor');
    }


}