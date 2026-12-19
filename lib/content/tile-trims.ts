// Look only at maker classifications, item names and named size rows. A small
// format, a narrow strip or a rustic edge can be a regular tile or a decor.
const TRIM = [
  /(?:^| )(?:gradon[ei]|gradin[oi]|battiscopa|zoccolin[oi]|elemento (?:ad? )?(?:elle|l)|bordo piscina|pezzo speciale|pezzi speciali)(?: |$)/u,
  /(?:^| )(?:rodapies?|peldanos?|piezas? especial(?:es)?|zocalos?)(?: |$)/u,
  /(?:^| )(?:skirtings?|baseboards?|steps?|stairs?|treads?|risers?|nosings?|bull ?noses?|trims?|coping|edging|special pieces?)(?: |$)/u,
  /(?:^| )(?:rounded edge|edge (?:corner|piece|profile|strip)|corner (?:piece|profile)|l (?:shaped )?element)(?: |$)/u,
  /(?:^| )(?:σοβατεπι|σκαλοπατ(?:ι|ια)|ειδικ[οα] τεμαχι[οα]|γωνιακ[οα] τεμαχι[οα]|τελειωμα(?:τα)?)(?: |$)/u,
  /^(?:edge(?: xl)?|special|corner|profile|angolo)$/u,
];

/** Case, accents and punctuation vary between suppliers and language editions. */
export function isTileTrim(...labels: unknown[]): boolean {
  return labels.some((label) => {
    if (typeof label !== "string") return false;
    const words = label.normalize("NFD").replace(/\p{M}/gu, "").toLowerCase().replace(/[^\p{L}]+/gu, " ").trim();
    return TRIM.some((pattern) => pattern.test(words));
  });
}
