const fs = require('node:fs');
const path = require('node:path');

const root = path.resolve(__dirname, '../..');
const origin = 'http://neris.test';
const assets = new Map([
    ['neris-types.js', 'text/javascript'],
    ['neris-actions.js', 'text/javascript'],
    ['neris-response.js', 'text/javascript'],
    ['neris-actions.css', 'text/css'],
    ['vendor/bootstrap-5.3.8/bootstrap.min.css', 'text/css'],
]);

function document(content) {
    return '<!doctype html><html><head><meta name="viewport" content="width=device-width,initial-scale=1">'
        + '<link rel="stylesheet" href="' + origin + '/EOCHUB/public/assets/vendor/bootstrap-5.3.8/bootstrap.min.css">'
        + '</head><body><main class="container py-3">' + content + '</main></body></html>';
}

async function install(page, content) {
    const unexpected = [];
    await page.route('**/*', async route => {
        const request = route.request();
        const url = new URL(request.url());
        const prefix = '/EOCHUB/public/assets/';
        const asset = url.pathname.startsWith(prefix) ? url.pathname.slice(prefix.length) : null;
        if (url.origin === origin && assets.has(asset)) {
            return route.fulfill({contentType: assets.get(asset), body: fs.readFileSync(path.join(root, 'public/assets', asset))});
        }
        if (url.origin === origin && request.resourceType() === 'document') {
            return route.fulfill({contentType: 'text/html; charset=utf-8', body: document(content)});
        }
        unexpected.push(request.url());
        return route.abort();
    });
    return unexpected;
}

module.exports = {document, install};
