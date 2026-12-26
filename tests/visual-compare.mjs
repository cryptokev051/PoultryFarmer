import { chromium } from '@playwright/test';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath, pathToFileURL } from 'node:url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const repoRoot = path.resolve(__dirname, '..');
const prototypeRoot = path.join(repoRoot, 'design-references', 'phase-4');
const auditRoot = path.join(repoRoot, '.audit', 'visual-comparison');

const viewports = {
  desktop: { width: 1440, height: 1000 },
  tablet: { width: 768, height: 1024 },
  mobile: { width: 390, height: 844 },
};

const allPages = ['shop', 'single-product', 'cart', 'checkout', 'my-account'];

function parseArgs(argv) {
  const args = {};
  for (const arg of argv) {
    if (!arg.startsWith('--')) continue;
    const [key, value] = arg.slice(2).split('=', 2);
    args[key] = value === undefined ? true : value;
  }
  return args;
}

function parseList(value, allowed, fallback) {
  if (!value) return fallback;
  const values = String(value).split(',').map((item) => item.trim()).filter(Boolean);
  const invalid = values.filter((item) => !allowed.includes(item));
  if (invalid.length) {
    throw new Error(`Unsupported value(s): ${invalid.join(', ')}. Allowed: ${allowed.join(', ')}`);
  }
  return values;
}

function compactRect(rect) {
  if (!rect) return null;
  return {
    x: rect.x,
    y: rect.y,
    width: rect.width,
    height: rect.height,
    top: rect.top,
    right: rect.right,
    bottom: rect.bottom,
    left: rect.left,
  };
}

async function elementMetrics(page, selectors) {
  return page.evaluate((selectorMap) => {
    const output = {};
    for (const [name, selectorsForName] of Object.entries(selectorMap)) {
      const selectorList = Array.isArray(selectorsForName) ? selectorsForName : [selectorsForName];
      let element = null;
      let selector = null;
      for (const candidate of selectorList) {
        element = document.querySelector(candidate);
        if (element) {
          selector = candidate;
          break;
        }
      }
      if (!element) {
        output[name] = { status: 'missing', selector: null };
        continue;
      }
      const rect = element.getBoundingClientRect();
      const style = getComputedStyle(element);
      output[name] = {
        status: 'found',
        selector,
        rect: {
          x: rect.x,
          y: rect.y,
          width: rect.width,
          height: rect.height,
          top: rect.top,
          right: rect.right,
          bottom: rect.bottom,
          left: rect.left,
        },
        css: {
          display: style.display,
          position: style.position,
          width: style.width,
          height: style.height,
          margin: style.margin,
          padding: style.padding,
          gap: style.gap,
          backgroundColor: style.backgroundColor,
          border: style.border,
          borderRadius: style.borderRadius,
          color: style.color,
          fontSize: style.fontSize,
          lineHeight: style.lineHeight,
          textAlign: style.textAlign,
          gridTemplateColumns: style.gridTemplateColumns,
        },
      };
    }
    return output;
  }, selectors);
}

function getSelectors(pageName) {
  const common = {
    header: ['header', '.site-header', '.poultryfarmer-checkout-header'],
    footer: ['footer', '.site-footer', '.poultryfarmer-checkout-footer'],
    h1: ['h1', '.poultryfarmer-shop__title', '.product_title'],
  };

  const mappings = {
    shop: {
      ...common,
      main: ['main.poultryfarmer-shop', 'main', '.wrap'],
      catalog: ['.poultryfarmer-shop__catalog', 'main > .grid.catalog', 'ul.products'],
      productCard: ['ul.products li.product', 'main .card'],
      productButton: ['ul.products li.product .button', 'main .btn'],
      benefits: ['.poultryfarmer-shop__benefits', '.three.benefits'],
    },
    'single-product': {
      ...common,
      main: ['main.poultryfarmer-single-product', '.poultryfarmer-single-product', 'main', '.wrap'],
      gallery: ['.woocommerce-product-gallery', 'main .product > div:first-child', '.product > div:first-child'],
      summary: ['div.summary', 'main .product > div:nth-child(2)', '.product > div:nth-child(2)'],
      primaryButton: ['.poultryfarmer-buy-now', '.single_add_to_cart_button', 'main .btn'],
      productCard: ['div.product', '.product'],
    },
    cart: {
      ...common,
      main: ['main.poultryfarmer-cart-page', 'main', '.wrap'],
      cartColumns: ['.wc-block-cart', '.grid.two'],
      cartPanel: ['.wc-block-cart__main', '.wc-block-cart-items', '.grid.two > .card:first-child'],
      summaryPanel: ['.wc-block-cart__sidebar', '.grid.two > .card:last-child'],
      checkoutButton: ['.wc-block-cart__submit-button', '.wc-block-components-button', '.grid.two .btn'],
    },
    checkout: {
      ...common,
      main: ['main.poultryfarmer-checkout-page', 'main', '.wrap'],
      checkoutColumns: ['.wc-block-checkout', '.grid.two'],
      formPanel: ['.wc-block-checkout__main', '.grid.two > div:first-child'],
      summaryPanel: ['.wc-block-checkout__sidebar', '.grid.two > .card'],
      placeOrderButton: ['.wc-block-components-checkout-place-order-button', 'button'],
    },
    'my-account': {
      ...common,
      main: ['main.poultryfarmer-account-page', 'main', '.wrap'],
      accountColumns: ['.woocommerce', '.grid.account'],
      accountMenu: ['.woocommerce-MyAccount-navigation', '.menu'],
      dashboard: ['.woocommerce-MyAccount-content', '#dashboard'],
      dashboardCards: ['.poultryfarmer-account-dashboard__grid', '.dashboard'],
    },
  };

  return mappings[pageName];
}

