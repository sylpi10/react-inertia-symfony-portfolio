// @vitest-environment jsdom
import { afterEach, describe, expect, it, vi } from "vitest";
import { cleanup, render, screen } from "@testing-library/react";

// Contact et Footer ont leurs propres tests et lisent les props Inertia : remplacés ici
vi.mock("../components/sections/contact/Contact", () => ({
    default: () => null,
}));
vi.mock("../components/sections/Footer", () => ({ default: () => null }));

import Faq, { FaqSection } from "./Faq";

afterEach(cleanup);

const faq: FaqSection[] = [
    {
        id: "projet-bloque",
        title: "Votre projet est bloqué",
        questions: [
            {
                question: "J’ai commencé mon site avec une IA ?",
                answer: "Oui, je peux le reprendre.",
                link: { href: "#contact", label: "Décrire mon projet" },
            },
            { question: "Le devis est-il payant ?", answer: "Non." },
        ],
    },
];

describe("Faq", () => {
    it("affiche chaque thème en h2 et chaque question en h3 avec sa réponse", () => {
        render(<Faq faq={faq} />);

        expect(
            screen.getByRole("heading", {
                level: 2,
                name: "Votre projet est bloqué",
            }),
        ).toBeTruthy();
        expect(screen.getAllByRole("heading", { level: 3 })).toHaveLength(2);
        expect(screen.getByText("Oui, je peux le reprendre.")).toBeTruthy();
    });

    it("affiche le lien d'une réponse quand il y en a un", () => {
        render(<Faq faq={faq} />);

        expect(
            screen
                .getByRole("link", { name: "Décrire mon projet" })
                .getAttribute("href"),
        ).toBe("#contact");
    });

    it("donne à chaque thème son ancre, cible des liens d'autres pages", () => {
        const { container } = render(<Faq faq={faq} />);

        expect(
            container.querySelector("section#projet-bloque h2")?.textContent,
        ).toBe("Votre projet est bloqué");
    });
});
