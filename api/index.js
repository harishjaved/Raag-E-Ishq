const http = require('http');
const net = require('net');
const path = require('path');
const fs = require('fs');
const { spawn } = require('child_process');

const ROOT = path.resolve(__dirname, '..');
const RUNTIME_PHP_DIR = path.join(ROOT, 'runtime-php', 'php');
const RUNTIME_LIB_DIR = path.join(ROOT, 'runtime-php', 'lib');
const PHP_BIN = path.join(RUNTIME_PHP_DIR, 'php');
const PHP_MODULES_DIR = path.join(RUNTIME_PHP_DIR, 'modules');
const SRC_PHP_INI = path.join(RUNTIME_PHP_DIR, 'php.ini');
const TMP_PHP_INI = '/tmp/php.ini';
const PHP_PORT = 3099;

let phpProcess = null;
let phpServerReadyPromise = null;

function prepareTmpEnvironment() {
    const tmpDirs = [
        '/tmp/storage/framework/views',
        '/tmp/storage/framework/sessions',
        '/tmp/storage/framework/cache',
        '/tmp/storage/logs',
        '/tmp/bootstrap/cache',
    ];
    for (const dir of tmpDirs) {
        if (!fs.existsSync(dir)) {
            fs.mkdirSync(dir, { recursive: true });
        }
    }

    if (fs.existsSync(SRC_PHP_INI)) {
        let ini = fs.readFileSync(SRC_PHP_INI, 'utf8');
        ini = ini.replace(/extension_dir\s*=.*/g, `extension_dir=${PHP_MODULES_DIR}`);
        if (!ini.includes('variables_order')) {
            ini += '\nvariables_order="EGPCS"\n';
        }
        fs.writeFileSync(TMP_PHP_INI, ini, 'utf8');
    }

    try {
        if (fs.existsSync(PHP_BIN)) {
            fs.chmodSync(PHP_BIN, 0o755);
        }
    } catch (_) {}
}

function waitForPort(port, attemptsRemaining = 250) {
    return new Promise((resolve, reject) => {
        const tryConnect = (left) => {
            const socket = net.connect(port, '127.0.0.1');
            socket.once('connect', () => {
                socket.destroy();
                resolve();
            });
            socket.once('error', (err) => {
                socket.destroy();
                if (left <= 0) {
                    return reject(err);
                }
                setTimeout(() => tryConnect(left - 1), 15);
            });
        };
        tryConnect(attemptsRemaining);
    });
}

function ensurePhpServer() {
    if (phpProcess && !phpProcess.killed && phpServerReadyPromise) {
        return phpServerReadyPromise;
    }

    prepareTmpEnvironment();

    phpServerReadyPromise = new Promise((resolve, reject) => {
        const routerPath = path.join(ROOT, 'bootstrap', 'vercel-entry.php');
        const docrootPath = path.join(ROOT, 'bootstrap');
        const iniToUse = fs.existsSync(TMP_PHP_INI) ? TMP_PHP_INI : SRC_PHP_INI;
        const ldPath = `${RUNTIME_LIB_DIR}:${PHP_MODULES_DIR}:/usr/lib64:/lib64:${process.env.LD_LIBRARY_PATH || ''}`;

        const args = [
            '-c',
            iniToUse,
            '-d',
            `extension_dir=${PHP_MODULES_DIR}`,
            '-d',
            'display_startup_errors=1',
            '-S',
            `127.0.0.1:${PHP_PORT}`,
            '-t',
            docrootPath,
            routerPath,
        ];

        const child = spawn(PHP_BIN, args, {
            cwd: RUNTIME_PHP_DIR,
            stdio: ['pipe', 'pipe', 'pipe'],
            env: {
                ...process.env,
                PATH: `${RUNTIME_PHP_DIR}:${process.env.PATH || ''}`,
                LD_LIBRARY_PATH: ldPath,
            },
        });

        phpProcess = child;

        child.stdout.on('data', (chunk) => {
            const msg = chunk.toString().trim();
            if (msg) console.log('[PHP STDOUT]', msg);
        });

        child.stderr.on('data', (chunk) => {
            const msg = chunk.toString().trim();
            if (msg && !msg.includes('Accepted') && !msg.includes('Closing')) {
                console.error('[PHP]', msg);
            }
        });

        child.on('exit', (code, signal) => {
            console.error(`[PHP] Built-in server exited (code=${code}, signal=${signal})`);
            phpProcess = null;
            phpServerReadyPromise = null;
        });

        child.on('error', (err) => {
            console.error('[PHP] Failed to spawn PHP server:', err);
            phpProcess = null;
            phpServerReadyPromise = null;
            reject(err);
        });

        waitForPort(PHP_PORT)
            .then(resolve)
            .catch((err) => {
                phpProcess = null;
                phpServerReadyPromise = null;
                reject(err);
            });
    });

    return phpServerReadyPromise;
}

async function readRawBody(req) {
    if (req.method === 'GET' || req.method === 'HEAD') {
        return null;
    }
    if (!req.readableEnded) {
        const chunks = [];
        for await (const chunk of req) {
            chunks.push(Buffer.isBuffer(chunk) ? chunk : Buffer.from(chunk));
        }
        return chunks.length ? Buffer.concat(chunks) : null;
    }
    if (req.rawBody) {
        return Buffer.isBuffer(req.rawBody) ? req.rawBody : Buffer.from(req.rawBody);
    }
    if (req.body !== undefined && req.body !== null) {
        if (Buffer.isBuffer(req.body)) return req.body;
        if (typeof req.body === 'string') return Buffer.from(req.body);
        return Buffer.from(JSON.stringify(req.body));
    }
    return null;
}

module.exports = async (req, res) => {
    try {
        await ensurePhpServer();

        const bodyBuffer = await readRawBody(req);
        const forwardHeaders = { ...req.headers };
        delete forwardHeaders.connection;
        delete forwardHeaders['keep-alive'];
        delete forwardHeaders['transfer-encoding'];

        if (bodyBuffer && bodyBuffer.length > 0) {
            forwardHeaders['content-length'] = String(bodyBuffer.length);
        } else {
            delete forwardHeaders['content-length'];
        }

        if (!forwardHeaders['x-forwarded-proto']) {
            forwardHeaders['x-forwarded-proto'] = 'https';
        }

        await new Promise((resolve, reject) => {
            const proxyReq = http.request(
                {
                    hostname: '127.0.0.1',
                    port: PHP_PORT,
                    path: req.url || '/',
                    method: req.method || 'GET',
                    headers: forwardHeaders,
                },
                (proxyRes) => {
                    const outChunks = [];
                    proxyRes.on('data', (chunk) => outChunks.push(chunk));
                    proxyRes.on('end', () => {
                        const outHeaders = { ...proxyRes.headers };
                        delete outHeaders.connection;
                        delete outHeaders['transfer-encoding'];
                        res.writeHead(proxyRes.statusCode || 200, outHeaders);
                        res.end(Buffer.concat(outChunks));
                        resolve();
                    });
                }
            );

            proxyReq.on('error', reject);
            if (bodyBuffer && bodyBuffer.length > 0) {
                proxyReq.write(bodyBuffer);
            }
            proxyReq.end();
        });
    } catch (err) {
        console.error('[Vercel PHP Bridge Error]', err);
        res.statusCode = 500;
        res.setHeader('Content-Type', 'text/plain; charset=utf-8');
        res.end('Internal Serverless Bridge Error');
    }
};
