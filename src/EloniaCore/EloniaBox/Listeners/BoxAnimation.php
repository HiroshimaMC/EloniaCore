<?php


namespace EloniaCore\EloniaBox\Listeners;


use EloniaCore\EloniaBox\Utils\BoxClass;
use EloniaCore\EloniaBox\Utils\Reward;
use EloniaCore\EloniaEconomy\Economy;
use pocketmine\entity\Entity;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\item\Item;
use pocketmine\level\particle\ExplodeParticle;
use pocketmine\level\particle\HappyVillagerParticle;
use pocketmine\level\particle\LavaParticle;
use pocketmine\level\sound\BlazeShootSound;
use pocketmine\level\sound\FizzSound;
use pocketmine\level\sound\PopSound;
use pocketmine\math\Vector3;
use pocketmine\Player;

class BoxAnimation extends Entity
{
    public const NETWORK_ID = self::CHICKEN;

    public $width = 1.0;
    public $height = 1.0;
    private Player $player;
    private BoxClass $class;
    private int $time = 0;
    private $rewardItem;

    public function __construct(BoxClass $class, Player $player)
    {
        parent::__construct($player->getLevel(), Entity::createBaseNBT($class->getVector()));
        $this->class = $class;
        $this->player = $player;
    }

    public function entityBaseTick(int $tickDiff = 1): bool
    {
        $this->time += $tickDiff;
        if (!$this->getPlayer()->isOnline()) {
            $this->flagForDespawn();
            return true;
        }
        if ($this->time < (20 * 4)) {
            $position = $this->asPosition();
            $position->y += 0.03;
            $this->setPosition($position);

            $this->yaw += 15;
            if ($this->yaw > 360) {
                $this->yaw = 0;
            }
            $this->getLevel()->addParticle(new LavaParticle($this));
            $this->getLevel()->addSound(new FizzSound($this));
        }
        if ($this->time > (20 * 4) and $this->time < (20 * 7)) {
            $this->yaw += 30;
            if ($this->yaw > 360) {
                $this->yaw = 0;
            }

            $this->getLevel()->addSound(new BlazeShootSound($this, 4));

            for ($i = 0; $i < 360; $i += 10) {
                $vec = $this->asVector3();
                $vec->x += 0.5 * sin($i);
                $vec->y += $this->eyeHeight + 0.2;
                $vec->z += 0.5 * -cos($i);

                $this->getLevel()->addParticle(new HappyVillagerParticle($vec));
            }
        }
        if ($this->time > (20 * 7.5) && $this->rewardItem == null) {
            $this->setInvisible(true);
            $this->getLevel()->addSound(new PopSound($this));
            $this->getLevel()->addParticle(new ExplodeParticle($this));

            $reward = $this->getClass()->getRandomItem(); // todo
            $type = $reward->getType();
            switch ($type) {
                case Reward::REWARD_TYPE[0]:
                    $count = $reward->getItem()->getCount();
                    $itemName = $reward->getItem()->getName();

                    if ($reward->getItem()->isNull() == false) {
                        $this->rewardItem = $this->getLevel()->dropItem($this, $reward->getItem(), new Vector3(0, 0, 0), 12000);

                        $this->rewardItem->setNameTag($reward->getItem()->getName());
                        $this->rewardItem->setNameTagAlwaysVisible(true);
                    }
                    $this->getPlayer()->getInventory()->addItem($reward->getItem());
                    $this->getPlayer()->sendMessage("§f[§gE§f] Vous avez obtenue {$count} x $itemName");
                    break;
                case Reward::REWARD_TYPE[1]: //credit
                case Reward::REWARD_TYPE[2]:
                    $amount = $reward->getAmount();
                    $this->rewardItem = $this->getLevel()->dropItem($this, Item::get(self::IRON_GOLEM), new Vector3(0, 0, 0), 12000);
                    $this->rewardItem->setNameTag($amount . ' ' . $type);
                    $this->rewardItem->setNameTagAlwaysVisible(true);
                    switch ($type){
                        case Reward::REWARD_TYPE[1]: //credit
                            Economy::addCreditMember($this->getPlayer(), $amount);
                            break;
                        case Reward::REWARD_TYPE[2]:
                            Economy::addMoneyMember($this->getPlayer()->getName(), $amount);
                            break;
                    }
                    $this->getPlayer()->sendMessage("§f[§gE§f] Vous avez obtenue {$amount} $type");
                    break;

            }


        }
        if ($this->time > (20 * 11)) {
            $this->flagForDespawn();
            if ($this->rewardItem !== null and $this->rewardItem->isClosed() == false) {
                $this->rewardItem->close();
            }
        }
        return parent::entityBaseTick($tickDiff);
    }

    /**
     * @return Player
     */
    public function getPlayer(): Player
    {
        return $this->player;
    }

    /**
     * @return BoxClass
     */
    public function getClass(): BoxClass
    {
        return $this->class;
    }

    public function attack(EntityDamageEvent $source): void
    {
    }

    protected function initEntity(): void
    {
        parent::initEntity(); // TODO: Change the autogenerated stub
        $this->setInvisible(true);
        $this->setScale(0.5);
        $this->setCanSaveWithChunk(false);
    }
}
