<?php

namespace App\Service;

use App\Entity\Project;
use App\Enum\Audience;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

/**
 * Prop "seo" des pages, lue par base.html.twig : title, meta description,
 * canonical et visuel de partage.
 */
final class PageSeo
{
    // accueil = page équipe (recruteurs, CTO, agences), le cœur de l'activité
    private const string HOME_TITLE = 'Sylvain Pillet – Développeur React / Symfony à Toulouse';
    // 155 caractères max pour ne pas être tronquée
    private const string HOME_DESCRIPTION = 'Développeur fullstack React et Symfony à Toulouse ou en full remote : 5 ans en e-commerce, interfaces, API, tests. Disponible pour renforcer votre équipe.';
    private const string CLIENT_TITLE = 'Création de sites web à Toulouse | Sylvain Pillet';
    // l'offre d'abord, l'expérience ensuite
    private const string CLIENT_DESCRIPTION = 'Développeur web freelance à Toulouse : sites vitrines avec back-office, refontes, applications React/Next.js pour indépendants et TPE. 5 ans d’expérience.';

    // page locale : la requête « développeur web freelance Toulouse », sans doublon avec la page création de site
    private const string LOCAL_TITLE = 'Développeur web freelance à Toulouse | Sylvain Pillet';
    private const string LOCAL_DESCRIPTION = 'Développeur web freelance à Toulouse : sites et applications sur mesure, référencement SEO inclus, refontes, pour les indépendants, TPE et PME.';

    public function __construct(
        private readonly ProjectSummary $summary,
        private readonly ProjectShareImage $shareImage,
        private readonly UrlGeneratorInterface $urlGenerator,
    ) {
    }

    /**
     * Accueil (équipe) ou page création de site (client).
     *
     * @return array{title: string, description: string}
     */
    public function audiencePage(Audience $audience): array
    {
        return Audience::Team === $audience
            ? [
                'title' => self::HOME_TITLE,
                'description' => self::HOME_DESCRIPTION,
            ]
            : [
                'title' => self::CLIENT_TITLE,
                'description' => self::CLIENT_DESCRIPTION,
            ];
    }

    /**
     * Page locale « développeur web à Toulouse ».
     *
     * @return array{title: string, description: string}
     */
    public function local(): array
    {
        return [
            'title' => self::LOCAL_TITLE,
            'description' => self::LOCAL_DESCRIPTION,
        ];
    }

    /**
     * Page « prix d'un site vitrine » : la requête « combien coûte un site vitrine ».
     *
     * @return array{title: string, description: string}
     */
    public function pricing(int $year): array
    {
        return [
            'title' => sprintf('Prix d’un site vitrine en %d | Sylvain Pillet', $year),
            'description' => sprintf(
                'Combien coûte un site vitrine en %d ? Mes tarifs : dès 1 200 €, dès 2 200 € sur mesure. Ce qui fait varier le prix et les frais après la mise en ligne.',
                $year,
            ),
        ];
    }

    /**
     * Page « développeur en marque blanche » : les agences qui sous-traitent leurs développements.
     *
     * @return array{title: string, description: string}
     */
    public function whiteLabel(): array
    {
        return [
            'title' => 'Développeur en marque blanche pour agences | Sylvain Pillet',
            'description' => 'Développeur freelance React, Next.js et Symfony en marque blanche pour agences web : sous-traitance discrète, à votre nom, à Toulouse ou en remote.',
        ];
    }

    /**
     * FAQ : les questions des visiteurs qui cherchent un site ou dont le projet est bloqué.
     *
     * @return array{title: string, description: string}
     */
    public function faq(): array
    {
        return [
            'title' => 'FAQ création et reprise de site web | Sylvain Pillet',
            'description' => 'Besoin de quelqu’un pour créer votre site, ou projet commencé avec une IA qui bloque ? Réponses sur la reprise, les prix, les délais et la maintenance.',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function project(Project $project, Audience $audience): array
    {
        $seo = [
            'title' => $this->projectTitle($project, $audience),
            'description' => $this->summary->metaDescription(
                $project,
                $audience,
            ),
            'image' => $this->shareImage($project),
            // dates lisibles par les moteurs et les IA : og:type article + JSON-LD Article
            'article' => [
                'published' => $project->getCreatedAt()->format(\DATE_ATOM),
                'modified' => $project->getUpdatedAt()->format(\DATE_ATOM),
            ],
        ];
        // sans texte propre, la page client répète celle de l'accueil : on la rattache à celle-ci
        if (
            Audience::Client === $audience
            && !$project->hasClientDescription()
        ) {
            $seo['canonical'] = $this->urlGenerator->generate(
                'projects_details',
                ['slug' => $project->getSlug()],
                UrlGeneratorInterface::ABSOLUTE_URL,
            );
        }

        return $seo;
    }

    // page création de site : le besoin du client d'abord s'il est renseigné
    // (« Site web pour guide de haute montagne – Directicimes »), pour être trouvée hors de Toulouse
    private function projectTitle(Project $project, Audience $audience): string
    {
        $need = trim((string) $project->getClientSeoTitle());
        if (Audience::Client === $audience && '' !== $need) {
            return sprintf(
                '%s – %s | Sylvain Pillet',
                $need,
                $project->getName(),
            );
        }

        return sprintf(
            '%s – %s | Sylvain Pillet',
            $project->getName(),
            Audience::Team === $audience
                ? 'Projet web'
                : 'Création de site web',
        );
    }

    /**
     * Page obligatoire mais sans intérêt dans les résultats de recherche.
     *
     * @return array{title: string, description: string, robots: string}
     */
    public function legalNotice(): array
    {
        return [
            'title' => 'Mentions légales | Sylvain Pillet',
            'description' => 'Mentions légales du site de Sylvain Pillet, développeur web à Toulouse : éditeur, hébergeur, données personnelles.',
            'robots' => 'noindex, follow',
        ];
    }

    /**
     * Formulaire d'avis : lien envoyé aux clients, pas une page à trouver.
     *
     * @return array{title: string, description: string, robots: string}
     */
    public function review(): array
    {
        return [
            'title' => 'Laisser un avis | Sylvain Pillet',
            'description' => "Donnez votre avis sur le site ou l'application réalisé avec Sylvain Pillet, développeur web à Toulouse.",
            'robots' => 'noindex, nofollow',
        ];
    }

    /**
     * @return array{title: string, description: string, robots: string}
     */
    public function error(int $status): array
    {
        return [
            'title' => sprintf(
                '%s | Sylvain Pillet',
                404 === $status ? 'Page introuvable' : 'Erreur',
            ),
            'description' => self::HOME_DESCRIPTION,
            'robots' => 'noindex, follow',
        ];
    }

    /**
     * @return array{url: string, width: int, height: int, alt: string}|null
     */
    private function shareImage(Project $project): ?array
    {
        $path = $this->shareImage->publicPath($project);

        return $path
            ? [
                'url' => $path,
                'width' => ProjectShareImage::WIDTH,
                'height' => ProjectShareImage::HEIGHT,
                'alt' => sprintf('Capture du site %s', $project->getName()),
            ]
            : null;
    }
}
