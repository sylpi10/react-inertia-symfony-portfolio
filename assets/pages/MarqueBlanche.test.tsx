// @vitest-environment jsdom
import { afterEach, describe, expect, it, vi } from "vitest";
import { cleanup, render, screen } from "@testing-library/react";

// Contact et Footer ont leurs propres tests et lisent les props Inertia : remplacés ici
vi.mock("../components/sections/contact/Contact", () => ({
    default: () => null,
}));
vi.mock("../components/sections/Footer", () => ({ default: () => null }));

import MarqueBlanche from "./MarqueBlanche";

afterEach(cleanup);

describe("MarqueBlanche", () => {
    it("vise les requêtes « marque blanche » et « sous-traitance » dans le h1", () => {
        render(<MarqueBlanche />);

        expect(screen.getByRole("heading", { level: 1 }).textContent).toBe(
            "Développeur en marque blanche et sous-traitance pour agences web",
        );
    });

    it("renvoie vers les pages projet de l'accueil (public équipe)", () => {
        render(<MarqueBlanche />);

        expect(
            screen
                .getByRole("link", { name: "Ludilabel" })
                .getAttribute("href"),
        ).toBe("/projets/ludilabel");
        expect(
            screen
                .getByRole("link", { name: "Labelmaker" })
                .getAttribute("href"),
        ).toBe("/projets/labelmaker");
    });

    it("cite Directicimes, Ava et Utopix en références", () => {
        render(<MarqueBlanche />);

        for (const [name, slug] of [
            ["Directicimes", "directicimes"],
            ["Ava", "ava"],
            ["Utopix", "utopix"],
        ]) {
            expect(
                screen.getByRole("link", { name }).getAttribute("href"),
            ).toBe(`/projets/${slug}`);
        }
    });

    it("renvoie vers les avis du site et le profil Malt", () => {
        render(<MarqueBlanche />);

        expect(
            screen
                .getByRole("link", { name: "mon profil Malt" })
                .getAttribute("href"),
        ).toBe("https://www.malt.fr/profile/sylvainpillet1");
        // avis publiés sur le site : section Avis de l'accueil
        expect(
            screen
                .getByRole("link", { name: "leurs avis" })
                .getAttribute("href"),
        ).toBe("/#avis");
    });
});
