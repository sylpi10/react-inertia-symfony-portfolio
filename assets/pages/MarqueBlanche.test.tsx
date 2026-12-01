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
    it("vise la requête « développeur en marque blanche » dans le h1", () => {
        render(<MarqueBlanche />);

        expect(screen.getByRole("heading", { level: 1 }).textContent).toBe(
            "Développeur en marque blanche pour agences web",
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
});
