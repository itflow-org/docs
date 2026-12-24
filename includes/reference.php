<?php
/*
 * ITFlow Docs - the API reference: a page for each endpoint, with its fields as a
 * form, samples to copy, and Try It.
 *
 * Each kind of record is one file, content/api/reference/<resource>.md, named for its
 * folder in ITFlow's api/v1, and listed in nav.php under the API's 'reference'. In it:
 *
 *   ---                                      title and description, as on any page
 *   What goes for every endpoint.
 *   ## GET read.php - List clients           an endpoint: its page is /api/clients/read
 *   Needs: Read on Clients                   what the key's role has to allow
 *   What it does.
 *   | Parameter | Type | Notes |             its fields (| Field | on a POST), see API_TYPES
 *   Anything else worth knowing.
 *   ### Example: Find by name                with a ```request block and the ```response it got
 */

defined('ITFLOW_DOCS') || exit;

/* The types a field can have, and the box it gets. "choice: a, b" is a list to pick from,
   and ", required" after any of them marks a field the call needs. */
const API_TYPES = [
    'text' => 'text', 'email' => 'text', 'list' => 'text', 'time' => 'text', 'date and time' => 'text',
    'id' => 'text', 'ids' => 'text', 'number' => 'number', 'date' => 'date', 'password' => 'secret',
    'long text' => 'area', 'JSON' => 'area', 'yes or no' => 'choice', 'choice' => 'choice',
];

/* The sample a reader without JavaScript gets, and the address in every sample until they give theirs */
const API_BASE = 'https://itflow.example.com';

/* The groups in nav.php: title => resources */
function apiGroups()
{
    global $nav;
    return $nav['api']['reference'] ?? [];
}

/* A resource's file, taken apart */
function apiResource($resource)
{
    static $loaded = [];
    if (isset($loaded[$resource])) {
        return $loaded[$resource];
    }
    $file = DOCS_ROOT . '/content/api/reference/' . $resource . '.md';
    if (!is_file($file)) {
        docsWarn("No file yet for the API's $resource (content/api/reference/$resource.md)");
        return $loaded[$resource] = ['title' => $resource, 'description' => '', 'intro' => '', 'endpoints' => []];
    }
    [$meta, $markdown] = DocsMarkdown::split(file_get_contents($file));
    $parts = preg_split('/^## (GET|POST) ([a-z_]+)\.php - (.+)$/m', $markdown, -1, PREG_SPLIT_DELIM_CAPTURE);
    $endpoints = [];
    for ($i = 1; $i < count($parts); $i += 4) {
        $endpoints[$parts[$i + 1]] = apiEndpoint($parts[$i], $parts[$i + 2], $parts[$i + 3]);
    }
    return $loaded[$resource] = [
        'title' => $meta['title'] ?? $resource,
        'description' => $meta['description'] ?? '',
        'intro' => trim($parts[0]),
        'endpoints' => $endpoints,
    ];
}

function apiEndpoint($method, $title, $text)
{
    $sections = preg_split('/^### Example: (.+)$/m', $text, -1, PREG_SPLIT_DELIM_CAPTURE);
    $examples = [];
    for ($i = 1; $i < count($sections); $i += 2) {
        preg_match('/^```request\n(.*?)\n```$/ms', $sections[$i + 1], $request);
        preg_match('/^```response (\d+)\n(.*?)\n```$/ms', $sections[$i + 1], $response);
        $examples[] = [
            'name' => trim($sections[$i]),
            'request' => json_decode($request[1] ?? '{}'),
            'status' => (int) ($response[1] ?? 200),
            'response' => $response[2] ?? '',
        ];
    }

    $main = $sections[0];
    $needs = '';
    if (preg_match('/^Needs: (.+)$/m', $main, $m)) {
        $needs = $m[1];
        $main = str_replace($m[0], '', $main);
    }
    $fields = [];
    if (preg_match('/^\| (?:Parameter|Field) \| Type \| Notes \|\n\|[-| ]+\|\n((?:\|.*\n?)+)/m', $main, $m, PREG_OFFSET_CAPTURE)) {
        foreach (explode("\n", trim($m[1][0])) as $row) {
            [$name, $type, $note] = array_map('trim', preg_split('/(?<!\\\\)\|/', trim($row, '| '), 3)) + ['', '', ''];
            $required = substr($type, -10) === ', required';
            $type = $required ? substr($type, 0, -10) : $type;
            [$kind, $choices] = array_pad(explode(': ', $type, 2), 2, '');
            $fields[trim($name, '`')] = [
                'type' => $kind,
                'choices' => $kind === 'yes or no' ? ['1', '0'] : ($choices === '' ? [] : explode(', ', $choices)),
                'required' => $required,
                'note' => str_replace('\|', '|', $note),
            ];
        }
        $before = substr($main, 0, $m[0][1]);
        $after = substr($main, $m[0][1] + strlen($m[0][0]));
    } else {
        [$before, $after] = [$main, ''];
    }
    return [
        'method' => $method,
        'title' => trim($title),
        'needs' => $needs,
        'description' => trim($before),
        'fields' => $fields,
        'notes' => trim($after),
        'examples' => $examples,
    ];
}