async function waitForPage(page) {
  await page.waitForLoadState('domcontentloaded');
  await page.evaluate(() => document.fonts?.ready);
  await page.waitForTimeout(300);
  await page.evaluate(async () => {
    const images = [...document.images];
    await Promise.all(images.map((image) => {
      if (image.complete) return Promise.resolve();
      return new Promise((resolve) => {
        image.addEventListener('load', resolve, { once: true });
        image.addEventListener('error', resolve, { once: true });
      });
    }));
  });
  await page.waitForTimeout(300);
}

async function capturePage(page, outputPath) {
  await page.screenshot({ path: outputPath, fullPage: true, animations: 'disabled' });
}

async function discoverProductUrl(page, baseUrl) {
  await page.goto(`${baseUrl}/shop/`, { waitUntil: 'domcontentloaded' });
  await waitForPage(page);
  const candidates = await page.evaluate(() =>
    [...document.querySelectorAll('li.product a[href*="/product/"], .wc-block-grid__product a[href*="/product/"]')]
      .map((link) => ({
        href: link.href,
        text: (link.textContent || '').trim(),
      }))
  );
  const toolkit = candidates.find((item) => /toolkit|layers/i.test(item.text));
  return toolkit?.href || candidates[0]?.href || null;
}

async function prepareCart(page, baseUrl, productUrl) {
  if (productUrl) {
    await page.goto(productUrl, { waitUntil: 'domcontentloaded' });
    await waitForPage(page);
  } else {
    const discovered = await discoverProductUrl(page, baseUrl);
    if (!discovered) return { status: 'blocked', reason: 'No accessible product found in the Shop.' };
    await page.goto(discovered, { waitUntil: 'domcontentloaded' });
    await waitForPage(page);
  }

  const addButton = page.locator('button.single_add_to_cart_button, button[name="add-to-cart"], a.add_to_cart_button').first();
  if (await addButton.count()) {
    await addButton.click();
    await page.waitForTimeout(900);
  } else {
    return { status: 'blocked', reason: 'No accessible Add to Cart control found on the product page.' };
  }

  const cartResponse = await page.goto(`${baseUrl}/cart/`, { waitUntil: 'domcontentloaded' });
  await waitForPage(page);
  const empty = await page.locator('.wc-block-cart__empty-cart__title, .cart-empty').count();
  if (empty) return { status: 'blocked', reason: 'Temporary browser cart remained empty.' };
  return { status: 'ready', httpStatus: cartResponse?.status() || null };
}

async function prepareMyAccount(page, baseUrl, args) {
  await page.goto(`${baseUrl}/my-account/`, { waitUntil: 'domcontentloaded' });
  await waitForPage(page);
  const loginForm = await page.locator('form.woocommerce-form-login').count();
  if (!loginForm) return { status: 'ready' };
  if (!args.login) {
    return { status: 'blocked', reason: 'My Account is logged out. Run with --login and complete owner authentication interactively.' };
  }
  await page.waitForFunction(
    () => !document.querySelector('form.woocommerce-form-login'),
    null,
    { timeout: 300_000 }
  );
  await waitForPage(page);
  return { status: 'ready' };
}

