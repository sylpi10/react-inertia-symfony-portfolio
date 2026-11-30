<?php

namespace App\Tests\Controller;

use App\Repository\ProjectRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class FaqPageTest extends WebTestCase
{
    public function testFaqPageIsIndexable(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/creation-site-web/questions-frequentes');

        self::assertResponseIsSuccessful();

        $title = $crawler->filter('title')->text();
        self::assertSame('FAQ création et reprise de site web | Sylvain Pillet', $title);
        self::assertLessThanOrEqual(60, mb_strlen($title));

        $description = $crawler->filter('meta[name="description"]')->attr('content');
        self::assertStringContainsString('IA', $description);
        self::assertLessThanOrEqual(155, mb_strlen($description));

        self::assertSame(
            'http://localhost/creation-site-web/questions-frequentes',
            $crawler->filter('link[rel="canonical"]')->attr('href'),
        );

        $page = json_decode(
            $crawler->filter('script[data-page="app"]')->text(),
            true,
            flags: \JSON_THROW_ON_ERROR,
        );
        self::assertSame('Faq', $page['component']);
        self::assertSame('client', $page['props']['audience']);
        self::assertNotEmpty($page['props']['faq']);
    }

    public function testEveryQuestionIsInTheFaqPageStructuredData(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/creation-site-web/questions-frequentes');

        $faqPage = null;
        foreach ($crawler->filter('script[type="application/ld+json"]') as $script) {
            $data = json_decode($script->textContent, true, flags: \JSON_THROW_ON_ERROR);
            if ('FAQPage' === $data['@type']) {
                $faqPage = $data;
            }
        }
        self::assertNotNull($faqPage, 'données structurées FAQPage absentes');

        $page = json_decode(
            $crawler->filter('script[data-page="app"]')->text(),
            true,
            flags: \JSON_THROW_ON_ERROR,
        );
        $questions = array_merge(...array_column($page['props']['faq'], 'questions'));

        self::assertCount(\count($questions), $faqPage['mainEntity']);
        self::assertSame('Question', $faqPage['mainEntity'][0]['@type']);
        self::assertSame($questions[0]['question'], $faqPage['mainEntity'][0]['name']);
        self::assertSame($questions[0]['answer'], $faqPage['mainEntity'][0]['acceptedAnswer']['text']);
    }

    public function testOtherPagesHaveNoFaqStructuredData(): void
    {
        $client = static::createClient();
        $client->request('GET', '/creation-site-web/prix-site-vitrine');

        self::assertStringNotContainsString('FAQPage', (string) $client->getResponse()->getContent());
    }

    public function testFaqPageIsListedInTheSitemap(): void
    {
        $client = static::createClient();
        // sitemap : liste des projets lue en base, remplacée par une liste vide
        $projects = $this->createStub(ProjectRepository::class);
        $projects->method('findAll')->willReturn([]);
        static::getContainer()->set(ProjectRepository::class, $projects);

        $client->request('GET', '/sitemap.xml');

        self::assertResponseIsSuccessful();
        self::assertStringContainsString(
            '<loc>http://localhost/creation-site-web/questions-frequentes</loc>',
            (string) $client->getResponse()->getContent(),
        );
    }
}
