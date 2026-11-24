<?php

/**
 * Declare "global" variables for PHPStan and IDEs
 *
 * @var \QUI\Interfaces\Projects\Site $Site
 * @var \QUI\Interfaces\Template\EngineInterface $Engine
 * @var QUI\Template $Template
 */

$ChildrenList = require __DIR__ . '/news-list.children.php';
$query = $_GET['list-q'] ?? '';

if (
    isset($_REQUEST['sheet']) && is_numeric($_REQUEST['sheet']) && (int)$_REQUEST['sheet'] > 1
    || isset($_REQUEST['limit'])
    || ($ChildrenList->isFilterEnabled() && ((is_string($query) && trim($query) !== '') || !empty($_GET['list-tag'])))
) {
    $Site->setAttribute('meta.robots', 'noindex,follow');
}

// Prepare the list before the page head; the site type owns the page graph.
$childrenListHtml = $ChildrenList->create();

try {
    $ListJsonLd = $ChildrenList->getJsonLd();

    if ($ListJsonLd !== null) {
        $Template->getJsonLd()->setJsonLdNode('newsList', $ListJsonLd->getJsonLdData());
    }
} catch (QUI\Exception $Exception) {
    QUI\System\Log::addWarning($Exception->getMessage());
}

$Engine->assign([
    'childrenListHtml' => $childrenListHtml,
    'ChildrenList' => $ChildrenList
]);