async function collectMetrics(page, pageName) {
  const documentMetrics = await page.evaluate(() => ({
    actualViewportWidth: document.documentElement.clientWidth,
    actualViewportHeight: window.innerHeight,
    documentScrollWidth: document.documentElement.scrollWidth,
    horizontalOverflow: document.documentElement.scrollWidth > document.documentElement.clientWidth,
  }));

  const elements = await elementMetrics(page, getSelectors(pageName));
  const missingElements = Object.entries(elements)
    .filter(([, value]) => value.status === 'missing')
    .map(([name]) => name);

  return { ...documentMetrics, elements, missingElements };
}

async function runCapture(browser, pageName, viewportName, viewport, baseUrl, args) {
  const outputDir = path.join(auditRoot, pageName, viewportName);
  fs.mkdirSync(outputDir, { recursive: true });

  const prototypePath = path.join(prototypeRoot, `${pageName === 'single-product' ? 'single-product' : pageName}.html`);
  const actualUrlMap = {
    shop: `${baseUrl}/shop/`,
    'single-product': args['product-url'] || null,
    cart: `${baseUrl}/cart/`,
    checkout: `${baseUrl}/checkout/`,
    'my-account': `${baseUrl}/my-account/`,
  };

  const context = await browser.newContext({
    viewport,
    isMobile: viewportName === 'mobile',
    deviceScaleFactor: 1,
    locale: 'en-GB',
  });

  const consoleErrors = [];
  const failedRequests = [];
  const prototypePage = await context.newPage();
  prototypePage.on('console', (message) => {
    if (message.type() === 'error') consoleErrors.push({ page: 'prototype', text: message.text() });
  });
  prototypePage.on('requestfailed', (request) => {
    failedRequests.push({ page: 'prototype', url: request.url(), failure: request.failure()?.errorText || null });
  });

  let prototypeStatus = null;
  try {
    if (!fs.existsSync(prototypePath)) throw new Error(`Prototype missing: ${prototypePath}`);
    const response = await prototypePage.goto(pathToFileURL(prototypePath).href, { waitUntil: 'load' });
    prototypeStatus = response?.status() || 200;
    await waitForPage(prototypePage);
  } catch (error) {
    prototypeStatus = { error: error.message };
  }

  const prototypeMetrics = await collectMetrics(prototypePage, pageName);
  await capturePage(prototypePage, path.join(outputDir, 'prototype.png'));
  await prototypePage.close();

  let actualStatus = null;
  let actualMetrics = null;
  let blocked = null;
  const actualPage = await context.newPage();
  actualPage.on('console', (message) => {
    if (message.type() === 'error') consoleErrors.push({ page: 'actual', text: message.text() });
  });
  actualPage.on('pageerror', (error) => {
    consoleErrors.push({ page: 'actual', text: error.message });
  });
  actualPage.on('requestfailed', (request) => {
    failedRequests.push({ page: 'actual', url: request.url(), failure: request.failure()?.errorText || null });
  });

  try {
    let actualUrl = actualUrlMap[pageName];

    if (pageName === 'cart' || pageName === 'checkout') {
      const prepared = await prepareCart(actualPage, baseUrl, args['product-url'] || null);
      if (prepared.status === 'blocked') {
        blocked = prepared.reason;
      } else {
        actualUrl = pageName === 'cart' ? `${baseUrl}/cart/` : `${baseUrl}/checkout/`;
        actualStatus = prepared.httpStatus;
        if (pageName === 'checkout') {
          const checkoutResponse = await actualPage.goto(actualUrl, { waitUntil: 'domcontentloaded', timeout: 60_000 });
          actualStatus = checkoutResponse?.status() || actualStatus;
        }
      }
    } else if (pageName === 'my-account') {
      if (args.login) {
        const prepared = await prepareMyAccount(actualPage, baseUrl, args);
        if (prepared.status === 'blocked') blocked = prepared.reason;
      } else {
        await actualPage.goto(actualUrl, { waitUntil: 'domcontentloaded' });
        await waitForPage(actualPage);
        const loginForm = await actualPage.locator('form.woocommerce-form-login').count();
        if (loginForm) blocked = 'My Account dashboard requires login. Run with --login and authenticate interactively.';
      }
    } else if (pageName === 'single-product') {
      if (!actualUrl) {
        actualUrl = await discoverProductUrl(actualPage, baseUrl);
        if (!actualUrl) blocked = 'No accessible Layers Egg Farming Toolkit product URL was found.';
      }
    }

    if (!blocked) {
      if (!actualPage.url() || actualPage.url() === 'about:blank') {
        const response = await actualPage.goto(actualUrl, { waitUntil: 'domcontentloaded', timeout: 60_000 });
        actualStatus = response?.status() || null;
      } else if (pageName === 'shop' || pageName === 'single-product') {
        const response = await actualPage.goto(actualUrl, { waitUntil: 'domcontentloaded', timeout: 60_000 });
        actualStatus = response?.status() || null;
      } else if (pageName === 'my-account') {
        const response = await actualPage.goto(actualUrl, { waitUntil: 'domcontentloaded', timeout: 60_000 });
        actualStatus = response?.status() || null;
      }
      await waitForPage(actualPage);
      actualMetrics = await collectMetrics(actualPage, pageName);
      await capturePage(actualPage, path.join(outputDir, 'actual.png'));
    }
  } catch (error) {
    blocked = error.message;
  }

  await actualPage.close();
  await context.close();

  const metrics = {
    page: pageName,
    viewport: viewportName,
    requestedViewport: { width: viewport.width, height: viewport.height },
    prototype: {
      path: prototypePath,
      status: prototypeStatus,
      metrics: prototypeMetrics,
      screenshot: path.join(outputDir, 'prototype.png'),
    },
    actual: {
      url: actualUrlMap[pageName] || null,
      status: actualStatus,
      metrics: actualMetrics,
      screenshot: actualMetrics ? path.join(outputDir, 'actual.png') : null,
    },
    blocked,
    consoleErrors,
    failedRequests,
  };

  fs.writeFileSync(path.join(outputDir, 'metrics.json'), JSON.stringify(metrics, null, 2));
  return metrics;
}