/* Every reference page, for docsPages(): a resource, then its endpoints */
function apiPages()
{
    $pages = [];
    foreach (apiGroups() as $resources) {
        foreach ($resources as $resource) {
            $about = apiResource($resource);
            $pages["api/$resource"] = ['title' => $about['title'], 'section' => 'api', 'section_title' => 'API', 'resource' => $resource, 'action' => ''];
            foreach ($about['endpoints'] as $action => $endpoint) {
                $pages["api/$resource/$action"] = ['title' => $endpoint['title'], 'section' => 'api', 'section_title' => 'API - ' . $about['title'],
                    'resource' => $resource, 'action' => $action];
            }
        }
    }
    return $pages;
}

/* A reference page as docsLoad() gives a page: what it says, and its headings */
function apiLoad($slug)
{
    $info = docsPages()[$slug];
    $about = apiResource($info['resource']);
    $endpoint = $about['endpoints'][$info['action']] ?? null;
    $md = new DocsMarkdown('docLink', 'shotHref');
    $file = DOCS_ROOT . '/content/api/reference/' . $info['resource'] . '.md';

    if (!$endpoint) {
        $html = $md->render($about['intro']) . '<div class="ep-list">' . apiEndpointList($info['resource'], $md) . '</div>';
        return ['slug' => $slug, 'file' => $file, 'meta' => ['title' => $about['title'], 'description' => $about['description']], 'html' => $html, 'toc' => []];
    }

    $description = $md->render($endpoint['description']);
    $fields = '';
    foreach ($endpoint['fields'] as $name => $field) {
        $fields .= apiFieldRow($name, $field, $endpoint, $md);
    }
    $notes = $md->render($endpoint['notes']);
    $toc = $md->toc;
    return [
        'slug' => $slug,
        'file' => $file,
        'meta' => ['title' => $endpoint['title'], 'description' => apiPlain($description)],
        'html' => $description . $fields . $notes,
        'toc' => $toc,
        'endpoint' => $endpoint + ['path' => $info['resource'] . '/' . $info['action'] . '.php'],
        'parts' => [$description, $fields, $notes],
    ];
}

/* The first sentence of some HTML, as text */
function apiPlain($html)
{
    $text = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($html), ENT_QUOTES, 'UTF-8')));
    return preg_match('/^.+?\.(?=\s[A-Z`])/u', $text, $m) ? $m[0] : $text;
}

function apiMethodBadge($method)
{
    return '<span class="method method-' . strtolower($method) . '">' . $method . '</span>';
}

/* A resource's endpoints, each with its address and what it does */
function apiEndpointList($resource, DocsMarkdown $md)
{
    $html = '';
    foreach (apiResource($resource)['endpoints'] as $action => $endpoint) {
        $html .= '<a class="ep-list-row" href="' . e(docHref("api/$resource/$action")) . '">' . apiMethodBadge($endpoint['method'])
            . '<span class="ep-list-title">' . e($endpoint['title']) . '</span><code>' . e("$resource/$action.php") . '</code>'
            . '<span class="ep-list-does">' . e(apiPlain($md->inline($endpoint['description']))) . '</span></a>';
    }
    return $html;
}

