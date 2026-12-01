<?php

namespace App\Tests\Command;

use App\Repository\ProjectRepository;
use App\Service\IndexNow;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

final class IndexNowSubmitCommandTest extends KernelTestCase
{
    public function testSubmitsEverySitemapPage(): void
    {
        $kernel = self::bootKernel();
        $container = static::getContainer();

        // projets lus en base : liste vide, seules les pages fixes restent
        $projects = $this->createStub(ProjectRepository::class);
        $projects->method('findAll')->willReturn([]);
        $container->set(ProjectRepository::class, $projects);

        // pas d'appel réel à IndexNow
        $response = new MockResponse('', ['http_code' => 202]);
        $container->set(IndexNow::class, new IndexNow(
            new MockHttpClient($response),
            $container->get(UrlGeneratorInterface::class),
            'test-key',
        ));

        $tester = new CommandTester((new Application($kernel))->find('app:indexnow:submit'));
        $tester->execute([]);

        $tester->assertCommandIsSuccessful();
        self::assertSame([
            'http://localhost/',
            'http://localhost/creation-site-web',
            'http://localhost/developpeur-web-toulouse',
            'http://localhost/creation-site-web/prix-site-vitrine',
            'http://localhost/creation-site-web/questions-frequentes',
            'http://localhost/developpeur-marque-blanche',
        ], json_decode($response->getRequestOptions()['body'], true)['urlList']);
    }
}
