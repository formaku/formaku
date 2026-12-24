import { ref } from "vue";

type Theme = "light" | "dark";
// admin.blade.php reads the same key before the first paint, so a dark panel does not flash light.
const storageKey = "formaku.admin.theme";

export const theme = ref<Theme>(document.documentElement.dataset.theme === "dark" ? "dark" : "light");

export function toggleTheme(): void {
  theme.value = theme.value === "dark" ? "light" : "dark";
  document.documentElement.dataset.theme = theme.value;
  try {
    localStorage.setItem(storageKey, theme.value);
  } catch {
    // The switch still works for this visit when browser storage is unavailable.
  }
}
