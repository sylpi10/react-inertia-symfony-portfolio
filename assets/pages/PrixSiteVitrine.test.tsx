// @vitest-environment jsdom
import { afterEach, describe, expect, it, vi } from "vitest";
import { cleanup, render, screen } from "@testing-library/react";

// Contact et Footer ont leurs propres tests et lisent les props Inertia : remplacés ici
vi.mock("../components/sections/contact/Contact", () => ({
    default: () => null,
}));
vi.mock("../components/sections/Footer", () => ({ default: () => null }));

import PrixSiteVitrine from "./PrixSiteVitrine";

afterEach(cleanup);

describe("PrixSiteVitrine", () => {
    it("affiche l'année reçue du serveur dans le h1", () => {
        render(<PrixSiteVitrine year={2027} />);

        expect(screen.getByRole("heading", { level: 1 }).textContent).toBe(
            "Prix d’un site vitrine en 2027",
        );
    });

    it("affiche les tarifs de la section Tarifs", () => {
        render(<PrixSiteVitrine year={2026} />);

        expect(screen.getByText("à partir de 1 200 €")).toBeTruthy();
        expect(screen.getByText("à partir de 2 200 €")).toBeTruthy();
    });

    it("renvoie vers la page FAQ et son thème « projet bloqué »", () => {
        render(<PrixSiteVitrine year={2026} />);

        expect(
            screen
                .getByRole("link", { name: "Toutes les questions fréquentes" })
                .getAttribute("href"),
        ).toBe("/creation-site-web/questions-frequentes");
        expect(
            screen
                .getByRole("link", {
                    name: "les réponses quand votre projet est bloqué",
                })
                .getAttribute("href"),
        ).toBe("/creation-site-web/questions-frequentes#projet-bloque");
    });
});
