<?php

namespace App\Service;

/**
 * Questions de la page FAQ, formulées comme les recherches des visiteurs
 * (« j'ai commencé mon site avec une IA… »). Une seule source pour la page
 * (assets/pages/Faq.tsx) et pour les données structurées FAQPage (base.html.twig).
 * id : ancre du thème, utilisée par les liens d'autres pages (#projet-bloque).
 * Réponses en texte brut : elles sont reprises telles quelles dans le JSON-LD.
 */
final class FaqContent
{
    /**
     * @return list<array{id: string, title: string, questions: list<array{question: string, answer: string, link?: array{href: string, label: string}}>}>
     */
    public function sections(): array
    {
        return [
            [
                'id' => 'projet-bloque',
                'title' => 'Votre projet est bloqué',
                'questions' => [
                    [
                        'question' => 'J’ai commencé mon site avec une IA, mais je n’arrive plus à l’avancer. Pouvez-vous le reprendre ?',
                        'answer' => 'Oui. Les outils comme ChatGPT, Lovable, Bolt, Cursor ou v0 permettent d’aller vite au début, puis on bloque souvent : un bug qu’on ne sait pas corriger, une fonction qui casse le reste, une mise en ligne qui ne marche pas. Je regarde le code existant, je vous dis ce qui peut être gardé, et je reprends le projet pour le terminer, le mettre en ligne et le rendre fiable.',
                    ],
                    [
                        'question' => 'Mon site a été généré par une IA : est-il prêt à être mis en ligne ?',
                        'answer' => 'Pas toujours. Un site généré peut sembler fonctionner tout en ayant des failles de sécurité, des clés d’accès visibles, des pages lentes ou mal référencées. Je fais un état des lieux du code, de la sécurité et du référencement, puis je corrige ce qui doit l’être avant la mise en ligne.',
                    ],
                    [
                        'question' => 'Mon développeur ne répond plus. Pouvez-vous reprendre mon site ?',
                        'answer' => 'Oui, à condition de récupérer l’accès au code, à l’hébergement et au nom de domaine. Je vous aide à retrouver ces accès, j’analyse le site, puis je reprends sa maintenance ou je termine les développements en cours.',
                    ],
                    [
                        'question' => 'Mon site est lent ou n’apparaît pas sur Google. Que faire ?',
                        'answer' => 'Je commence par un audit : vitesse d’affichage, balises, structure des pages, indexation dans la Search Console. Selon les résultats, des corrections ciblées suffisent ou une refonte est plus rentable. Dans les deux cas, vous savez ce qui pose problème avant de décider.',
                        'link' => ['href' => '/developpeur-web-toulouse', 'label' => 'Le référencement de vos pages'],
                    ],
                    [
                        'question' => 'Mon site WordPress ou Wix ne me convient plus. Faut-il tout refaire ?',
                        'answer' => 'Pas forcément. Si le site est lent, difficile à modifier ou coûte cher en abonnements, une refonte sur mesure peut être la bonne solution. Je reprends vos contenus et je conserve vos adresses de pages pour ne pas perdre votre référencement.',
                    ],
                ],
            ],
            [
                'id' => 'trouver-un-developpeur',
                'title' => 'Vous cherchez quelqu’un pour créer votre site',
                'questions' => [
                    [
                        'question' => 'Je cherche quelqu’un pour créer mon site internet. Par où commencer ?',
                        'answer' => 'Décrivez votre activité et ce que vous attendez du site avec le formulaire de contact : présenter vos services, être trouvé sur Google, prendre des rendez-vous… Nous en parlons ensemble, puis je vous envoie un devis gratuit et sans engagement.',
                        'link' => ['href' => '#contact', 'label' => 'Décrire mon projet'],
                    ],
                    [
                        'question' => 'Je n’y connais rien en informatique. Est-ce un problème ?',
                        'answer' => 'Non. Je m’occupe de toute la partie technique : nom de domaine, hébergement, mise en ligne. Je vous explique chaque étape sans jargon, et le site est livré avec un espace d’administration simple pour modifier vos textes et vos photos.',
                    ],
                    [
                        'question' => 'Freelance, agence ou constructeur de site : que choisir ?',
                        'answer' => 'Un constructeur (Wix, Squarespace…) coûte peu au départ mais vous payez un abonnement tant que le site existe, et vous faites tout vous-même. Une agence est souvent plus chère. En freelance, vous payez le site une fois, il vous appartient, et vous parlez directement à la personne qui le construit.',
                        'link' => ['href' => '/creation-site-web/prix-site-vitrine', 'label' => 'Le prix d’un site vitrine'],
                    ],
                    [
                        'question' => 'Travaillez-vous seulement à Toulouse ?',
                        'answer' => 'Non. Je suis installé à Toulouse et je peux rencontrer les clients de l’agglomération sur place, mais je travaille aussi à distance, en visio, avec des clients partout en France.',
                        'link' => ['href' => '/developpeur-web-toulouse', 'label' => 'Développeur web à Toulouse'],
                    ],
                    [
                        'question' => 'Pouvez-vous développer une application web sur mesure ?',
                        'answer' => 'Oui : outil métier, espace client, plateforme de réservation ou de gestion. Je développe en React, Next.js et Symfony, avec cinq ans d’expérience sur une boutique en ligne à fort trafic.',
                        'link' => ['href' => '/creation-site-web#projects', 'label' => 'Voir les réalisations'],
                    ],
                ],
            ],
            [
                'id' => 'prix-et-deroulement',
                'title' => 'Prix et déroulement',
                'questions' => [
                    [
                        'question' => 'Combien coûte un site internet ?',
                        'answer' => 'Un site vitrine coûte chez moi à partir de 1 200 € pour un site essentiel, et à partir de 2 200 € pour un site sur mesure. Les refontes et les applications sont sur devis. Le prix dépend du nombre de pages, du design et des fonctions.',
                        'link' => ['href' => '/creation-site-web/prix-site-vitrine', 'label' => 'Le détail des tarifs'],
                    ],
                    [
                        'question' => 'Le devis est-il payant ?',
                        'answer' => 'Non, le devis est gratuit et sans engagement.',
                    ],
                    [
                        'question' => 'Comment se passe la création d’un site ?',
                        'answer' => 'Un premier échange pour comprendre votre activité, un devis, puis la conception des pages et du design que vous validez. Je développe ensuite le site, vous le testez avant la mise en ligne, et je vous montre comment le modifier vous-même.',
                    ],
                    [
                        'question' => 'Y a-t-il des frais après la mise en ligne ?',
                        'answer' => 'Un site a quelques frais réguliers : le nom de domaine (une dizaine d’euros par an en général) et l’hébergement. Je propose un forfait mensuel d’hébergement et de maintenance qui comprend les mises à jour, la sécurité et les petites modifications. Vous restez libre de gérer l’hébergement vous-même.',
                    ],
                ],
            ],
            [
                'id' => 'apres-la-mise-en-ligne',
                'title' => 'Après la mise en ligne',
                'questions' => [
                    [
                        'question' => 'Pourrai-je modifier mon site moi-même ?',
                        'answer' => 'Oui, chaque site a un espace d’administration pour changer vos textes, vos photos et vos offres sans passer par moi.',
                    ],
                    [
                        'question' => 'Le site m’appartient-il ?',
                        'answer' => 'Oui. Vous payez le site une fois, sans abonnement obligatoire, et il vous appartient. Si vous changez de prestataire, vous gardez votre site et vos contenus.',
                    ],
                    [
                        'question' => 'Mon site sera-t-il bien référencé sur Google ?',
                        'answer' => 'Le référencement technique est compris : site rapide, titres et descriptions écrits pour chaque page, données structurées, adapté au mobile. Chaque page est contrôlée avec les outils de Google avant et après la mise en ligne.',
                    ],
                ],
            ],
        ];
    }
}
