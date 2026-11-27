import { defineConfig } from '@playwright/test';
import path from 'node:path';
import os from 'node:os';
import { randomUUID } from 'node:crypto';

// A fresh database is created and seeded solely for this browser test run.
process.env.CJFRIENDCARDS_BROWSER_DB ||= path.join(os.tmpdir(), `cjfriendcards-browser-${randomUUID()}.sqlite`);
process.env.CJFRIENDCARDS_BROWSER_OWNER ||= randomUUID();

export default defineConfig({
    testDir: './tests/browser',
    globalSetup: './tests/browser/setup.js',
    globalTeardown: './tests/browser/teardown.js',
    use: { baseURL: 'http://127.0.0.1:8137', headless: true },
    reporter: 'line',
    webServer: {
        command: 'php artisan serve --host=127.0.0.1 --port=8137',
        url: 'http://127.0.0.1:8137',
        reuseExistingServer: false,
        env: { APP_ENV: 'testing', APP_KEY: 'base64:MDEyMzQ1Njc4OTAxMjM0NTY3ODkwMTIzNDU2Nzg5MDE=', DB_CONNECTION: 'sqlite', DB_DATABASE: process.env.CJFRIENDCARDS_BROWSER_DB, SESSION_DRIVER: 'file', CACHE_STORE: 'array' },
    },
});
