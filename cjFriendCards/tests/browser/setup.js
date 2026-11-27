import { writeFileSync } from 'node:fs';
import { execFileSync } from 'node:child_process';

export default function setup() {
    const database = process.env.CJFRIENDCARDS_BROWSER_DB;
    if (!database) throw new Error('Missing isolated browser test database path');
    writeFileSync(database, '', { flag: 'wx' });
    writeFileSync(`${database}.owner`, process.env.CJFRIENDCARDS_BROWSER_OWNER, { flag: 'wx' });
    const env = { ...process.env, APP_ENV: 'testing', APP_KEY: 'base64:MDEyMzQ1Njc4OTAxMjM0NTY3ODkwMTIzNDU2Nzg5MDE=', DB_CONNECTION: 'sqlite', DB_DATABASE: database, SESSION_DRIVER: 'file', CACHE_STORE: 'array' };
    execFileSync('php', ['artisan', 'migrate', '--force'], { env, stdio: 'pipe' });
    const seed = `$db = new PDO('sqlite:'.getenv('DB_DATABASE')); $db->exec("INSERT INTO cards (unique_name,first_name,last_name,birthday,created_at,updated_at) VALUES ('ada_lovelace','Ada','Lovelace','1990-12-10',CURRENT_TIMESTAMP,CURRENT_TIMESTAMP), ('grace_hopper','Grace','Hopper','1990-01-01',CURRENT_TIMESTAMP,CURRENT_TIMESTAMP)");`;
    execFileSync('php', ['-r', seed], { env, stdio: 'pipe' });
}
