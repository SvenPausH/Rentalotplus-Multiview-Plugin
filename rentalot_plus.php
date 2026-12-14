<?php
/********************************************************************
Product		: Rentalot Plus
Date        : 28 December 2023
Copyright	: Les Arbres Design 2009-2023
Contact		: https://www.lesarbresdesign.info
Licence		: GNU General Public License
*********************************************************************/
defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Factory;

class plgContentRentalot_plus extends CMSPlugin
{

//-------------------------------------------------------------------------------
// Joomla calls this for every article so we need to determine as quickly as possible 
//  if there are any calls for us in this article
//
function onContentPrepare($context, &$article, &$article_params, $page=0)
{
// only run in the front end

	$app = Factory::getApplication();
	if (!$app->isClient('site'))
		return;

	$document = $app->getDocument();
    if (!($document instanceof \Joomla\CMS\Document\HtmlDocument))
	    return;

// any calls for us in this article?

	if (empty($article->text))
        return;

	if (strpos($article->text, '{rentalot_plus ') === false)
		return;

// there is a call for us in this article so bring in the rest of the code

	if (!file_exists(JPATH_ADMINISTRATOR.'/components/com_rentalotplus/helpers/article_plugin.php'))
		{
		$html = "<strong>{rentalot_plus: Cannot proceed because Rentalot Plus component is not installed or is the wrong version}</strong>";
		$article->text = preg_replace('#{rentalot_plus.*}#', $html, $article->text, 1);
		return;
		}
	require_once JPATH_ADMINISTRATOR.'/components/com_rentalotplus/helpers/article_plugin.php';

// make sure the helper file has the class we need - it changed at version 9.00
	
	if (!class_exists('LARP_article_plugin_helper'))
		{
		$html = "<strong>{rentalot_plus: Cannot proceed because the Rentalot Plus component installed is the wrong version}</strong>";
		$article->text = preg_replace('#{rentalot_plus.*}#', $html, $article->text, 1);
		return;
		}
	$rp_plugin = new LARP_article_plugin_helper;
	$rp_plugin->article_plugin($this, $context, $article, $article_params);
}

}