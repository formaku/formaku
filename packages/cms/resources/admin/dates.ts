import { locale } from "./locale";

const steps: [Intl.RelativeTimeFormatUnit, number][] = [
  ["day", 86400], ["hour", 3600], ["minute", 60],
];

export function formatDateTime(value: string): string {
  return new Date(value).toLocaleString(locale.value, { dateStyle: "medium", timeStyle: "short" });
}

/** "5 minutes ago" for the last week, and the date for anything older. */
export function formatRelative(value: string): string {
  const seconds = Math.round((new Date(value).getTime() - Date.now()) / 1000);
  const distance = Math.abs(seconds);
  if (distance >= 7 * 86400) return new Date(value).toLocaleDateString(locale.value, { dateStyle: "medium" });

  const format = new Intl.RelativeTimeFormat(locale.value, { numeric: "auto" });
  const [unit, size] = steps.find(([, step]) => distance >= step) ?? ["second", 1];
  return unit === "second" ? format.format(0, "second") : format.format(Math.round(seconds / size), unit);
}
