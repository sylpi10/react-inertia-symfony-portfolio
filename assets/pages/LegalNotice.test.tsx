// @vitest-environment jsdom
import { cleanup, render, screen } from "@testing-library/react";
import { afterEach, describe, expect, it, vi } from "vitest";
import LegalNotice from "./LegalNotice";

// pas de serveur en test : seule l'adresse email affichée est lue dans les props
vi.mock("@inertiajs/react", async (importOriginal) => ({
    ...(await importOriginal<typeof import("@inertiajs/react")>()),
    usePage: () => ({ props: { publicEmail: "contact@example.com" } }),
}));

afterEach(cleanup);

describe("LegalNotice", () => {
    it("contient le lien de retour vers l'annuaire Je suis numérique, suivi", () => {
        render(<LegalNotice />);

        const link = screen.getByRole("link", { name: "Je suis numérique" });
        expect(link.getAttribute("href")).toBe(
            "https://www.jesuisnumerique.fr",
        );
        // l'annuaire attend un lien suivi : pas de nofollow
        expect(link.getAttribute("rel")).not.toContain("nofollow");
    });
});
