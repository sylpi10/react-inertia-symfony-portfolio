import { Link } from "@inertiajs/react";
import Footer from "../components/sections/Footer";
import Contact from "../components/sections/contact/Contact";
import { projectPath } from "../lib/paths";

const CLIENT_PATH = "/creation-site-web";
const FAQ_PATH = `${CLIENT_PATH}/questions-frequentes`;

const services = [
    {
        title: "Intégration et front-end",
        text: "Maquettes Figma ou Adobe XD intégrées au pixel près, en React, Next.js, Twig, HTML natif... Interfaces rapides, responsives et accessibles.",
    },
    {
        title: "Back-end et API",
        text: "Développement Symfony et PHP : back-offices, API REST, connexions à des services tiers, sites et applications sur mesure.",
    },
    {
        title: "Reprise et maintenance",
        text: "Reprise d’un projet existant, correction de bugs, montée de version, évolutions sur un site déjà en ligne chez votre client.",
    },
    {
        title: "Performance et SEO technique",
        text: "Core Web Vitals, PageSpeed au-dessus de 95, balises, données structurées : des sites livrés prêts à être référencés.",
    },
    {
        title: "E-commerce Magento et Sylius",
        text: "Cinq ans sur une boutique Magento à fort trafic : modules, thèmes, catalogue et tunnel de commande. Boutiques Sylius sur la base Symfony.",
    },
];

