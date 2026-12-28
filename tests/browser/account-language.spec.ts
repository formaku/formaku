import { expect, test } from "@playwright/test";

test("the sign-in page and the panel share one language", async ({ page }) => {
  await page.goto("/login");
  await expect(page.getByRole("heading", { level: 1, name: "Zaloguj się" })).toBeVisible();
  await page.getByRole("link", { name: "English" }).click();

  await expect(page.locator("html")).toHaveAttribute("lang", "en");
  await expect(page.getByRole("heading", { level: 1, name: "Sign in" })).toBeVisible();
  await page.getByRole("link", { name: "I forgot my password" }).click();
  await expect(page.getByRole("heading", { level: 1, name: "Set a new password" })).toBeVisible();
  await page.getByRole("link", { name: "Back to sign-in" }).click();

  await page.getByLabel("Email", { exact: true }).fill("admin@formaku.test");
  await page.getByLabel("Password", { exact: true }).fill("Local-Test-Formaku-2026!");
  await page.getByRole("button", { name: "Open your workspace" }).click();
  await expect(page.getByRole("heading", { level: 1, name: "Your workspace." })).toBeVisible();

  await page.getByRole("combobox", { name: "Panel language" }).selectOption("pl");
  await expect(page.getByRole("heading", { level: 1, name: "Twój warsztat." })).toBeVisible();
  await page.getByRole("button", { name: "Wyloguj się" }).click();
  await page.waitForURL((url) => !url.pathname.startsWith("/formaku"));
  await page.goto("/login");
  await expect(page.getByRole("heading", { level: 1, name: "Zaloguj się" })).toBeVisible();
});

test("a panel language chosen before the update is kept", async ({ page }) => {
  await page.goto("/login");
  await page.evaluate(() => localStorage.setItem("formaku.admin.locale", "en"));
  await page.getByLabel("E-mail", { exact: true }).fill("admin@formaku.test");
  await page.getByLabel("Hasło", { exact: true }).fill("Local-Test-Formaku-2026!");
  await page.getByRole("button", { name: "Otwórz swoją przestrzeń" }).click();
  await expect(page.getByRole("heading", { level: 1, name: "Your workspace." })).toBeVisible();
  await page.goto("/login");
  await expect(page.getByRole("heading", { level: 1, name: "Sign in" })).toBeVisible();
});