/* Every resource by group, for a page with "list: endpoints" at its top */
function apiIndex()
{
    $html = '';
    foreach (apiGroups() as $group => $resources) {
        $html .= '<h3>' . e($group) . '</h3><ul class="ep-index">';
        foreach ($resources as $resource) {
            $about = apiResource($resource);
            $html .= '<li><a href="' . e(docHref("api/$resource")) . '">' . e($about['title']) . '</a><span>' . e($about['description']) . '</span></li>';
        }
        $html .= '</ul>';
    }
    return $html;
}

/* A field: its name, type and notes, with a box to fill in. The box is empty, with the first example's value behind it. */
function apiFieldRow($name, array $field, array $endpoint, DocsMarkdown $md)
{
    $box = API_TYPES[$field['type']] ?? null;
    if ($box === null) {
        docsWarn("The type of $name in {$endpoint['title']} isn't one the reference has: {$field['type']}");
        $box = 'text';
    }
    $example = '';
    foreach ($endpoint['examples'] as $one) {
        if (isset($one['request']->$name)) {
            $value = $one['request']->$name;
            $list = is_array($value) && !array_filter($value, function ($v) { return !is_scalar($v); });
            $example = $list ? implode(', ', $value) : (is_scalar($value) ? (string) $value : apiJson($value));
            break;
        }
    }
    $attributes = ' id="field-' . e($name) . '" name="' . e($name) . '" data-type="' . e($field['type']) . '"' . ($field['required'] ? ' data-required' : '') . ' autocomplete="off"';
    if ($box === 'choice') {
        $options = '<option value=""></option>';
        foreach ($field['choices'] as $choice) {
            $label = $field['type'] === 'yes or no' ? ($choice === '1' ? '1 - yes' : '0 - no') : $choice;
            $options .= '<option value="' . e($choice) . '">' . e($label) . '</option>';
        }
        $input = "<select$attributes>$options</select>";
    } elseif ($box === 'area') {
        $input = '<textarea rows="' . ($field['type'] === 'JSON' ? 5 : 3) . '" spellcheck="false" placeholder="' . e($example) . '"' . $attributes . '></textarea>';
    } else {
        $input = '<input type="' . ($box === 'date' ? 'date' : 'text') . '"' . ($box === 'number' ? ' inputmode="decimal"' : '') . ($box === 'secret' ? ' class="ep-secret"' : '') . ' spellcheck="false" placeholder="' . e($example) . '"' . $attributes . '>';
    }
    return '<div class="field"><div class="field-about"><label for="field-' . e($name) . '"><code>' . e($name) . '</code></label>'
        . '<span class="field-type">' . e($field['type'] === 'choice' ? 'one of' : $field['type']) . '</span>'
        . ($field['required'] ? '<span class="field-required">required</span>' : '')
        . ($field['note'] !== '' ? '<div class="field-note">' . $md->inline($field['note']) . '</div>' : '')
        . '</div><div class="field-box">' . $input . '<div class="field-error" data-field-error hidden></div></div></div>';
}

