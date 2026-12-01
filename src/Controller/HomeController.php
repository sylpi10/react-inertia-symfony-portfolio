<?php

namespace App\Controller;

use App\Enum\Audience;
use App\Service\FaqContent;
use App\Service\PagePresenter;
use App\Service\PageSeo;
use Nytodev\InertiaBundle\Service\Inertia;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

// pages d'accueil du site, une par public ; les pages projet sont dans ProjectsController
class HomeController extends AbstractController
{
    public function __construct(
        private readonly Inertia $inertia,
        private readonly PagePresenter $presenter,
        private readonly PageSeo $seo,
    ) {
    }

    // accueil = page équipe (recruteurs, CTO, agences)
    #[Route('/', name: 'home', methods: ['GET'])]
    public function getHome(): Response
    {
        return $this->renderAudiencePage(Audience::Team);
    }

    // même portfolio, présenté aux indépendants et TPE qui cherchent un site
    #[Route('/creation-site-web', name: 'client', methods: ['GET'])]
    public function getClientPage(): Response
    {
        return $this->renderAudiencePage(Audience::Client, [
            'offers' => $this->presenter->offers(),
        ]);
    }

    // page de référencement local, contenu statique dans assets/pages/LocalToulouse.tsx ;
    // mode client : même navigation et mêmes pages projet que la page création de site
    #[Route('/developpeur-web-toulouse', name: 'local', methods: ['GET'])]
    public function getLocalPage(): Response
    {
        return $this->inertia->render('LocalToulouse', [
            'audience' => Audience::Client->value,
            'projects' => $this->presenter->projects(Audience::Client),
            'seo' => $this->seo->local(),
        ]);
    }

    // page « prix d'un site vitrine » : contenu statique dans assets/pages/PrixSiteVitrine.tsx ;
    // l'année vient du serveur pour que le titre et le h1 ne vieillissent pas
    #[Route('/creation-site-web/prix-site-vitrine', name: 'pricing', methods: ['GET'])]
    public function getPricingPage(): Response
    {
        $year = (int) date('Y');

        return $this->inertia->render('PrixSiteVitrine', [
            'audience' => Audience::Client->value,
            'year' => $year,
            'seo' => $this->seo->pricing($year),
        ]);
    }

    // page « développeur en marque blanche » pour les agences : contenu statique dans
    // assets/pages/MarqueBlanche.tsx ; mode équipe (agences = public de l'accueil)
    #[Route('/developpeur-marque-blanche', name: 'white_label', methods: ['GET'])]
    public function getWhiteLabelPage(): Response
    {
        return $this->inertia->render('MarqueBlanche', [
            'audience' => Audience::Team->value,
            'seo' => $this->seo->whiteLabel(),
        ]);
    }

    // FAQ : questions posées comme les recherches des visiteurs (src/Service/FaqContent.php),
    // affichées par assets/pages/Faq.tsx et reprises en FAQPage dans base.html.twig
    #[Route('/creation-site-web/questions-frequentes', name: 'faq', methods: ['GET'])]
    public function getFaqPage(FaqContent $faq): Response
    {
        return $this->inertia->render('Faq', [
            'audience' => Audience::Client->value,
            'faq' => $faq->sections(),
            'seo' => $this->seo->faq(),
        ]);
    }

    /**
     * Page d'accueil d'un public : ses projets, le parcours, les avis et les props propres à la page.
     *
     * @param array<string, mixed> $props
     */
    private function renderAudiencePage(
        Audience $audience,
        array $props = [],
    ): Response {
        return $this->inertia->render(
            Audience::Team === $audience ? 'Team' : 'Client',
            [
                'audience' => $audience->value,
                'projects' => $this->presenter->projects($audience),
                'experiences' => $this->presenter->experiences($audience),
                'reviews' => $this->presenter->reviews(),
                'seo' => $this->seo->audiencePage($audience),
                ...$props,
            ],
        );
    }
}
