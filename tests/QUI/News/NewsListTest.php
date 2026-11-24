<?php

namespace QUITests\News;

use PHPUnit\Framework\TestCase;
use QUI\Projects\Project;
use QUI\Projects\Site;

class NewsListTest extends TestCase
{
    public function testDefinitionUsesTheNewsPageConfiguration(): void
    {
        $Project = $this->createMock(Project::class);
        $Site = $this->createMock(Site::class);
        $Site->method('getProject')->willReturn($Project);
        $Site->method('getAttribute')->willReturnMap([
            ['quiqqer.settings.news.filter', 'all'],
            ['quiqqer.settings.news.tags', 'Wissen,Technik'],
            ['quiqqer.settings.news.max', 2],
            ['quiqqer.settings.news.template', 'featuredCards']
        ]);
        $List = require dirname(__DIR__, 3) . '/types/news-list.children.php';

        self::assertSame($Site, $List->getAttribute('Site'));
        self::assertSame($Project, $List->getAttribute('Project'));
        self::assertTrue($List->getAttribute('isMainList'));
        self::assertTrue($List->isFilterEnabled());
        self::assertSame('all', $List->getAttribute('filter'));
        self::assertSame('Wissen,Technik', $List->getAttribute('tags'));
        self::assertSame(2, $List->getAttribute('limit'));
        self::assertSame('featuredCards', $List->getAttribute('display'));
        self::assertSame('quiqqer.settings.news.pinned', $List->getAttribute('pinnedAttribute'));
        self::assertSame('release_from DESC', $List->getAttribute('pinnedOrder'));
        self::assertSame([
            'type' => [
                'type' => 'IN',
                'value' => ['quiqqer/news:types/news-entry', 'quiqqer/news:types/news-article']
            ]
        ], $List->getAttribute('where'));
    }
}