async function main() {
  const args = parseArgs(process.argv.slice(2));
  const selectedPages = parseList(args.page, allPages, allPages);
  const selectedViewports = parseList(args.viewport, Object.keys(viewports), Object.keys(viewports));
  const baseUrl = String(args['base-url'] || 'http://poultryfarmer.local').replace(/\/$/, '');

  fs.mkdirSync(auditRoot, { recursive: true });

  const summary = {
    generatedAt: new Date().toISOString(),
    pagesTested: [],
    viewportsTested: [],
    successfulCaptures: [],
    missingElements: [],
    overflowFindings: [],
    browserErrors: [],
    blockedChecks: [],
    screenshotPaths: [],
  };

  const headed = Boolean(args.login || args.headed);
  const browser = await chromium.launch({ headless: !headed });

  try {
    for (const viewportName of selectedViewports) {
      summary.viewportsTested.push(viewportName);
      for (const pageName of selectedPages) {
        if (!summary.pagesTested.includes(pageName)) summary.pagesTested.push(pageName);
        const result = await runCapture(browser, pageName, viewportName, viewports[viewportName], baseUrl, args);

        if (result.prototype.metrics) {
          summary.successfulCaptures.push({
            page: pageName,
            viewport: viewportName,
            screenshot: result.prototype.screenshot,
            type: 'prototype',
          });
        }
        if (result.actual.metrics) {
          summary.successfulCaptures.push({
            page: pageName,
            viewport: viewportName,
            screenshot: result.actual.screenshot,
            type: 'actual',
          });
          summary.screenshotPaths.push(result.actual.screenshot);
        }
        summary.screenshotPaths.push(result.prototype.screenshot);

        for (const missing of result.prototype.metrics?.missingElements || []) {
          summary.missingElements.push({ page: pageName, viewport: viewportName, target: 'prototype', element: missing });
        }
        for (const missing of result.actual.metrics?.missingElements || []) {
          summary.missingElements.push({ page: pageName, viewport: viewportName, target: 'actual', element: missing });
        }

        for (const target of ['prototype', 'actual']) {
          const data = result[target].metrics;
          if (data?.horizontalOverflow) {
            summary.overflowFindings.push({
              page: pageName,
              viewport: viewportName,
              target,
              scrollWidth: data.documentScrollWidth,
              clientWidth: data.actualViewportWidth,
            });
          }
        }

        if (result.consoleErrors.length) summary.browserErrors.push(...result.consoleErrors);
        if (result.blocked) {
          summary.blockedChecks.push({ page: pageName, viewport: viewportName, reason: result.blocked });
        }
      }
    }
  } finally {
    await browser.close();
  }

  fs.writeFileSync(path.join(auditRoot, 'summary.json'), JSON.stringify(summary, null, 2));
  console.log(JSON.stringify(summary, null, 2));
}

main().catch((error) => {
  console.error(error.message);
  process.exit(1);
});
