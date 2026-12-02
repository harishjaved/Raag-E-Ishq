const fs = require('fs');
const path = require('path');
const { execFileSync } = require('child_process');

if (process.platform !== 'linux') {
    console.log('Skipping Linux runtime-php bundling on non-Linux platform.');
    process.exit(0);
}

const root = path.resolve(__dirname, '..');
const libphpNative = path.join(root, 'node_modules', '@libphp', 'amazon-linux-2-v83', 'native');
const srcPhpDir = path.join(libphpNative, 'php');
const srcLibDir = path.join(libphpNative, 'lib');
const phpBin = path.join(srcPhpDir, 'php');
const composerPhar = path.join(srcPhpDir, 'composer');
const modulesDir = path.join(srcPhpDir, 'modules');
const phpIni = path.join(srcPhpDir, 'php.ini');

if (!fs.existsSync(phpBin)) {
    throw new Error(`Missing @libphp binary at ${phpBin}`);
}

const env = {
    ...process.env,
    COMPOSER_HOME: '/tmp/composer',
    LD_LIBRARY_PATH: `${srcLibDir}:/usr/lib64:/lib64:${process.env.LD_LIBRARY_PATH || ''}`,
};

fs.chmodSync(phpBin, 0o755);
if (fs.existsSync(composerPhar)) {
    fs.chmodSync(composerPhar, 0o755);
}

const runtimeDir = path.join(root, 'runtime-php');
const dstPhpDir = path.join(runtimeDir, 'php');
const dstLibDir = path.join(runtimeDir, 'lib');

if (
    fs.existsSync(path.join(root, 'vendor', 'autoload.php')) &&
    fs.existsSync(path.join(dstPhpDir, 'modules', 'libplc4.so')) &&
    fs.existsSync(path.join(dstLibDir, 'libplc4.so'))
) {
    console.log('✅ runtime-php & vendor already staged cleanly.');
    process.exit(0);
}

console.log('🐘 Installing Composer production dependencies...');
execFileSync(
    phpBin,
    [
        '-c',
        phpIni,
        '-d',
        `extension_dir=${modulesDir}`,
        composerPhar,
        'install',
        '--no-dev',
        '--no-interaction',
        '--no-scripts',
        '--ignore-platform-reqs',
        '--optimize-autoloader',
        '--no-progress',
    ],
    { cwd: root, env, stdio: 'inherit' }
);

console.log('🐘 Staging compact Linux PHP runtime binaries...');
fs.rmSync(runtimeDir, { recursive: true, force: true });
fs.mkdirSync(dstPhpDir, { recursive: true });
fs.mkdirSync(dstLibDir, { recursive: true });
fs.copyFileSync(phpBin, path.join(dstPhpDir, 'php'));
fs.chmodSync(path.join(dstPhpDir, 'php'), 0o755);

if (fs.existsSync(phpIni)) {
    fs.copyFileSync(phpIni, path.join(dstPhpDir, 'php.ini'));
}
if (fs.existsSync(modulesDir)) {
    fs.cpSync(modulesDir, path.join(dstPhpDir, 'modules'), { recursive: true, dereference: true });
    for (const f of fs.readdirSync(path.join(dstPhpDir, 'modules'))) {
        try { fs.chmodSync(path.join(dstPhpDir, 'modules', f), 0o755); } catch (_) {}
    }
}
fs.cpSync(srcLibDir, dstLibDir, { recursive: true, dereference: true });
for (const f of fs.readdirSync(dstLibDir)) {
    const full = path.join(dstLibDir, f);
    try { fs.chmodSync(full, 0o755); } catch (_) {}
}

// Place transitive Postgres/NSS/LDAP shared libs directly in $ORIGIN (modules/) for glibc dlopen resolution
const originLibs = [
    'libpq.so.5', 'libldap_r-2.4.so.2', 'libldap-2.4.so.2', 'liblber-2.4.so.2',
    'libsasl2.so.3', 'libssl3.so', 'libsmime3.so', 'libnss3.so', 'libnssutil3.so',
    'libplc4.so', 'libplds4.so', 'libnspr4.so', 'libssl.so.10', 'libcrypto.so.10',
    'libcurl.so.4', 'libnghttp2.so.14', 'libidn2.so.0', 'libssh2.so.1', 'libpsl.so.5',
    'libunistring.so.0', 'libcrypt.so.1',
];
for (const libName of originLibs) {
    const srcLib = path.join(dstLibDir, libName);
    const dstModLib = path.join(dstPhpDir, 'modules', libName);
    if (fs.existsSync(srcLib) && !fs.existsSync(dstModLib)) {
        fs.copyFileSync(srcLib, dstModLib);
        try { fs.chmodSync(dstModLib, 0o755); } catch (_) {}
    }
}

if (!fs.existsSync(path.join(root, 'vendor', 'autoload.php'))) {
    throw new Error('Composer install failed: vendor/autoload.php not found.');
}

console.log('✅ Vercel Linux PHP runtime and vendor dependencies ready.');
