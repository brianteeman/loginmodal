<?php

/**
 * @package     Joomla.Plugin
 * @subpackage  System.loginmodal
 *
 * @copyright   (C) 2026 Brian Teeman
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

use Joomla\\CMS\\Extension\\PluginInterface;
use Joomla\\CMS\\Factory;
use Joomla\\CMS\\Plugin\\PluginHelper;
use Joomla\\DI\\Container;
use Joomla\\DI\\ServiceProviderInterface;
use Joomla\\Plugin\\System\\LoginModal\\Extension\\LoginModal;

\\defined('_JEXEC') or die;

return new class () implements ServiceProviderInterface {
    public function register(Container $container): void
    {
        $container->set(
            PluginInterface::class,
            $container->lazy(LoginModal::class, static function (Container $container) {
                return new LoginModal(
                    (array) PluginHelper::getPlugin('system', 'loginmodal'),
                    Factory::getApplication()
                );
            })
        );
    }
};
