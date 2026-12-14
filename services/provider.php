<?php
/********************************************************************
Product		: Rentalot Plus - Content Plugin (Multi-View)
Original	: Les Arbres Design 2009-2023 (Website nicht mehr verfuegbar)
Maintained	: https://github.com/SvenPausH/Rentalotplus
Licence		: GNU General Public License
*********************************************************************/
defined('_JEXEC') or die;

use Joomla\CMS\Extension\PluginInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use Joomla\Event\DispatcherInterface;
use Rentalotplus\Plugin\Content\RentalotPlus\Extension\RentalotPlus;

return new class () implements ServiceProviderInterface {
    public function register(Container $container): void
    {
        $container->set(
            PluginInterface::class,
            function (Container $container) {
                // Zwei-Argument-Form (Dispatcher, Config) funktioniert in Joomla 5.x und 6.x.
                // Ab Joomla 6.1 erzeugt sie nur einen Deprecated-Logeintrag; fuer Joomla 7
                // muss der Dispatcher-Parameter entfallen.
                $plugin = new RentalotPlus(
                    $container->get(DispatcherInterface::class),
                    (array) PluginHelper::getPlugin('content', 'rentalot_plus')
                );
                $plugin->setApplication(Factory::getApplication());

                return $plugin;
            }
        );
    }
};
