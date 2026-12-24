/*
 * ITFlow Docs - an endpoint's page in the API reference: the sample follows the
 * form in the language the reader picks, and Try It sends it from their browser
 * straight to their own ITFlow. The page is drawn by includes/reference.php.
 *
 * The address and language are kept in this browser, the key only in this tab.
 */
(function () {
    'use strict';

    var page = document.querySelector('[data-endpoint]');
    if (!page) { return; }
    var at = function (name) { return page.querySelector('[data-' + name + ']'); };
    var endpoint = JSON.parse(at('ep-data').textContent);
    var form = at('ep-form');
    var boxes = form ? Array.prototype.slice.call(form.querySelectorAll('[data-type]')) : [];
    var example = endpoint.examples[0] || { request: {}, status: 200, response: '' };
    var SECRET = 'api_key_decrypt_password';

    function keep(where, key, value) {
        try {
            if (value === undefined) { return window[where].getItem(key) || ''; }
            if (value) { window[where].setItem(key, value); } else { window[where].removeItem(key); }
        } catch (err) { /* private window or storage switched off */ }
        return '';
    }

    /* ------------------------------------------------------------ The form */

    // What a box holds, as the API takes it. Undefined when it's empty, and null when it can't be read.
    function valueOf(box) {
        var text = box.value.trim(), type = box.getAttribute('data-type');
        if (text === '') { return undefined; }
        if (endpoint.method === 'GET' && !endpoint.body) { return text; }
        if (text === '""') { return ''; }
        if (type === 'JSON' || ((type === 'list' || type === 'ids') && text.charAt(0) === '[')) {
            try { return JSON.parse(text); } catch (err) { return null; }
        }
        if (type === 'list') { return text.split(/[,\n]/).map(function (v) { return v.trim(); }).filter(Boolean); }
        if (type === 'ids') { return text.split(/[,\s]+/).filter(Boolean).map(numberIn); }
        if (type === 'number' || type === 'id' || type === 'yes or no' || type === 'choice') { return numberIn(text); }
        return text;
    }

    function numberIn(text) {
        return /^-?(0|[1-9]\d*)(\.\d+)?$/.test(text) ? Number(text) : text;
    }

    // The form's fields, and whether any is filled in
    function filled() {
        var request = {}, any = false;
        boxes.forEach(function (box) {
            var value = valueOf(box);
            if (value !== undefined) { any = true; }
            if (value !== undefined && value !== null) { request[box.name] = value; }
        });
        return any ? request : null;
    }

    function setError(box, text) {
        var say = box.parentNode.querySelector('[data-field-error]');
        say.textContent = text;
        say.hidden = !text;
        box.classList.toggle('is-wrong', !!text);
    }

    function check() {
        var first = null;
        boxes.forEach(function (box) {
            var value = valueOf(box);
            var wrong = value === null ? "This isn't JSON the API can read." : (value === undefined && box.hasAttribute('data-required') ? 'This is needed.' : '');
            setError(box, wrong);
            if (wrong && !first) { first = box; }
        });
        if (first) { first.focus(); }
        return !first;
    }

    function fillIn(request) {
        boxes.forEach(function (box) {
            var value = request[box.name];
            if (value === undefined) { value = ''; }
            if (value instanceof Array && value.every(function (v) { return typeof v !== 'object'; })) { value = value.join(', '); }
            box.value = typeof value === 'object' ? JSON.stringify(value, null, 2) : value;
            setError(box, '');
        });
        draw();
    }

    /* ------------------------------------------------------------ Samples */

    function pretty(value) { return JSON.stringify(value, null, 2); }

    // Keys and values as a language writes them: how = {open, close, pair(key, value), list, quote(text)}
    function literal(value, how, pad) {
        if (value instanceof Array) {
            if (!value.length) { return how.list[0] + how.list[1]; }
            if (value.every(function (v) { return typeof v !== 'object'; })) {
                return how.list[0] + value.map(function (v) { return literal(v, how, pad); }).join(', ') + how.list[1];
            }
            return how.list[0] + '\n' + value.map(function (v) { return pad + '    ' + literal(v, how, pad + '    ') + ',\n'; }).join('') + pad + how.list[1];
        }
        if (value && typeof value === 'object') {
            var keys = Object.keys(value);
            if (!keys.length) { return how.open + how.close; }
            return how.open + '\n' + keys.map(function (k) { return pad + '    ' + how.pair(k, literal(value[k], how, pad + '    ')) + ',\n'; }).join('') + pad + how.close;
        }
        return typeof value === 'string' ? how.quote(value) : String(value);
    }

    function single(text) { return "'" + String(text).replace(/\\/g, '\\\\').replace(/'/g, "\\'").replace(/\n/g, '\\n') + "'"; }

    var PHP = {
        open: '[', close: ']', list: ['[', ']'],
        pair: function (k, v) { return "'" + k + "' => " + v; },
        quote: function (t) { return /[\n\t]/.test(t) ? JSON.stringify(t).replace(/\$/g, '\\$') : "'" + t.replace(/\\/g, '\\\\').replace(/'/g, "\\'") + "'"; }
    };
    var PYTHON = { open: '{', close: '}', list: ['[', ']'], pair: function (k, v) { return '"' + k + '": ' + v; }, quote: function (t) { return JSON.stringify(t); } };
    var NODE = { open: '{', close: '}', list: ['[', ']'], pair: function (k, v) { return k + ': ' + v; }, quote: single };

    // The parts of a request that go in the address, and those in the body
    function split(request) {
        var query = {}, body = {};
        Object.keys(request).forEach(function (k) { (k === SECRET ? body : query)[k] = request[k]; });
        return [query, body];
    }

    function queryText(query) {
        var text = Object.keys(query).map(function (k) { return encodeURIComponent(k) + '=' + encodeURIComponent(query[k]); }).join('&');
        return text ? '?' + text : '';
    }

    var LANGUAGES = {
        cURL: function (url, r) {
            var lines, head = '-H "X-API-Key: YOUR_API_KEY"', json = '-H "Content-Type: application/json"';
            if (endpoint.method === 'POST') {
                lines = ['curl -X POST', url, head, json, "-d '" + pretty(r).replace(/'/g, "'\\''") + "'"];
            } else if (endpoint.body) {
                var parts = split(r);
                lines = ['curl -X GET', '"' + url + queryText(parts[0]) + '"', head, json, "-d '" + JSON.stringify(parts[1]).replace(/'/g, "'\\''") + "'"];
            } else {
                var keys = Object.keys(r);
                lines = [keys.length ? 'curl -G' : 'curl', url, head].concat(keys.map(function (k) { return '--data-urlencode "' + k + '=' + String(r[k]).replace(/(["\\$`])/g, '\\$1') + '"'; }));
                if (endpoint.file) { lines.push('-o the-file'); }
            }
            return lines.join(' \\\n  ');
        },
        PowerShell: function (url, r) {
            var head = "$headers = @{ 'X-API-Key' = 'YOUR_API_KEY' }\n";
            if (endpoint.method === 'POST') {
                return head + "$body = @'\n" + pretty(r) + "\n'@\n\nInvoke-RestMethod -Method Post -Uri '" + url + "' -Headers $headers `\n  -ContentType 'application/json; charset=utf-8' -Body $body";
            }
            if (endpoint.body) {
                var parts = split(r);
                return '# PowerShell 7 - Windows PowerShell 5.1 can\'t send a body with a GET\n' + head + "$body = '" + JSON.stringify(parts[1]).replace(/'/g, "''") + "'\n\nInvoke-RestMethod -Method Get -Uri '" + url + queryText(parts[0]) + "' -Headers $headers `\n  -ContentType 'application/json' -Body $body";
            }
            var keys = Object.keys(r);
            return head + "\nInvoke-RestMethod -Uri '" + url + "' -Headers $headers" + (endpoint.file ? " -OutFile 'the-file'" : '')
                + (keys.length ? ' -Body @{\n' + keys.map(function (k) { return '    ' + k + " = '" + String(r[k]).replace(/'/g, "''") + "'\n"; }).join('') + '}' : '');
        },
        PHP: function (url, r) {
            var parts = endpoint.body ? split(r) : [r, r], query = endpoint.method === 'GET' && Object.keys(parts[0]).length;
            var options = [], send = endpoint.method === 'POST' || endpoint.body;
            if (endpoint.body) { options.push("CURLOPT_CUSTOMREQUEST => 'GET'"); }
            options.push("CURLOPT_HTTPHEADER => ['X-API-Key: YOUR_API_KEY'" + (send ? ", 'Content-Type: application/json'" : '') + ']');
            if (send) { options.push('CURLOPT_POSTFIELDS => json_encode(' + literal(parts[1], PHP, '    ') + ')'); }
            options.push('CURLOPT_RETURNTRANSFER => true');
            return "$ch = curl_init('" + url + (query ? "?' . http_build_query(" + literal(parts[0], PHP, '') + '));' : "');")
                + '\ncurl_setopt_array($ch, [\n    ' + options.join(',\n    ') + ',\n]);\n'
                + (endpoint.file ? "file_put_contents('the-file', curl_exec($ch));" : '$answer = json_decode(curl_exec($ch), true);\n\nprint_r($answer);');
        },
        Python: function (url, r) {
            var parts = endpoint.body ? split(r) : [r, r], lines = ['"' + url + '"', 'headers={"X-API-Key": "YOUR_API_KEY"}'];
            if (endpoint.method === 'GET' && Object.keys(parts[0]).length) { lines.push('params=' + literal(parts[0], PYTHON, '    ')); }
            if (endpoint.method === 'POST' || endpoint.body) { lines.push('json=' + literal(parts[1], PYTHON, '    ')); }
            return 'import requests\n\nanswer = requests.' + endpoint.method.toLowerCase() + '(\n    ' + lines.join(',\n    ') + ',\n)\n'
                + (endpoint.file ? 'open("the-file", "wb").write(answer.content)' : 'print(answer.json())');
        },
        'Node.js': function (url, r) {
            if (endpoint.body) {
                var parts = split(r);
                return "// fetch() can't send a body with a GET, so this uses https\nimport https from 'node:https';\n\nconst body = JSON.stringify(" + literal(parts[1], NODE, '') + ");\nconst call = https.request(" + single(url + queryText(parts[0])) + ", {\n    method: 'GET',\n    headers: { 'X-API-Key': 'YOUR_API_KEY', 'Content-Type': 'application/json', 'Content-Length': Buffer.byteLength(body) },\n}, async (answer) => {\n    let text = '';\n    for await (const part of answer) text += part;\n    console.log(JSON.parse(text));\n});\ncall.end(body);";
            }
            var query = endpoint.method === 'GET' && Object.keys(r).length;
            var done = endpoint.file ? "\nawait (await import('node:fs/promises')).writeFile('the-file', answer.body);" : '\nconsole.log(await answer.json());';
            if (endpoint.method === 'GET') {
                return (query ? 'const query = new URLSearchParams(' + literal(r, NODE, '') + ');\n' : '')
                    + 'const answer = await fetch(' + (query ? '`' + url + '?${query}`' : single(url)) + ", {\n    headers: { 'X-API-Key': 'YOUR_API_KEY' },\n});" + done;
            }
            return 'const answer = await fetch(' + single(url) + ", {\n    method: 'POST',\n    headers: { 'X-API-Key': 'YOUR_API_KEY', 'Content-Type': 'application/json' },\n    body: JSON.stringify(" + literal(r, NODE, '    ') + '),\n});' + done;
        }
    };

    /* ------------------------------------------------------------ Drawing */

    function esc(text) {
        return String(text).replace(/[&<>]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;' }[c]; });
    }

    // A response's keys, text and numbers in their own colours
    function painted(json) {
        return esc(json).replace(/("(?:\\.|[^"\\])*")(\s*:)?|\b(true|false|null)\b|-?\b\d+(?:\.\d+)?\b/g, function (all, text, colon, word) {
            if (text) { return '<span class="' + (colon ? 'j-key' : 'j-text') + '">' + text + '</span>' + (colon || ''); }
            return '<span class="' + (word ? 'j-word' : 'j-number') + '">' + all + '</span>';
        });
    }

    var languages = at('ep-languages'), language = keep('localStorage', 'docs-api-language');
    if (!LANGUAGES[language]) { language = 'cURL'; }

    function base() {
        var text = connect.base.value.trim().replace(/\/+$/, '').replace(/\/api\/v1$/, '');
        return text && !/^https?:\/\//i.test(text) ? 'https://' + text : text;
    }

    function draw() {
        var request = filled() || example.request, shown = {};
        // What opens the vault is never in a sample
        Object.keys(request).forEach(function (k) { shown[k] = k === SECRET ? 'YOUR_DECRYPTION_PASSWORD' : request[k]; });
        at('ep-sample').textContent = LANGUAGES[language]((base() || 'https://itflow.example.com') + endpoint.path, shown);
        languages.querySelectorAll('button').forEach(function (b) { b.setAttribute('aria-selected', b.textContent === language ? 'true' : 'false'); });
    }

    function showAnswer(title, status, body) {
        at('ep-answer-title').textContent = title;
        at('ep-status').textContent = status;
        at('ep-status').classList.toggle('is-bad', !(status >= 200 && status < 300) || /^\s*"success": "False"/m.test(body));
        var code = at('ep-response');
        if (typeof body === 'string') { code.innerHTML = painted(body); } else { code.textContent = ''; code.appendChild(body); }
        code.parentNode.scrollTop = 0;
        at('ep-back').hidden = title === 'Example response';
    }

    function showExample() { showAnswer('Example response', example.status, example.response); }

    function say(text, buttons) {
        var line = at('ep-say');
        line.textContent = text || '';
        line.hidden = !text;
        (buttons || []).forEach(function (b) {
            var button = document.createElement('button');
            button.type = 'button';
            button.textContent = b[0];
            button.className = b[2] || '';
            button.addEventListener('click', b[1]);
            line.appendChild(button);
        });
    }

    /* ------------------------------------------------------------ Try It */

    var connect = { box: at('ep-connect'), base: at('ep-base'), key: at('ep-key'), state: at('ep-state') };
    connect.base.value = keep('localStorage', 'docs-api-base');
    connect.key.value = keep('sessionStorage', 'docs-api-key');

    function showConnect() {
        connect.state.textContent = base() ? base().replace(/^https?:\/\//, '') + (connect.key.value ? '' : ' - no key') : 'Not set';
        connect.state.classList.toggle('is-set', !!(base() && connect.key.value));
    }

    function tryIt() {
        say('');
        if (!base() || !connect.key.value.trim()) {
            connect.box.open = true;
            (base() ? connect.key : connect.base).focus();
            say("Enter your ITFlow's address and an API key first.");
            return;
        }
        if (!check()) { say('Fill in what is marked first.'); return; }
        if (endpoint.method === 'GET') { send(); return; }
        say('This changes ' + base().replace(/^https?:\/\//, '') + ' - your live ITFlow, not a test.', [
            ['Send It', function () { say(''); send(); }, 'is-main'],
            ['Cancel', function () { say(''); }]
        ]);
    }

    function send() {
        var button = at('ep-try'), url = base() + endpoint.path, request = filled() || {}, started = Date.now();
        var options = { method: endpoint.method, headers: { 'X-API-Key': connect.key.value.trim() }, credentials: 'omit', cache: 'no-store', referrerPolicy: 'no-referrer' };
        if (endpoint.method === 'POST') {
            options.headers['Content-Type'] = 'application/json';
            options.body = JSON.stringify(request);
        } else {
            url += queryText(request);
        }
        button.disabled = true;
        say('Sending…');
        fetch(url, options).then(function (answer) {
            var type = answer.headers.get('Content-Type') || '';
            return (endpoint.file && answer.ok && type.indexOf('json') < 0 ? answer.blob() : answer.text()).then(function (body) {
                say('');
                showAnswer('Response in ' + (Date.now() - started) + ' ms', answer.status, body instanceof Blob ? fileLink(body) : readable(body));
            });
        }).catch(function () {
            say("Couldn't reach " + base() + ' from this page. Check the address, that it opens in this browser over https, and that it runs ITFlow 26.12.15 or later. If the browser asked to reach your network, allow it.');
        }).then(function () { button.disabled = false; });
    }

    function readable(text) {
        if (!text) { return '(nothing came back)'; }
        try { return pretty(JSON.parse(text)); } catch (err) { return text; }
    }

    function fileLink(blob) {
        var link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = 'file';
        link.textContent = 'Save the file (' + Math.ceil(blob.size / 1024) + ' KB)';
        return link;
    }

    /* ------------------------------------------------------------ Start */

    Object.keys(LANGUAGES).forEach(function (name) {
        var tab = document.createElement('button');
        tab.type = 'button';
        tab.setAttribute('role', 'tab');
        tab.textContent = name;
        tab.addEventListener('click', function () { language = name; keep('localStorage', 'docs-api-language', name); draw(); });
        languages.appendChild(tab);
    });
    languages.hidden = false;
    at('ep-actions').hidden = false;

    if (form) {
        form.addEventListener('submit', function (ev) { ev.preventDefault(); });
        form.addEventListener('keydown', function (ev) { if (ev.key === 'Enter' && ev.target.tagName === 'INPUT') { ev.preventDefault(); at('ep-try').click(); } });
        form.addEventListener('input', function (ev) { if (ev.target.classList.contains('is-wrong')) { setError(ev.target, ''); } draw(); });
        at('ep-fill').hidden = !Object.keys(example.request).length;
        at('ep-fill').addEventListener('click', function () { fillIn(example.request); });
    }
    if (at('ep-example')) {
        at('ep-example').addEventListener('change', function () {
            example = endpoint.examples[+this.value];
            // Filled in with the last example, the form follows to this one
            if (form && filled()) { fillIn(example.request); }
            draw();
            showExample();
        });
    }
    connect.base.addEventListener('input', function () { keep('localStorage', 'docs-api-base', this.value.trim()); showConnect(); draw(); });
    connect.key.addEventListener('input', function () { keep('sessionStorage', 'docs-api-key', this.value.trim()); showConnect(); });
    at('ep-back').addEventListener('click', showExample);
    if (endpoint.body) {
        at('ep-try').disabled = true;
        say("A browser can't send a body with a GET, so this one can't be tried here. Copy the sample and run it.");
    } else {
        at('ep-try').addEventListener('click', tryIt);
    }

    page.querySelectorAll('[data-copy]').forEach(function (button) {
        button.hidden = !navigator.clipboard;
        button.addEventListener('click', function () {
            var text = page.querySelector(button.getAttribute('data-copy')).textContent, icon = button.querySelector('i');
            navigator.clipboard.writeText(text).then(function () {
                icon.className = 'fas fa-check';
                setTimeout(function () { icon.className = 'far fa-copy'; }, 1500);
            });
        });
    });

    showConnect();
    draw();
    showExample();
})();
