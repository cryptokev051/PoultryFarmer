import { test, expect } from '@playwright/test';

const routes = [
  ['homepage', '/'],
  ['farming-hub', '/farming/'],
  ['kienyeji-hub', '/farming/kienyeji/'],
  ['guide-archive', '/guides/'],
];

test('Local WordPress smoke and responsive route readiness', async ({ page }, testInfo) => {
  for (const [name, route] of routes) {
    const response = await page.goto(route, { waitUntil: 'domcontentloaded' });
    const status = response?.status() ?? 0;
    if (status !== 200) {
      testInfo.annotations.push({ type: 'not-ready', description: `${name}: ${route} returned ${status}; starter content is not installed.` });
      continue;
    }
    await expect(page.locator('body')).toBeVisible();
    await page.screenshot({ path: `artifacts/local/${testInfo.project.name}-${name}.png`, fullPage: true });
    const diagnostics = await page.evaluate(() => ({
      h1Count: document.querySelectorAll('h1').length,
      overflow: document.documentElement.scrollWidth - document.documentElement.clientWidth,
      missingImages: [...document.images].filter((image) => !image.complete || image.naturalWidth === 0).length,
    }));
    expect(diagnostics.overflow).toBeLessThanOrEqual(1);
    expect(diagnostics.missingImages).toBe(0);
  }
});

test('Local WordPress login and admin entry are reachable', async ({ page }) => {
  const response = await page.goto('/wp-login.php', { waitUntil: 'domcontentloaded' });
  expect(response?.status()).toBe(200);
  await expect(page.locator('#loginform')).toBeVisible();
  const adminResponse = await page.goto('/wp-admin/', { waitUntil: 'domcontentloaded' });
  expect([200, 302]).toContain(adminResponse?.status());
  expect(page.url()).toContain('wp-');
});

test('empty-cart toolkit links open products without adding to cart', async ({ page }) => {
  await page.goto('/cart/', { waitUntil: 'networkidle' });
  const cartItems = () => page.evaluate(async () => {
    const response = await fetch('/wp-json/wc/store/v1/cart');
    if (!response.ok) throw new Error(`Cart request failed: ${response.status}`);
    return (await response.json()).items;
  });
  const before = await cartItems();
  expect(before).toHaveLength(0);

  const cards = page.locator('.wp-block-woocommerce-empty-cart-block .wc-block-grid__product');
  expect(await cards.count()).toBeGreaterThan(0);
  for (const card of await cards.all()) {
    const productLink = card.locator('.wc-block-grid__product-link');
    const action = card.locator('.wc-block-grid__product-add-to-cart a');
    await expect(action).toHaveAttribute('href', await productLink.getAttribute('href'));
    await expect(action).not.toHaveClass(/(?:^|\s)(?:ajax_add_to_cart|add_to_cart_button)(?:\s|$)/);
    await expect(action).toHaveAccessibleName(/^View toolkit:/);
  }

  const action = cards.first().locator('.wc-block-grid__product-add-to-cart a');
  const destination = await action.getAttribute('href');
  await action.click();
  await expect(page).toHaveURL(destination);
  expect(await cartItems()).toEqual(before);
});
