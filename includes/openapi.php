<?php
/*
 * ITFlow Docs - the API reference as an OpenAPI file, for tools that set up calls or write code from one.
 *
 * Made from content/api/reference as its pages are, by index.php when served by PHP and by build.php
 * in an export.
 */

defined('ITFLOW_DOCS') || exit;

/* Address => whether it's OpenAPI 2.0 (Swagger), for Power Automate and Power Apps, which take no other and nothing over 1 MB. The rest is 3.0. */
const OPENAPI_FILES = ['api/openapi.json' => false, 'api/swagger.json' => true];

function openApiFile($two)
{
    global $docs;
    $doc = [
        ($two ? 'swagger' : 'openapi') => $two ? '2.0' : '3.0.3',
        'info' => [
            'title' => 'ITFlow',
            'version' => $docs['version'],
            'description' => "ITFlow's API. Each key acts as one of your agents, and can do what their role allows. An answer's `success` is the text \"True\" or \"False\".",
        ],
        'externalDocs' => ['description' => 'The API in the ITFlow docs', 'url' => $docs['url'] . '/api/overview'],
    ];
    $key = ['type' => 'apiKey', 'in' => 'header', 'name' => 'X-API-Key', 'description' => 'A key from Admin > Users > API Keys'];
    if ($two) {
        $doc += ['host' => parse_url(API_BASE, PHP_URL_HOST), 'basePath' => '/api/v1', 'schemes' => ['https'], 'consumes' => ['application/json'], 'produces' => ['application/json'],
            'securityDefinitions' => ['apiKey' => $key]];
    } else {
        $doc += ['servers' => [['url' => API_BASE . '/api/v1', 'description' => 'Your ITFlow']], 'components' => ['securitySchemes' => ['apiKey' => $key]]];
    }
    $doc += ['security' => [['apiKey' => []]], 'tags' => [], 'paths' => []];

    foreach (apiGroups() as $resources) {
        foreach ($resources as $resource) {
            $about = apiResource($resource);
            $doc['tags'][] = ['name' => $about['title'], 'description' => $about['description']];
            foreach ($about['endpoints'] as $action => $endpoint) {
                // What Power Automate can't do: send a body with a GET
                if ($two && apiReadsBody($endpoint)) {
                    continue;
                }
                $doc['paths']["/$resource/$action.php"][strtolower($endpoint['method'])] = [
                    'operationId' => $resource . '_' . $action,
                    'summary' => $endpoint['title'],
                    'description' => openApiText($endpoint['description']) . "\n\nThe key's role needs: " . openApiText($endpoint['needs']) . '.',
                    'tags' => [$about['title']],
                    'externalDocs' => ['url' => "{$docs['url']}/api/$resource/$action"],
                ] + openApiCall($endpoint, $two) + ['responses' => openApiAnswers($endpoint, $action === 'download', $two)];
            }
        }
    }
    return json_encode($doc, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

/* Markdown for a reader who isn't on the docs: full addresses, and no callout markers */
function openApiText($markdown)
{
    global $docs;
    return trim(str_replace('](/', "]({$docs['url']}/", preg_replace('/^> \[![A-Z]+\]\n/m', '', $markdown)));
}

/* An endpoint's parameters, or the body it takes */
function openApiCall(array $endpoint, $two)
{
    $parameters = $body = $needed = [];
    foreach ($endpoint['fields'] as $name => $field) {
        $schema = openApiField($name, $field, $endpoint['examples']);
        $note = openApiText($field['note']);
        if ($endpoint['method'] === 'POST' || $field['type'] === 'password') {
            $body[$name] = $schema + ['description' => $note];
            if ($field['required']) {
                $needed[] = $name;
            }
            continue;
        }
        $parameter = ['name' => $name, 'in' => 'query', 'required' => $field['required'], 'description' => $note];
        if ($schema['type'] === 'array') {
            $parameters[] = $parameter + ($two ? $schema + ['collectionFormat' => 'csv'] : ['schema' => $schema, 'explode' => false]);
        } else {
            $sent = openApiSent($name, $endpoint['examples']);
            $parameters[] = $parameter + ($two ? $schema : ['schema' => $schema] + ($sent ? ['example' => $sent[0]] : []));
        }
    }
    $call = [];
    if ($body) {
        $schema = ['type' => 'object', 'properties' => $body] + ($needed ? ['required' => $needed] : []);
        if ($two) {
            $parameters[] = ['name' => 'body', 'in' => 'body', 'required' => (bool) $needed, 'schema' => $schema];
        } else {
            $examples = [];
            foreach ($endpoint['examples'] as $one) {
                $examples[$one['name']] = ['value' => (object) array_intersect_key((array) $one['request'], $body)];
            }
            $call['requestBody'] = ['required' => (bool) $needed, 'content' => ['application/json' => ['schema' => $schema] + ($examples ? ['examples' => $examples] : [])]];
        }
    }
    return ($parameters ? ['parameters' => $parameters] : []) + $call;
}

/* What a field holds, from its type in the reference */
function openApiField($name, array $field, array $examples)
{
    switch ($field['type']) {
        case 'id':
            return ['type' => 'integer'];
        case 'ids':
            return ['type' => 'array', 'items' => ['type' => 'integer']];
        case 'list':
            return ['type' => 'array', 'items' => ['type' => 'string']];
        case 'number':
            return ['type' => 'number'];
        case 'date':
            return ['type' => 'string', 'format' => 'date'];
        case 'yes or no':
            return ['type' => 'integer', 'enum' => [1, 0]];
        case 'choice':
            $numbers = array_filter($field['choices'], 'ctype_digit') === $field['choices'];
            return $numbers ? ['type' => 'integer', 'enum' => array_map('intval', $field['choices'])] : ['type' => 'string', 'enum' => $field['choices']];
        case 'JSON':
            $sent = openApiSent($name, $examples);
            return $sent ? openApiShape($sent) : [];
    }
    return ['type' => 'string'];
}

/* What the examples send in a field */
function openApiSent($name, array $examples)
{
    $sent = [];
    foreach ($examples as $one) {
        if (isset($one['request']->$name)) {
            $sent[] = $one['request']->$name;
        }
    }
    return $sent;
}

/* What comes back, by the examples */
function openApiAnswers(array $endpoint, $file, $two)
{
    $failed = ['type' => 'object', 'properties' => ['success' => ['type' => 'string', 'enum' => ['True', 'False']], 'message' => ['type' => 'string']]];
    if ($file) {
        $schema = $two ? ['type' => 'file'] : ['type' => 'string', 'format' => 'binary'];
        $type = 'application/octet-stream';
        $examples = [];
    } else {
        $answers = array_filter(array_map(function ($one) { return json_decode($one['response']); }, $endpoint['examples']));
        $schema = $answers ? openApiShape($answers, $two ? [] : ['nullable' => true]) : $failed;
        $schema['properties']['success'] = $failed['properties']['success'];
        $type = 'application/json';
        $examples = [];
        foreach ($endpoint['examples'] as $one) {
            $examples[$one['name']] = ['value' => json_decode($one['response'])];
        }
    }
    $worked = ['description' => 'It worked, unless `success` is `False`'];
    $turned = ['description' => 'Turned away - `message` says why'];
    return $two
        ? ['200' => $worked + ['schema' => $schema], 'default' => $turned + ['schema' => $failed]]
        : ['200' => $worked + ['content' => [$type => ['schema' => $schema] + ($examples ? ['examples' => $examples] : [])]], 'default' => $turned + ['content' => ['application/json' => ['schema' => $failed]]]];
}

/* The schema of these values: each field any of them has, with its type where they agree on one. $also is for one that isn't a list or an object. */
function openApiShape(array $values, array $also = [])
{
    $shape = function ($values) use ($also) { return (object) openApiShape($values, $also); };
    $types = [];
    foreach ($values as $value) {
        if ($value !== null) {
            $types[gettype($value)] = true;
        }
    }
    if (isset($types['integer'], $types['double'])) {
        unset($types['integer']);
    }
    if (count($types) !== 1) {
        return $types ? [] : ['type' => 'string'] + $also;
    }
    $type = key($types);
    if ($type === 'object') {
        $fields = [];
        foreach (array_filter($values) as $value) {
            foreach ($value as $name => $one) {
                $fields[$name][] = $one;
            }
        }
        return ['type' => 'object'] + ($fields ? ['properties' => array_map($shape, $fields)] : []);
    }
    if ($type === 'array') {
        return ['type' => 'array', 'items' => $shape(array_merge(...array_values(array_filter($values, 'is_array'))))];
    }
    return ['type' => ['integer' => 'integer', 'double' => 'number', 'boolean' => 'boolean', 'string' => 'string'][$type]] + $also;
}
