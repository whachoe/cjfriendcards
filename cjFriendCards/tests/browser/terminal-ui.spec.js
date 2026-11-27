import { test, expect } from '@playwright/test';

test('theme defaults to dark and persists across navigation and reload', async ({ page }) => {
    await page.goto('/');
    const toggle = page.getByRole('button', { name: 'Use light theme' });
    await expect(page.locator('html')).toHaveAttribute('data-theme', 'dark');
    await expect(toggle).toHaveAttribute('aria-pressed', 'false');
    await toggle.click();
    await expect(page.locator('html')).toHaveAttribute('data-theme', 'light');
    await expect(page.getByRole('button', { name: 'Use dark theme' })).toHaveAttribute('aria-pressed', 'true');
    await page.goto('/cards/create');
    await expect(page.locator('html')).toHaveAttribute('data-theme', 'light');
    await page.reload();
    await expect(page.locator('html')).toHaveAttribute('data-theme', 'light');
    await page.getByRole('button', { name: 'Use dark theme' }).click();
    await expect(page.locator('html')).toHaveAttribute('data-theme', 'dark');
});

test('card delete control is a small accessible X in the card top-right corner', async ({ page }) => {
    await page.goto('/cards');
    const card = page.locator('#grid-view .terminal-card').filter({ has: page.getByRole('heading', { name: 'Ada Lovelace' }) });
    const deleteButton = card.getByRole('button', { name: 'Delete Ada Lovelace' });
    await expect(deleteButton).toContainText('×');
    await expect(page.locator('#grid-view')).not.toContainText('[ delete ]');
    const cardBox = await card.boundingBox();
    const deleteBox = await deleteButton.boundingBox();
    expect(cardBox).not.toBeNull();
    expect(deleteBox).not.toBeNull();
    expect(deleteBox.width).toBeGreaterThanOrEqual(44);
    expect(deleteBox.height).toBeGreaterThanOrEqual(44);
    expect(deleteBox.x + deleteBox.width).toBeGreaterThan(cardBox.x + cardBox.width - 50);
    expect(deleteBox.y).toBeLessThan(cardBox.y + 45);
});

test('cardbox supports accessible view switching and narrow screens', async ({ page }) => {
    await page.setViewportSize({ width: 320, height: 800 });
    await page.goto('/cards');
    await expect(page.getByRole('link', { name: 'View Ada Lovelace' }).first()).toBeVisible();
    await page.getByRole('button', { name: 'List view' }).click();
    await expect(page.getByRole('button', { name: 'List view' })).toHaveAttribute('aria-pressed', 'true');
    await page.reload();
    await expect(page.getByRole('button', { name: 'List view' })).toHaveAttribute('aria-pressed', 'true');
    expect(await page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth)).toBe(true);
    await page.goto('/birthday-calendar');
    await expect(page.getByText('Ada Lovelace')).toBeVisible();
    expect(await page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth)).toBe(true);
});

test('create form preserves generated identifier and birthday submission', async ({ page }) => {
    await page.goto('/cards/create');
    await page.getByLabel('First Name *').fill('Jean');
    await page.getByLabel('Last Name *').fill('Example');
    await expect(page.getByLabel(/Unique Name/)).toHaveValue('jean-example');
    await page.getByLabel('Birthday (dd-mm-yyyy)').fill('25-12-1990');
    await page.getByRole('button', { name: 'Create Card' }).click();
    await expect(page.getByText('Card created successfully.')).toBeVisible();
    await expect(page.getByRole('heading', { name: 'Jean Example' })).toBeVisible();
});

test('relationship search and graph remain usable after theme change', async ({ page }) => {
    await page.goto('/cards');
    await page.getByRole('link', { name: 'View Ada Lovelace' }).first().click();
    const search = page.getByLabel('Card *');
    await search.fill('Grace');
    const result = page.getByRole('button', { name: /Grace Hopper/ });
    await expect(result).toBeVisible();
    await result.focus();
    await page.keyboard.press('Enter');
    await expect(search).toHaveValue('grace_hopper');
    await expect(page.locator('#related_card_id')).not.toHaveValue('');
    await page.goto('/relationship-graph');
    await expect(page.getByRole('region', { name: 'Cards in relationship graph' })).toContainText('Ada Lovelace');
    const graph = page.locator('#cy');
    const dark = await graph.evaluate((el) => getComputedStyle(el).backgroundColor);
    await page.getByRole('button', { name: 'Use light theme' }).click();
    expect(await graph.evaluate((el) => getComputedStyle(el).backgroundColor)).not.toBe(dark);
    const circle = page.getByRole('button', { name: 'Circle Layout' });
    await circle.click();
    await expect(circle).toHaveClass(/bg-primary-accent/);
    await page.getByRole('button', { name: 'Reset View' }).click();
});

test('relationship creation and edit dialog work with keyboard focus', async ({ page }) => {
    await page.goto('/cards');
    await page.getByRole('link', { name: 'View Ada Lovelace' }).first().click();
    await page.getByLabel('Card *').fill('Grace');
    await page.getByRole('button', { name: /Grace Hopper/ }).click();
    await page.locator('[data-relationship-form]').getByLabel('Relationship Type *').selectOption('friend');
    await page.getByRole('button', { name: 'Add Relationship' }).click();
    const edit = page.getByRole('button', { name: 'Edit relationship with Grace Hopper' });
    await expect(edit).toBeVisible();
    await edit.evaluate((button) => {
        const replacement = button.cloneNode(true);
        delete replacement.dataset.bound;
        button.replaceWith(replacement);
        document.dispatchEvent(new CustomEvent('htmx:afterSwap'));
    });
    await edit.click();
    await expect(page.getByRole('dialog', { name: 'Edit Relationship' })).toBeVisible();
    await expect(page.locator('#edit_relationship_type')).toBeFocused();
    await page.keyboard.press('Escape');
    await expect(edit).toBeFocused();
});

test('invalid or blocked storage defaults to dark and toggle remains usable', async ({ browser }) => {
    for (const blocked of [false, true]) {
        const context = await browser.newContext();
        const page = await context.newPage();
        await page.addInitScript((block) => {
            if (block) Object.defineProperty(window, 'localStorage', { get() { throw new Error('blocked'); } });
            else localStorage.setItem('cjfriendcards-theme', 'invalid');
        }, blocked);
        await page.goto('/');
        await expect(page.locator('html')).toHaveAttribute('data-theme', 'dark');
        await page.getByRole('button', { name: 'Use light theme' }).click();
        await expect(page.locator('html')).toHaveAttribute('data-theme', 'light');
        await context.close();
    }
});
