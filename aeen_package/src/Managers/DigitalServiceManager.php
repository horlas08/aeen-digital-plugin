<?php

namespace AeenDigital\DigitalServices\Managers;

use AeenDigital\DigitalServices\Drivers\Reloadly\ReloadlyDriver;
use AeenDigital\DigitalServices\Drivers\LikeCardDriver;
use AeenDigital\DigitalServices\Drivers\EsimAccess\EsimAccessDriver;
use AeenDigital\DigitalServices\Drivers\YouGotaGift\YouGotaGiftDriver;
use AeenDigital\DigitalServices\Drivers\Wupex\WupexDriver;
use Closure;
use Illuminate\Support\Manager;
use InvalidArgumentException;

class DigitalServiceManager extends Manager
{
    /**
     * Names of all built-in drivers.
     *
     * @var string[]
     */
    protected array $builtInDrivers = [
        'reloadly',
        'likecard',
        'esimaccess',
        'yougotagift',
        'wupex',
    ];

    /**
     * Names of custom drivers registered at runtime via registerDriver().
     *
     * @var string[]
     */
    protected array $customDriverNames = [];

    /**
     * Get the default driver name.
     *
     * @return string
     */
    public function getDefaultDriver()
    {
        return $this->config->get('digital-services.default');
    }

    /**
     * Create the Reloadly driver instance.
     *
     * @return \AeenDigital\DigitalServices\Drivers\ReloadlyDriver
     */
    protected function createReloadlyDriver()
    {
        return new ReloadlyDriver($this->config->get('digital-services.providers.reloadly'));
    }

    /**
     * Create the LikeCard driver instance.
     *
     * @return \AeenDigital\DigitalServices\Drivers\LikeCardDriver
     */
    protected function createLikecardDriver()
    {
        return new LikeCardDriver($this->config->get('digital-services.providers.likecard'));
    }

    /**
     * Create the EsimAccess driver instance.
     *
     * @return \AeenDigital\DigitalServices\Drivers\EsimAccessDriver
     */
    protected function createEsimaccessDriver()
    {
        return new EsimAccessDriver($this->config->get('digital-services.providers.esimaccess'));
    }

    /**
     * Create the YouGotaGift driver instance.
     *
     * @return \AeenDigital\DigitalServices\Drivers\YouGotaGiftDriver
     */
    protected function createYougotagiftDriver()
    {
        return new YouGotaGiftDriver($this->config->get('digital-services.providers.yougotagift'));
    }

    /**
     * Create the Wupex driver instance.
     *
     * @return \AeenDigital\DigitalServices\Drivers\WupexDriver
     */
    protected function createWupexDriver()
    {
        return new WupexDriver($this->config->get('digital-services.providers.wupex'));
    }

    /**
     * Register a custom driver factory for auto-discovery.
     *
     * Host applications and third-party packages can call this in their
     * service provider's boot() to add new providers without modifying
     * this manager:
     *
     *   DigitalService::registerDriver('myprovider', fn() => new MyDriver($config));
     */
    public function registerDriver(string $name, Closure $factory): static
    {
        $this->extend($name, fn () => $factory());

        if (! in_array($name, $this->customDriverNames, strict: true)) {
            $this->customDriverNames[] = $name;
        }

        return $this;
    }

    /**
     * Return all driver names (built-in + custom) that are registered.
     *
     * @return string[]
     */
    public function resolveAvailableDrivers(): array
    {
        return array_unique(array_merge($this->builtInDrivers, $this->customDriverNames));
    }
}
