import { expect, test } from "@hipanel-core/fixtures";

const client = "hipanel_test_user";

test(
  "Monthly hardware document is offered as changes report @hipanel-module-finance @manager",
  async ({ page }) => {
    await page.goto(`/client/client/index?ClientSearch[login_ilike]=${client}`);
    await page.getByRole("link", { name: client, exact: true }).first().click();

    await page.getByRole("button", { name: /Generate$/ }).first().click();

    const documentTypes = page.locator("#gen-doc-type option");
    await expect(documentTypes.filter({ hasText: "Monthly hardware changes report" })).toHaveCount(1);
    await expect(documentTypes.filter({ hasText: "Monthly hardware RMA report" })).toHaveCount(0);

    await page.getByRole("button", { name: "Cancel" }).click();
  },
);
