import { expect, test, type Page } from "@playwright/test";

async function signIn(page: Page) {
  await page.goto("/login");
  await page.getByLabel("E-mail", { exact: true }).fill("admin@formaku.test");
  await page.getByLabel("Hasło", { exact: true }).fill("Local-Test-Formaku-2026!");
  await page.getByRole("button", { name: "Otwórz swoją przestrzeń" }).click();
  await expect(page.getByRole("heading", { level: 1 })).toBeVisible();
}

const dialog = (page: Page) => page.getByRole("dialog", { name: "Szukaj w panelu" });

test("finds a record from the keyboard and saves it with the keyboard", async ({ page }, info) => {
  // Each browser project renames its own record, because the tests share one database.
  const name = "Keyboard " + info.project.name;
  await signIn(page);
  await page.keyboard.press("ControlOrMeta+k");
  const search = dialog(page).getByRole("combobox", { name: "Szukaj w panelu" });
  await expect(search).toBeFocused();
  await search.fill(name);
  await expect(dialog(page).getByRole("option", { name })).toHaveAttribute("aria-selected", "true");
  await search.press("Enter");

  await expect(dialog(page)).toHaveCount(0);
  await expect(page.getByRole("heading", { level: 1, name })).toBeVisible();
  const saved = page.waitForResponse((response) => response.request().method() === "POST" && response.url().endsWith("/records"));
  await page.getByLabel("Nazwa", { exact: true }).fill(name + " edited");
  await page.keyboard.press("ControlOrMeta+s");
  expect((await saved).ok()).toBe(true);
  await expect(page.getByRole("heading", { level: 1, name: name + " edited" })).toBeVisible();

  const restored = page.waitForResponse((response) => response.request().method() === "POST" && response.url().endsWith("/records"));
  await page.getByLabel("Nazwa", { exact: true }).fill(name);
  await page.keyboard.press("ControlOrMeta+s");
  expect((await restored).ok()).toBe(true);
});

test("opens a screen from the search and closes it with Escape", async ({ page }) => {
  await signIn(page);
  await page.getByRole("button", { name: "Szukaj w panelu" }).click();
  await dialog(page).getByRole("combobox").fill("Media");
  await dialog(page).getByRole("option", { name: "Media Biblioteka mediów" }).click();
  await expect(page.getByRole("heading", { level: 1, name: "Biblioteka mediów" })).toBeVisible();

  await page.keyboard.press("ControlOrMeta+k");
  await expect(dialog(page)).toBeVisible();
  await page.keyboard.press("Escape");
  await expect(dialog(page)).toHaveCount(0);
});

test("remembers the panel theme and leaves the public site alone", async ({ page }) => {
  await signIn(page);
  const html = page.locator("html");
  await expect(html).toHaveAttribute("data-theme", "light");
  await page.getByRole("button", { name: "Włącz ciemny motyw" }).click();
  await expect(html).toHaveAttribute("data-theme", "dark");
  await page.reload();
  await expect(html).toHaveAttribute("data-theme", "dark");
  await expect(page.getByRole("button", { name: "Włącz jasny motyw" })).toBeVisible();

  // Other tests change the theme of the site, so compare the page with what the server sent for it.
  const response = await page.goto("/login");
  const siteTheme = /<html[^>]*\sdata-theme="([^"]+)"/.exec(await response!.text())?.[1] ?? null;
  expect(await html.getAttribute("data-theme")).toBe(siteTheme);
});

test("keeps the menu behind a button on a phone", async ({ page }) => {
  await page.setViewportSize({ width: 390, height: 844 });
  await signIn(page);
  const media = page.getByRole("button", { name: "Media", exact: true });
  await expect(media).toBeHidden();
  await page.getByRole("button", { name: "Otwórz menu" }).click();
  await expect(page.getByRole("button", { name: "Zamknij menu" })).toBeFocused();
  await page.keyboard.press("Escape");
  await expect(media).toBeHidden();
  await page.getByRole("button", { name: "Otwórz menu" }).click();
  await media.click();
  await expect(page.getByRole("heading", { level: 1, name: "Biblioteka mediów" })).toBeVisible();
  await expect(media).toBeHidden();
  expect(await page.evaluate(() => document.documentElement.scrollWidth)).toBeLessThanOrEqual(390);
});

test("signs out from the panel", async ({ page }) => {
  await signIn(page);
  await page.getByRole("button", { name: "Wyloguj się" }).click();
  await page.waitForURL((url) => url.pathname === "/");
  await page.goto("/formaku");
  await expect(page).toHaveURL(/\/login$/);
});
