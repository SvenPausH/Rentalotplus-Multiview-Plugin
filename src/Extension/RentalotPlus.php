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

    // a paragraph that holds nothing but one call, as the editor writes it: <p>{rentalot_plus ...}</p>
    private const PARA_REGEX  = '#<p(?:\s[^>]*)?>(?:\s|&nbsp;|&\#160;|\xC2\xA0)*(\{rentalot_plus[^}]*\})(?:\s|&nbsp;|&\#160;|\xC2\xA0)*</p>#i';

    // output that starts with one of these is a block and must not be inside <p>
    private const BLOCK_REGEX = '#^\s*(?:<!--.*?-->\s*)*<(?:div|table|form|h[1-6]|ul|ol|dl|section|article|aside|nav|figure|iframe|script|style|p|blockquote|pre|hr|address|fieldset|noscript)\b#is';

    /** @var string[] opening <p> tags of the paragraphs taken off, by number */
    private array $paragraphs = [];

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

        // the editor puts each call into its own paragraph, but most views output tables or divs,
        // which must not be inside <p>; mark these paragraphs now and decide after the output is in
        $this->unwrapParagraphs($article);

        try {
            $this->runHelper($event, $article);
        } finally {
            $this->restoreParagraphs($article);
        }
    }

    private function runHelper(ContentPrepareEvent $event, object $article): void
    {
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

//-------------------------------------------------------------------------------
// Replace <p>{rentalot_plus ...}</p> with the call between two numbered markers
//
    private function unwrapParagraphs(object $article): void
    {
        $this->paragraphs = [];
        $article->text = preg_replace_callback(self::PARA_REGEX, function (array $m): string {
            $number = count($this->paragraphs);
            $this->paragraphs[$number] = substr($m[0], 0, strpos($m[0], '>') + 1);    // the opening <p ...>
            return '<!--rp-block:' . $number . '-->' . $m[1] . '<!--/rp-block:' . $number . '-->';
        }, $article->text);
    }

//-------------------------------------------------------------------------------
// Remove the markers again; output that is not a block (text, an error message) gets its paragraph back
//
    private function restoreParagraphs(object $article): void
    {
        if (empty($this->paragraphs)) {
            return;
        }

        $article->text = preg_replace_callback('#<!--rp-block:(\d+)-->(.*?)<!--/rp-block:\1-->#s', function (array $m): string {
            if (preg_match(self::BLOCK_REGEX, $m[2])) {
                return $m[2];
            }
            return ($this->paragraphs[(int) $m[1]] ?? '<p>') . $m[2] . '</p>';
        }, $article->text);
        $this->paragraphs = [];
    }

    private function replaceFirstTag(object $article, string $message): void
    {
        $html          = '<strong>{rentalot_plus: ' . $message . '}</strong>';
        $article->text = preg_replace(self::TAG_REGEX, $html, $article->text, 1);
    }
}
