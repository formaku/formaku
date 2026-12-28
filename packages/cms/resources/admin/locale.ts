import { ref, watchEffect } from "vue";
import { messages } from "./messages.en";

// Services/AccountLanguage.php uses the same cookie, so the sign-in page and the panel share one language.
const cookieName = "formaku_locale";
// Releases up to alpha.85 kept the choice only here.
const storageKey = "formaku.admin.locale";

function initialLocale(): "pl" | "en" {
  const chosen = document.cookie.split("; ").find((cookie) => cookie.startsWith(`${cookieName}=`));
  if (chosen) return chosen.endsWith("=en") ? "en" : "pl";
  try {
    return localStorage.getItem(storageKey) === "en" ? "en" : "pl";
  } catch {
    return "pl";
  }
}

export const locale = ref(initialLocale());

export function t(key: string, ...values: (string | number)[]): string {
  const normalized = key.replace(/\s+/g, " ").trim();
  const message = locale.value === "en" && Object.hasOwn(messages, normalized)
    ? messages[normalized]
    : normalized;

  return message.replace(/\{(\d+)\}/g, (match, index) =>
    values[Number(index)]?.toString() ?? match,
  );
}

export function syncLocale(): void {
  watchEffect(() => {
    document.documentElement.lang = locale.value;
    document.title = `Formaku — ${t("Twój warsztat")}`;
    const secure = location.protocol === "https:" ? "; secure" : "";
    document.cookie = `${cookieName}=${locale.value}; path=/; max-age=31536000; samesite=lax${secure}`;
  });
}
