<?php
#██╗░░██╗██╗██████╗░░█████╗░████████╗███████╗░█████╗░███╗░░░███╗
#██║░░██║██║██╔══██╗██╔══██╗╚══██╔══╝██╔════╝██╔══██╗████╗░████║
#███████║██║██████╔╝██║░░██║░░░██║░░░█████╗░░███████║██╔████╔██║
#██╔══██║██║██╔══██╗██║░░██║░░░██║░░░██╔══╝░░██╔══██║██║╚██╔╝██║
#██║░░██║██║██║░░██║╚█████╔╝░░░██║░░░███████╗██║░░██║██║░╚═╝░██║
#╚═╝░░╚═╝╚═╝╚═╝░░╚═╝░╚════╝░░░░╚═╝░░░╚══════╝╚═╝░░╚═╝╚═╝░░░░░╚═╝
namespace EloniaCore\Party;

use EloniaCore\EloniaCore;
use EloniaCore\Party\commands\CommandFactory;
use EloniaCore\Party\database\DatabaseLoader;
use EloniaCore\Party\event\EventFactory;
use EloniaCore\Party\managers\ManagerLoader;
use EloniaCore\Party\resources\ResourceLoader;
use EloniaCore\Party\task\TaskLoader;

class Loader{

	const DEVELOPMENT_MODE = false;

	/**
	 * @var Loader
	 */
	private static $instance;

	/**
	 * @var ManagerLoader
	 */
	private $manager;

	/**
	 * @var ResourceLoader
	 */
	private $resource;

	/**
	 * @var DatabaseLoader
	 */
	private $database;

	/**
	 * @var TaskLoader
	 */
	private $task;

	public function __construct(){
		$this->init();
		self::$instance = $this;
		EloniaCore::getInstance()->getLogger()->info("§e|§r......Party..........§e|");
	}

	private function init() : void{
		$this->resource = new ResourceLoader();
		$this->database = new DatabaseLoader();
		$this->manager = new ManagerLoader($this);
		$this->task = new TaskLoader($this);
		new Core201($this);
		new EventFactory();
		new CommandFactory($this);
	}

	/**
	 * @return Loader
	 */
	public static function getInstance() : Loader{
		return self::$instance;
	}

	/**
	 * @return DatabaseLoader
	 */
	public function getDbManager() : DatabaseLoader{
		return $this->database;
	}

	/**
	 * @return ResourceLoader
	 */
	public function getResourceManager() : ResourceLoader{
		return $this->resource;
	}

	/**
	 * @return ManagerLoader
	 */
	public function getManagerLoader() : ManagerLoader{
		return $this->manager;
	}


	/**
	 * @return TaskLoader
	 */
	public function getTaskLoader() : TaskLoader{
		return $this->task;
	}
}