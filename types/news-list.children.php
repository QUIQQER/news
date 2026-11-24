<?php

/**
 * The page controller includes this file to build the main list. The Sitetypes AJAX
 * endpoint loads the same definition so it can render just the list when filters change.
 */

use QUI\Controls\ChildrenList;
use QUI\Interfaces\Projects\Site;
use QUI\News\Utils\EntryData;

/** @var Site $Site */
$ChildrenList = new ChildrenList([
    'ownJsonLd' => false,
    'showTitle' => false,
    'showContent' => false,
    'showImages' => $Site->getAttribute('quiqqer.settings.news.showImages'),
    'showHeader' => $Site->getAttribute('quiqqer.settings.news.showHeader'),
    'showShort' => $Site->getAttribute('quiqqer.settings.news.showShort'),
    'showCreator' => $Site->getAttribute('quiqqer.settings.news.showCreator'),
    'showDate' => $Site->getAttribute('quiqqer.settings.news.showDate'),
    'showTime' => $Site->getAttribute('quiqqer.settings.news.showTime'),
    'Site' => $Site,
    'Project' => $Site->getProject(),
    'isMainList' => true,
    'where' => [
        'type' => [
            'type'  => 'IN',
            'value' => [
                'quiqqer/news:types/news-entry',
                'quiqqer/news:types/news-article'
            ]
        ]
    ],
    'limit' => $Site->getAttribute('quiqqer.settings.news.max'),
    'itemtype' => "https://schema.org/ItemList",
    'child-itemtype' => "https://schema.org/NewsArticle",
    'display' => $Site->getAttribute('quiqqer.settings.news.template'),
    'cardLayout' => $Site->getAttribute('quiqqer.settings.news.cards.layout'),
    'cardColumns' => $Site->getAttribute('quiqqer.settings.news.cards.columns'),
    'cardColumnsTablet' => $Site->getAttribute('quiqqer.settings.news.cards.columnsTablet'),
    'cardColumnsMobile' => $Site->getAttribute('quiqqer.settings.news.cards.columnsMobile'),
    'cardImageFit' => $Site->getAttribute('quiqqer.settings.news.cards.imageFit'),
    'cardAspectRatio' => $Site->getAttribute('quiqqer.settings.news.cards.aspectRatio'),
    'cardGap' => $Site->getAttribute('quiqqer.settings.news.cards.gap'),
    'mediaImagePosition' => $Site->getAttribute('quiqqer.settings.news.media.imagePosition'),
    'mediaImageWidth' => $Site->getAttribute('quiqqer.settings.news.media.imageWidth'),
    'filter' => $Site->getAttribute('quiqqer.settings.news.filter'),
    'tags' => $Site->getAttribute('quiqqer.settings.news.tags'),
    'parentInputList' => false,
    'pinnedAttribute' => 'quiqqer.settings.news.pinned',
    'pinnedOrder' => 'release_from DESC'
]);

$ChildrenList->addEvent('onMetaList', static function (
    ChildrenList $ChildrenList,
    Site $Site,
    QUI\Controls\Utils\MetaList $MetaList
) {
    $MetaList->add('headline', $Site->getAttribute('title'));
    $MetaList->add('datePublished', EntryData::getDisplayDate($Site));
    $dateModified = QUI\Utils\StructuredData::getModificationDate(
        $Site->getAttribute('c_date'),
        $Site->getAttribute('e_date')
    );

    if ($dateModified !== null) {
        $MetaList->add('dateModified', $dateModified);
    }
    $MetaList->add('mainEntityOfPage', $Site->getUrlRewrittenWithHost());

    try {
        // author
        $User = QUI::getUsers()->get($Site->getAttribute('c_user'));

        $MetaList->add('author', $User->getName());
    } catch (QUI\Exception $Exception) {
        if (
            !$Exception instanceof QUI\Users\Exception
            || $Exception->getCode() !== 404
        ) {
            QUI\System\Log::writeException($Exception);
        }
    }

    // publisher
    $Publisher = new QUI\Controls\Utils\MetaList\Publisher();
    $Publisher->importFromProject($Site->getProject());
    $MetaList->add('publisher', $Publisher);

    $MetaList->add('image', EntryData::getAbsoluteImageUrl($Site));
});

return $ChildrenList;
