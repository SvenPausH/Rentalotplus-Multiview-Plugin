<?php
/********************************************************************
Product		: Rentalot Plus - Content Plugin (Multi-View)
Original	: Les Arbres Design 2009-2023 (Website nicht mehr verfuegbar)
Maintained	: https://github.com/SvenPausH/Rentalotplus
Licence		: GNU General Public License
*********************************************************************/
namespace Rentalotplus\Plugin\Content\RentalotPlus\Extension;

defined('_JEXEC') or die;

use Joomla\CMS\Document\HtmlDocument;
use Joomla\CMS\Event\Content\ContentPrepareEvent;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Event\SubscriberInterface;

final class RentalotPlus extends CMSPlugin implements SubscriberInterface
{
    private const HELPER_FILE = JPATH_ADMINISTRATOR . '/components/com_rentalotplus/helpers/article_plugin.php';
    private const TAG_REGEX   = '#\{rentalot_plus[^}]*\}#';

    public static function getSubscribedEvents(): array
    {
        return ['onContentPrepare' => 'onContentPrepare'];
    }

//-------------------------------------------------------------------------------
// Joomla calls this for every article so we need to determine as quickly as possible
//  if there are any calls for us in this article
//
    public function onContentPrepare(ContentPrepareEvent $event): void
    {
        // only run in the front end
        $app = $this->getApplication();

        if (!$app->isClient('site')) {
            return;
        }

        if (!($app->getDocument() instanceof HtmlDocument)) {
            return;
        }

        // any calls for us in this article?
        $article = $event->getItem();

        if (!is_object($article) || empty($article->text)) {
            return;
        }

        if (strpos($article->text, '{rentalot_plus ') === false) {
            return;
        }

        // there is a call for us in this article so bring in the rest of the code
        if (!is_file(self::HELPER_FILE)) {
            $this->replaceFirstTag($article, 'Cannot proceed because Rentalot Plus component is not installed or is the wrong version');
            return;
        }

        require_once self::HELPER_FILE;

        // make sure the helper file has the class we need - it changed at version 9.00
        if (!class_exists('LARP_article_plugin_helper')) {
            $this->replaceFirstTag($article, 'Cannot proceed because the Rentalot Plus component installed is the wrong version');
            return;
        }

        $params    = $event->getParams();
        $rp_plugin = new \LARP_article_plugin_helper();
        $rp_plugin->article_plugin($this, $event->getContext(), $article, $params);
    }

    private function replaceFirstTag(object $article, string $message): void
    {
        $html          = '<strong>{rentalot_plus: ' . $message . '}</strong>';
        $article->text = preg_replace(self::TAG_REGEX, $html, $article->text, 1);
    }
}
