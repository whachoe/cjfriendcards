import { existsSync, readFileSync, unlinkSync } from 'node:fs';

export default function teardown() {
    const database = process.env.CJFRIENDCARDS_BROWSER_DB;
    const owner = process.env.CJFRIENDCARDS_BROWSER_OWNER;
    const marker = `${database}.owner`;
    if (!database || !owner || !existsSync(marker) || readFileSync(marker, 'utf8') !== owner) return;
    if (existsSync(database)) unlinkSync(database);
    unlinkSync(marker);
}
