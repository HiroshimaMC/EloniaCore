<?php


namespace EloniaCore\Party\task;


use EloniaCore\EloniaCore;
use EloniaCore\Party\IContent;
use EloniaCore\Party\Loader;
use EloniaCore\Party\task\repeating\By1m;
use EloniaCore\Party\task\repeating\By1s;

class TaskLoader implements IContent
{
	/**
	 * @var Loader
	 */
	private Loader $loader;

	public function __construct(Loader $loader)
    {
		$this->loader = $loader;
		$this->load();
	}

    private function load(): void
    {
        $scheduler = EloniaCore::getInstance()->getScheduler();
        $scheduler->scheduleDelayedRepeatingTask(new By1m($this->loader), 1200, 1200);
        $scheduler->scheduleDelayedRepeatingTask(new By1s($this), 20, 20);
    }


}