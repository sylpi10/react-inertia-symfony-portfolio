import { Link } from "@inertiajs/react";
import Footer from "../components/sections/Footer";
import Contact from "../components/sections/contact/Contact";

export type FaqQuestion = {
    question: string;
    answer: string;
    link?: { href: string; label: string };
};

export type FaqSection = {
    // ancre du thème, cible des liens d'autres pages
    id: string;
    title: string;
    questions: FaqQuestion[];
};

// page FAQ : questions et réponses venues du serveur (src/Service/FaqContent.php),
// aussi reprises en données structurées FAQPage ; mise en page de la page locale (_local.scss)
export default function Faq({ faq }: { faq: FaqSection[] }) {
    return (
        <>
            <div className="section-container local-container">
                <h1 className="section-title">Questions fréquentes</h1>
                <p className="local-intro">
                    Vous cherchez quelqu’un pour créer votre site, ou votre
                    projet est bloqué ? Voici les questions que l’on me pose le
                    plus souvent. La vôtre n’y est pas ? Posez-la avec le
                    formulaire en bas de page.
                </p>

                {faq.map((section) => (
                    <section
                        key={section.id}
                        id={section.id}
                        className="qa-wrapper local-faq"
                    >
                        <h2>{section.title}</h2>
                        {section.questions.map((item) => (
                            <div key={item.question}>
                                <h3>{item.question}</h3>
                                <p>{item.answer}</p>
                                {item.link && (
                                    <p>
                                        <FaqLink {...item.link} />
                                    </p>
                                )}
                            </div>
                        ))}
                    </section>
                ))}

                <section className="local-cta">
                    <p>
                        Un projet à lancer ou à débloquer ? Le devis est gratuit
                        et sans engagement.
                    </p>
                    <div className="local-actions">
                        <a href="#contact" className="local-button">
                            Demander un devis
                        </a>
                        <Link
                            href="/creation-site-web#projects"
                            className="local-button secondary"
                        >
                            Voir les réalisations
                        </Link>
                    </div>
                </section>
            </div>
            {/* id : racine des styles du formulaire (contact.scss), comme sur les accueils */}
            <section id="contact">
                <Contact audience="client" />
            </section>
            <Footer />
        </>
    );
}

// ancre de la page : simple lien ; autre page du site : navigation Inertia
function FaqLink({ href, label }: { href: string; label: string }) {
    return href.startsWith("#") ? (
        <a href={href}>{label}</a>
    ) : (
        <Link href={href}>{label}</Link>
    );
}
