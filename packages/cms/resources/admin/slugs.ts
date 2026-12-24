/** Lowercase ASCII words joined with the separator. Letters such as "ł" have no Unicode decomposition. */
function words(text: string, separator: string): string {
  return text.toLowerCase().replaceAll("ł", "l").normalize("NFD").replace(/[\u0300-\u036f]/g, "")
    .replace(/[^a-z0-9]+/g, separator).split(separator).filter(Boolean).join(separator);
}

export function pageSlug(title: string): string {
  return words(title, "-").slice(0, 100).replace(/-$/, "");
}

/** A key for a collection or a field. Both have to start with a letter. */
export function definitionKey(name: string): string {
  return words(name, "_").replace(/^[0-9_]+/, "").slice(0, 48).replace(/_$/, "");
}