/* JSON over several lines, two spaces a level as the script writes it */
function apiJson($value)
{
    return preg_replace_callback('/^ +/m', function ($m) {
        return str_repeat(' ', strlen($m[0]) / 2);
    }, json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
}

/* Whether a GET's fields go in a JSON body - the decryption password does, and nothing in a browser can send one */
function apiReadsBody(array $endpoint)
{
    return $endpoint['method'] === 'GET' && isset($endpoint['fields']['api_key_decrypt_password']);
}

/* The first example as curl, for a reader without JavaScript - assets/js/reference.js draws the rest */
function apiCurl(array $endpoint)
{
    $url = API_BASE . '/api/v1/' . $endpoint['path'];
    $request = (array) ($endpoint['examples'][0]['request'] ?? []);
    $json = apiJson((object) $request);
    if ($endpoint['method'] === 'GET' && !apiReadsBody($endpoint)) {
        $lines = [$request ? 'curl -G' : 'curl', $url, '-H "X-API-Key: YOUR_API_KEY"'];
        foreach ($request as $name => $value) {
            $lines[] = '--data-urlencode "' . $name . '=' . $value . '"';
        }
    } else {
        $lines = ["curl -X {$endpoint['method']}", $url, '-H "X-API-Key: YOUR_API_KEY"', '-H "Content-Type: application/json"', "-d '" . str_replace("'", "'\\''", $json) . "'"];
    }
    return implode(" \\\n  ", $lines);
}

/* The menu on the API's pages: its guides, then every resource, with the endpoints of the one that is open */
function apiSidebar($slug)
{
    global $nav;
    $open = docsPages()[$slug]['resource'] ?? '';
    $link = function ($s, $title, $class = '') use ($slug) {
        return '<a href="' . e(docHref($s)) . '" class="' . $class . ($s === $slug ? ' is-current" aria-current="page' : '') . '">' . $title . '</a>';
    };
    $html = '<a class="sidebar-home" href="' . e(docHref('')) . '"><i class="fas fa-arrow-left" aria-hidden="true"></i>All docs</a>'
        . '<div class="api-menu"><div class="api-menu-title">API guides</div>';
    foreach ($nav['api']['pages'] as $page => $title) {
        $html .= $link("api/$page", e($title));
    }
    foreach (apiGroups() as $group => $resources) {
        $html .= '<div class="api-menu-title">' . e($group) . '</div>';
        foreach ($resources as $resource) {
            $about = apiResource($resource);
            $html .= $link("api/$resource", e($about['title']) . '<i class="fas fa-chevron-right" aria-hidden="true"></i>', 'api-menu-resource' . ($resource === $open ? ' is-open' : ''));
            if ($resource === $open) {
                $html .= '<div class="api-menu-endpoints">';
                foreach ($about['endpoints'] as $action => $endpoint) {
                    $html .= $link("api/$resource/$action", '<span>' . e($endpoint['title']) . '</span>' . apiMethodBadge($endpoint['method']));
                }
                $html .= '</div>';
            }
        }
    }
    return $html . '</div>';
}

/* An endpoint's page: what it does and its fields, with the samples and Try It beside them */
function apiRenderEndpoint(array $page)
{
    $endpoint = $page['endpoint'];
    [$description, $fields, $notes] = $page['parts'];
    $info = docsPages()[$page['slug']];
    $resource = $info['resource'];
    $url = '/api/v1/' . $endpoint['path'];
    $example = $endpoint['examples'][0] ?? null;
    $data = [
        'method' => $endpoint['method'],
        'path' => $url,
        'body' => apiReadsBody($endpoint),
        'file' => $info['action'] === 'download',
        'examples' => $endpoint['examples'],
    ];

    ob_start(); ?>
    <article class="ep" data-endpoint>
        <div class="ep-about doc-body">
            <nav class="crumbs" aria-label="You are here">
                <a href="<?= e(docHref('api/overview')) ?>">API</a>
                <i class="fas fa-chevron-right" aria-hidden="true"></i>
                <a href="<?= e(docHref("api/$resource")) ?>"><?= e(apiResource($resource)['title']) ?></a>
            </nav>
            <h1><?= e($endpoint['title']) ?></h1>
            <div class="ep-url"><?= apiMethodBadge($endpoint['method']) ?><code data-ep-url><?= e($url) ?></code>
                <button class="ep-copy" type="button" data-copy="[data-ep-url]" title="Copy the address"><i class="far fa-copy" aria-hidden="true"></i><span class="visually-hidden">Copy the address</span></button></div>
            <?= $description ?>
            <?php if ($endpoint['needs'] !== '') { ?>
                <p class="ep-needs"><i class="fas fa-user-shield" aria-hidden="true"></i><span>The key's role needs <a href="<?= e(docHref('api/permissions', 'modules')) ?>"><?= e($endpoint['needs']) ?></a></span></p>
            <?php } ?>
        </div>

        <?php if ($fields !== '') { ?>
            <form class="ep-fields" data-ep-form novalidate>
                <div class="ep-fields-head">
                    <h2><?= $endpoint['method'] === 'GET' ? 'Parameters' : 'Fields' ?></h2>
                    <button class="ep-fill" type="button" data-ep-fill hidden>Fill In the Example</button>
                </div>
                <?= $fields ?>
                <?php if ($endpoint['method'] === 'POST') { ?>
                    <p class="ep-fields-foot">A field left empty isn't sent. Type <code>""</code> to send one empty, which clears it.</p>
                <?php } ?>
            </form>
        <?php } ?>

        <aside class="ep-panel" aria-label="Samples and Try It">
            <details class="ep-connect" data-ep-connect>
                <summary><i class="fas fa-plug" aria-hidden="true"></i><span>Your ITFlow</span><span class="ep-connect-state" data-ep-state>Not set</span><i class="fas fa-chevron-down" aria-hidden="true"></i></summary>
                <label>Address<input type="url" inputmode="url" placeholder="<?= e(API_BASE) ?>" autocomplete="off" spellcheck="false" data-ep-base></label>
                <label>API key<input type="text" class="ep-secret" placeholder=" " autocomplete="off" spellcheck="false" data-ep-key></label>
                <p>Try It calls your ITFlow straight from your browser. The key goes nowhere else, and is forgotten when you close this tab.</p>
            </details>

            <div class="ep-box">
                <div class="ep-box-head">
                    <div class="ep-tabs" role="tablist" aria-label="Language" data-ep-languages hidden></div>
                    <button class="ep-copy" type="button" data-copy="[data-ep-sample]" title="Copy the sample"><i class="far fa-copy" aria-hidden="true"></i><span class="visually-hidden">Copy the sample</span></button>
                </div>
                <pre class="ep-sample" tabindex="0"><code data-ep-sample><?= e(apiCurl($endpoint)) ?></code></pre>
            </div>

            <div class="ep-actions" data-ep-actions hidden>
                <?php if (count($endpoint['examples']) > 1) { ?>
                    <label class="ep-example"><span>Example</span><select data-ep-example>
                        <?php foreach ($endpoint['examples'] as $n => $one) { ?><option value="<?= $n ?>"><?= e($one['name']) ?></option><?php } ?>
                    </select></label>
                <?php } ?>
                <button class="ep-try" type="button" data-ep-try><i class="fas fa-play" aria-hidden="true"></i>Try It</button>
            </div>
            <div class="ep-say" role="status" data-ep-say hidden></div>

            <div class="ep-box ep-answer">
                <div class="ep-box-head">
                    <span class="ep-answer-title" data-ep-answer-title>Example response</span>
                    <span class="ep-status" data-ep-status><?= (int) ($example['status'] ?? 200) ?></span>
                    <button class="ep-back" type="button" data-ep-back hidden>Show the example</button>
                    <button class="ep-copy" type="button" data-copy="[data-ep-response]" title="Copy the response"><i class="far fa-copy" aria-hidden="true"></i><span class="visually-hidden">Copy the response</span></button>
                </div>
                <pre class="ep-response" tabindex="0"><code data-ep-response><?= e($example['response'] ?? '') ?></code></pre>
            </div>
        </aside>

        <div class="ep-notes">
            <div class="doc-body">
                <?= $notes !== '' ? '<h2 id="notes">Notes</h2>' . $notes : '' ?>
                <h2 id="responses">Responses</h2>
                <dl class="ep-codes">
                    <dt><span class="ep-status">200</span></dt><dd><code>success</code> is <code>"True"</code> when it worked. When it's <code>"False"</code>, <code>message</code> says why.</dd>
                    <dt><span class="ep-status is-bad">400</span></dt><dd>Something sent won't do, or something needed is missing. <code>message</code> says what.</dd>
                    <dt><span class="ep-status is-bad">401</span></dt><dd>There's no key, or it's wrong or has expired.</dd>
                    <dt><span class="ep-status is-bad">403</span></dt><dd>The key's agent isn't allowed to. <code>message</code> says what's missing.</dd>
                </dl>
                <p><a href="<?= e(docHref('api/requests', 'errors')) ?>">More on errors</a></p>
            </div>
            <?= docsPager($page['slug']) ?>
        </div>
        <script type="application/json" data-ep-data><?= json_encode($data, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
    </article>
    <?php
    return docsLayout($page['slug'], $endpoint['title'], $page['meta']['description'], ob_get_clean());
}