// page de référencement « développeur en marque blanche » pour les agences web :
// contenu statique, mise en page des pages locale et prix (_local.scss)
export default function MarqueBlanche() {
    return (
        <>
            <div className="section-container local-container">
                <h1 className="section-title">
                    Développeur en marque blanche et sous-traitance pour agences
                    web
                </h1>
                <p className="local-intro">
                    Votre agence a plus de projets que de développeurs, ou
                    besoin d’une compétence React ou Symfony ponctuelle ? Je
                    développe <strong>en marque blanche</strong> : le travail
                    est livré <strong>sous votre nom</strong>, votre client
                    reste le vôtre. Freelance basé à Toulouse, je travaille sur
                    place ou en full remote, partout en France.
                </p>

                <section className="qa-wrapper">
                    <h2>J'interviens sur</h2>
                    <ul className="local-cards">
                        {services.map((service, index) => (
                            <li key={service.title} className="local-card">
                                <div className="local-card-title">
                                    <span
                                        className="local-card-number"
                                        aria-hidden="true"
                                    >
                                        {String(index + 1).padStart(2, "0")}
                                    </span>
                                    <h3>{service.title}</h3>
                                </div>
                                <div className="local-card-body">
                                    <p className="local-card-text">
                                        {service.text}
                                    </p>
                                </div>
                            </li>
                        ))}
                    </ul>
                </section>

                <section className="qa-wrapper">
                    <h2>Comment se passe la marque blanche</h2>
                    <ul className="local-list">
                        <li>
                            <strong>Votre nom, pas le mien</strong> : aucune
                            mention de mon nom dans le site, le code ou les
                            livrables. Les droits sont cédés à l'agence à la
                            réception du paiement. Vous présentez le travail
                            comme celui de votre agence.
                        </li>
                        <li>
                            <strong>Votre client reste le vôtre</strong> : je
                            passe par vous, et ne contacte jamais votre client
                            sans votre accord.
                        </li>
                        <li>
                            <strong>Vos outils et vos conventions</strong> :
                            votre dépôt Git, votre gestion de projet (Jira,
                            Trello, Asana, ClickUp…), votre messagerie d’équipe
                            et vos règles de code.
                        </li>
                        <li>
                            <strong>Confidentialité</strong> : les projets et
                            les informations de vos clients restent
                            confidentiels.
                        </li>
                        <li>
                            <strong>Un code que vous pouvez reprendre</strong> :
                            testé, documenté, livré dans votre dépôt. Votre
                            équipe peut le faire évoluer sans moi.
                        </li>
                    </ul>
                </section>

                <section className="qa-wrapper">
                    <h2>Les missions que j’accepte</h2>
                    <ul className="local-list">
                        <li>
                            <strong>Mission ponctuelle ou récurrente</strong> :
                            un projet précis, ou un renfort régulier sur vos
                            projets au fil de l’année.
                        </li>
                        <li>
                            <strong>Au forfait ou en régie</strong> : un prix
                            fixe pour un périmètre défini, ou une facturation à
                            la journée quand le besoin évolue.
                        </li>
                        <li>
                            <strong>Renfort sur un pic de charge</strong> :
                            plusieurs projets à livrer en même temps, une équipe
                            en sous-effectif.
                        </li>
                        <li>
                            <strong>Reprise de projet</strong> : un site ou une
                            application commencé par un autre prestataire, à
                            terminer ou à maintenir.
                        </li>
                    </ul>
                    <p>
                        <strong>Disponibilité :</strong> Capacité d'intervention
                        jusqu'à 5 jours par semaine selon les disponibilités et
                        la durée de la mission.
                    </p>
                </section>

                <section className="qa-wrapper">
                    <h2>Autonomie, communication et délais</h2>
                    <p>
                        Vous avez un seul interlocuteur, du devis à la
                        livraison, et un point d’avancement régulier au rythme
                        qui vous convient. Avant de démarrer, nous validons
                        ensemble un devis et un délai : vous savez ce qui sera
                        livré, et quand. Pendant le développement, vous suivez
                        le travail sur des versions de test en ligne, à une
                        adresse provisoire que vous pouvez montrer à votre
                        client.
                    </p>
                </section>

                <section className="qa-wrapper">
                    <h2>Pourquoi sous-traiter à un développeur freelance ?</h2>
                    <p>
                        Recruter pour un pic d’activité ou une compétence
                        ponctuelle coûte cher et prend du temps. En
                        sous-traitance, vous ajoutez un développeur expérimenté
                        le temps d’un projet, vous acceptez plus de demandes
                        clients, et vous gardez la relation et la marge. Vous
                        avez un seul interlocuteur technique, qui s’adapte à
                        votre façon de travailler.
                    </p>
                </section>

                <section className="qa-wrapper">
                    <h2>Stack et méthodes</h2>
                    <p>
                        React, TypeScript, Next.js, Symfony, PHP, MySQL, Sass.
                        Tests automatisés (PHPUnit, Vitest), intégration
                        continue avec GitHub Actions, Docker, architecture en
                        couches. Chaque livraison est contrôlée : performance,
                        accessibilité et référencement technique.
                    </p>
                </section>

                <section className="qa-wrapper">
                    <h2>Références</h2>
                    <p>
                        Pendant cinq ans, j’ai développé en équipe la boutique
                        en ligne Magento{" "}
                        <Link href={projectPath("ludilabel", "team")}>
                            Ludilabel
                        </Link>{" "}
                        et son outil de personnalisation{" "}
                        <Link href={projectPath("labelmaker", "team")}>
                            Labelmaker
                        </Link>
                        , en Symfony et React : revues de code, déploiements,
                        travail avec les équipes produit et marketing. Je sais
                        m’intégrer à un projet existant et à une équipe en
                        place.
                    </p>
                    <p>Des projets proches de ce que confient les agences :</p>
                    <ul className="local-list">
                        <li>
                            <Link href={projectPath("directicimes", "team")}>
                                Directicimes
                            </Link>{" "}
                            : site Symfony pour un guide de haute montagne,
                            référencement soigné page par page.
                        </li>
                        <li>
                            <Link href={projectPath("ava", "team")}>Ava</Link> :
                            application React installable (PWA), avec une API
                            Symfony et du temps réel.
                        </li>
                        <li>
                            <Link href={projectPath("utopix", "team")}>
                                Utopix
                            </Link>{" "}
                            : application Next.js et TypeScript, avec base de
                            données (Prisma).
                        </li>
                    </ul>
                    <p>
                        Ludilabel, Directicimes, L’Atelier Chenoa et d’autres
                        clients me recommandent : voir{" "}
                        <Link href="/#avis">leurs avis</Link>, et d’autres
                        recommandations sur{" "}
                        <a
                            href="https://www.malt.fr/profile/sylvainpillet1"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            mon profil Malt
                        </a>
                        .
                    </p>
                </section>

                <section className="qa-wrapper local-faq">
                    <h2>Questions fréquentes</h2>
                    <h3>Votre client saura-t-il que je sous-traite ?</h3>
                    <p>
                        Non, sauf si vous le souhaitez. Je n’apparais nulle part
                        et je ne contacte pas votre client sans vous.
                    </p>
                    <h3>Travaillez-vous à distance ?</h3>
                    <p>
                        Oui, en full remote avec des agences partout en France,
                        ou sur place à Toulouse et dans son agglomération.
                    </p>
                    <h3>
                        Pouvez-vous intervenir sur un projet déjà commencé ?
                    </h3>
                    <p>
                        Oui. Je prends le temps de lire le code et vos
                        conventions avant de toucher à quoi que ce soit, puis je
                        m’aligne sur ce qui existe.
                    </p>

                    <p>
                        <Link href={FAQ_PATH}>
                            Toutes les questions fréquentes
                        </Link>
                    </p>
                </section>

                <section className="local-cta">
                    <p>
                        Un projet à sous-traiter, un renfort à prévoir ?
                        Décrivez-moi votre besoin en deux lignes.
                    </p>
                    <div className="local-actions">
                        <a href="#contact" className="local-button">
                            Me contacter
                        </a>
                        <Link
                            href="/#projects"
                            className="local-button secondary"
                        >
                            Voir les projets
                        </Link>
                    </div>
                </section>

                <section className="local-author">
                    <p>
                        <strong>Sylvain Pillet</strong>
                        <br />
                        Développeur web freelance React et Symfony à Toulouse,
                        en marque blanche pour les agences web, partout en
                        France.
                    </p>
                </section>
            </div>
            {/* id : racine des styles du formulaire (contact.scss), comme sur les accueils */}
            <section id="contact">
                <Contact audience="team" />
            </section>
            <Footer />
        </>
    );
}
