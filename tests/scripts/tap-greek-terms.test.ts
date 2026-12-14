// The owner's Greek terms for taps (D-074): «Φίλτρο», «Εντοιχισμένος μηχανισμός», «Πλακέτα», in the Greek of the tap
// records and of the four tap sidecars, never in the maker's English and never outside the taps.
import { describe, expect, it } from "vitest";
import { rewriteTapTerms, withOwnerTerms } from "../../scripts/tap-greek-terms.ts";

describe("withOwnerTerms", () => {
  it("writes the owner's three terms, with the built-in part's article", () => {
    expect(withOwnerTerms("Ενσωματωμένο αερατέρ")).toBe("Ενσωματωμένο φίλτρο");
    expect(withOwnerTerms("Μπαταρία νιπτήρα με μία λαβή, με αερατέρ και εύκαμπτες συνδέσεις.")).toBe("Μπαταρία νιπτήρα με μία λαβή, με φίλτρο και εύκαμπτες συνδέσεις.");
    expect(withOwnerTerms("Εντοιχιζόμενο τμήμα: 4400M111A")).toBe("Εντοιχισμένος μηχανισμός: 4400M111A");
    expect(withOwnerTerms("το εντοιχιζόμενο τμήμα παραγγέλνεται χωριστά")).toBe("ο εντοιχισμένος μηχανισμός παραγγέλνεται χωριστά");
    expect(withOwnerTerms("Οδηγίες συναρμολόγησης - Εντοιχιζόμενο τμήμα")).toBe("Οδηγίες συναρμολόγησης - Εντοιχισμένος μηχανισμός");
    expect(withOwnerTerms("Με πλάκα")).toBe("Με πλακέτα");
    expect(withOwnerTerms("μεταλλικές πλάκες")).toBe("μεταλλικές πλακέτες");
  });

  it("leaves other words alone: the mixer's adjective, the cartridge, the waste, the external piece, other words with πλακ", () => {
    for (const text of ["Εντοιχιζόμενη μπαταρία ντους", "Παραδοσιακό φυσίγγιο", "Χωρίς βαλβίδα εκκένωσης", "Εξωτερικό τμήμα: 5002E013B", "πλακάκια", "πλακέ", "Built-in piece: 4400M111A"]) {
      expect(withOwnerTerms(text)).toBe(text);
    }
  });
});

describe("the records", () => {
  it("already carry the owner's terms: the script would change nothing", () => {
    expect(rewriteTapTerms(undefined, true)).toEqual([]);
  });
});
