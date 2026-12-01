<?php

namespace App\Tests\Controller;

use App\Repository\ProjectRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class WhiteLabelPageTest extends WebTestCase
{
    public function testWhiteLabelPageIsIndexable(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/developpeur-marque-blanche');

        self::assertResponseIsSuccessful();

        $title = $crawler->filter('title')->text();
        self::assertSame('Développeur en marque blanche pour agences | Sylvain Pillet', $title);
        self::assertLessThanOrEqual(60, mb_strlen($title));

        $description = $crawler->filter('meta[name="description"]')->attr('content');
        self::assertStringContainsString('marque blanche', $description);
        self::assertLessThanOrEqual(155, mb_strlen($description));

        self::assertSame(
            'http://localhost/developpeur-marque-blanche',
            $crawler->filter('link[rel="canonical"]')->attr('href'),
        );
        self::assertSame('index, follow', $crawler->filter('meta[name="robots"]')->attr('content'));

        $page = json_decode(
            $crawler->filter('script[data-page="app"]')->text(),
            true,
            flags: \JSON_THROW_ON_ERROR,
        );
        self::assertSame('MarqueBlanche', $page['component']);
        // agences = public de l'accueil : navigation et formulaire « équipe »
        self::assertSame('team', $page['props']['audience']);
    }

    public function testWhiteLabelPageIsListedInTheSitemap(): void
    {
        $client = static::createClient();
        // sitemap : liste des projets lue en base, remplacée par une liste vide
        $projects = $this->createStub(ProjectRepository::class);
        $projects->method('findAll')->willReturn([]);
        static::getContainer()->set(ProjectRepository::class, $projects);

        $client->request('GET', '/sitemap.xml');

        self::assertResponseIsSuccessful();
        self::assertStringContainsString(
            '<loc>http://localhost/developpeur-marque-blanche</loc>',
            (string) $client->getResponse()->getContent(),
        );
    }
}
