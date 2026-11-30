<?php

/**
 * @package     Joomla.Plugin
 * @subpackage  System.loginmodal
 *
 * @copyright   (C) 2026 Brian Teeman
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace Joomla\\Plugin\\System\\LoginModal\\Extension;

use Joomla\\CMS\\Application\\CMSApplicationInterface;
use Joomla\\CMS\\Document\\HtmlDocument;
use Joomla\\CMS\\Factory;
use Joomla\\CMS\\Helper\\ModuleHelper;
use Joomla\\CMS\\Language\\Text;
use Joomla\\CMS\\Plugin\\CMSPlugin;
use Joomla\\Event\\SubscriberInterface;

\\defined('_JEXEC') or die;

/**
 * Login Modal system plugin.
 */
final class LoginModal extends CMSPlugin implements SubscriberInterface
{
    /**
     * The rendered modal markup.
     *
     * @var string
     */
    protected $modalHtml = '';

    /**
     * Constructor.
     */
    public function __construct(array $config, CMSApplicationInterface $app)
    {
        parent::__construct($config);

        $this->setApplication($app);
    }

    /**
     * Subscribe to the frontend rendering events.
     */
    public static function getSubscribedEvents(): array
    {
        return [
            'onAfterDispatch' => 'onAfterDispatch',
            'onBeforeRender'  => 'onBeforeRender',
            'onAfterRender'   => 'onAfterRender',
        ];
    }

    /**
     * Add the Bootstrap modal behaviour to matching links.
     */
    public function onAfterDispatch(): void
    {
        $app      = $this->getApplication();
        $document = Factory::getDocument();

        if (!$app->isClient('site') || !($document instanceof HtmlDocument)) {
            return;
        }

        if (!ModuleHelper::getModules('modal')) {
            return;
        }

        $selector = (string) $this->params->get('selector', 'a[href*="login"], a[href*="logout"]');
        $selector = json_encode($selector, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);

        $script = <<<JS
        document.addEventListener("DOMContentLoaded", function () {
            document.querySelectorAll($selector).forEach((login) => {
                login.setAttribute('data-bs-toggle', 'modal');
                login.setAttribute('data-bs-target', '#loginModal');
            });
        });
        JS;

        $document->getWebAssetManager()
            ->useScript('bootstrap.modal')
            ->addInlineScript($script);
    }

    /**
     * Render the modal markup before the document is rendered.
     */
    public function onBeforeRender(): void
    {
        $app      = $this->getApplication();
        $document = Factory::getDocument();

        if (!$app->isClient('site') || !($document instanceof HtmlDocument)) {
            return;
        }

        $modules = ModuleHelper::getModules('modal');

        if (!$modules) {
            return;
        }

        ob_start();
        ?>
        <div
            class="modal fade"
            id="loginModal"
            tabindex="-1"
            aria-labelledby="loginModalLabel"
            aria-hidden="true"
        >
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="loginModalLabel">
                            <?php echo ($app->getIdentity()->get('guest')) ? Text::_('JLOGIN') : Text::_('JLOGOUT'); ?>
                        </h5>
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="<?php echo Text::_('JCLOSE'); ?>"
                        ></button>
                    </div>
                    <div class="modal-body">
                        <?php foreach ($modules as $module) : ?>
                            <?php echo ModuleHelper::renderModule($module); ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php
        $this->modalHtml = (string) ob_get_clean();
    }

    /**
     * Append the modal to the completed HTML response.
     */
    public function onAfterRender(): void
    {
        if ($this->modalHtml === '' || !$this->getApplication()->isClient('site')) {
            return;
        }

        $document = Factory::getDocument();

        if (!($document instanceof HtmlDocument)) {
            return;
        }

        $app     = $this->getApplication();
        $body    = $app->getBody();
        $bodyEnd = strripos($body, '</body>');

        if ($bodyEnd === false) {
            return;
        }

        $body = substr_replace($body, $this->modalHtml, $bodyEnd, 0);

        $app->setBody($body);
    }
}
