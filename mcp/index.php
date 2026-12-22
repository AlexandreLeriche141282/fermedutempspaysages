<?php
declare(strict_types=1);

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Accept, MCP-Protocol-Version, Mcp-Session-Id, Last-Event-ID');
header('Access-Control-Expose-Headers: Mcp-Session-Id');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$serverInfo = [
    'name' => 'fr.fermedutempspaysages/paysagiste',
    'title' => 'Ferme du Temps Paysages',
    'version' => '1.0.0',
];

$capabilities = [
    'tools' => new stdClass(),
    'resources' => ['listChanged' => false],
];

$tools = [
    [
        'name' => 'get_business_info',
        'description' => 'Retourne l\'identité, l\'adresse, la zone d\'intervention et les services de Ferme du Temps Paysages.',
        'inputSchema' => [
            'type' => 'object',
            'properties' => new stdClass(),
        ],
    ],
    [
        'name' => 'list_services',
        'description' => 'Liste les prestations paysagères proposées à Amiens, Péronne et dans la Somme.',
        'inputSchema' => [
            'type' => 'object',
            'properties' => new stdClass(),
        ],
    ],
    [
        'name' => 'get_contact_details',
        'description' => 'Retourne le téléphone, l\'e-mail, l\'adresse et l\'URL de contact.',
        'inputSchema' => [
            'type' => 'object',
            'properties' => new stdClass(),
        ],
    ],
];

$resources = [
    [
        'uri' => 'https://fermedutempspaysages.fr/llms.txt',
        'name' => 'llms.txt',
        'mimeType' => 'text/plain',
        'description' => 'Résumé du site pour agents',
    ],
    [
        'uri' => 'https://fermedutempspaysages.fr/index.md',
        'name' => 'Accueil Markdown',
        'mimeType' => 'text/markdown',
    ],
];

function json_response($payload, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function rpc_result($id, $result): array
{
    return ['jsonrpc' => '2.0', 'id' => $id, 'result' => $result];
}

function rpc_error($id, int $code, string $message): array
{
    return ['jsonrpc' => '2.0', 'id' => $id, 'error' => ['code' => $code, 'message' => $message]];
}

function text_result(string $text): array
{
    return ['content' => [['type' => 'text', 'text' => $text]]];
}

function business_text(): string
{
    return "Ferme du Temps Paysages — paysagiste et jardinier à domicile.\n"
        . "Adresse : 1 rue de Génermont, 80320 Fresnes-Mazancourt, France.\n"
        . "Téléphone : 06 47 86 68 21 (+33647866821).\n"
        . "E-mail : augustingarmier@gmail.com.\n"
        . "Zone : Amiens, Péronne, Somme, Aisne et Oise.\n"
        . "Site : https://fermedutempspaysages.fr/\n"
        . "À propos : https://fermedutempspaysages.fr/about\n"
        . "Contact : https://fermedutempspaysages.fr/contact";
}

function services_text(): string
{
    return "Services :\n"
        . "- Création de massifs et plantations\n"
        . "- Taille de haies et élagage\n"
        . "- Entretien de jardins et tonte de pelouse\n"
        . "- Rénovation et reprise de jardins\n"
        . "- Aménagement paysager : https://fermedutempspaysages.fr/creation-amenagement.html\n"
        . "Devis gratuit à domicile.";
}

function contact_text(): string
{
    return "Contact Ferme du Temps Paysages\n"
        . "Téléphone : 06 47 86 68 21\n"
        . "E-mail : augustingarmier@gmail.com\n"
        . "Adresse : 1 rue de Génermont, 80320 Fresnes-Mazancourt\n"
        . "Page contact : https://fermedutempspaysages.fr/contact\n"
        . "Horaires : Lun-Ven 8h-18h, Sam 8h-12h";
}

function handle_rpc(array $req, array $serverInfo, array $capabilities, array $tools, array $resources)
{
    $id = $req['id'] ?? null;
    $method = $req['method'] ?? '';
    $params = $req['params'] ?? [];

    if ($method === '' ) {
        return rpc_error($id, -32600, 'Invalid Request');
    }

    if (!array_key_exists('id', $req)) {
        return null;
    }

    switch ($method) {
        case 'initialize':
        case 'server/discover':
            $protocol = is_array($params) && isset($params['protocolVersion'])
                ? (string) $params['protocolVersion']
                : '2025-06-18';
            return rpc_result($id, [
                'protocolVersion' => $protocol,
                'capabilities' => $capabilities,
                'serverInfo' => $serverInfo,
                'instructions' => 'Serveur MCP public de Ferme du Temps Paysages. Outils en lecture seule pour présenter l\'entreprise, les services et le contact.',
            ]);

        case 'ping':
            return rpc_result($id, new stdClass());

        case 'tools/list':
            return rpc_result($id, ['tools' => $tools]);

        case 'tools/call':
            $name = is_array($params) ? (string) ($params['name'] ?? '') : '';
            if ($name === 'get_business_info') {
                return rpc_result($id, text_result(business_text()));
            }
            if ($name === 'list_services') {
                return rpc_result($id, text_result(services_text()));
            }
            if ($name === 'get_contact_details') {
                return rpc_result($id, text_result(contact_text()));
            }
            return rpc_error($id, -32601, 'Unknown tool');

        case 'resources/list':
            return rpc_result($id, ['resources' => $resources]);

        case 'resources/read':
            $uri = is_array($params) ? (string) ($params['uri'] ?? '') : '';
            if ($uri === 'https://fermedutempspaysages.fr/llms.txt') {
                return rpc_result($id, [
                    'contents' => [[
                        'uri' => $uri,
                        'mimeType' => 'text/plain',
                        'text' => business_text() . "\n\n" . services_text(),
                    ]],
                ]);
            }
            if ($uri === 'https://fermedutempspaysages.fr/index.md') {
                return rpc_result($id, [
                    'contents' => [[
                        'uri' => $uri,
                        'mimeType' => 'text/markdown',
                        'text' => "# Ferme du Temps Paysages\n\n" . business_text(),
                    ]],
                ]);
            }
            return rpc_error($id, -32602, 'Unknown resource');

        default:
            return rpc_error($id, -32601, 'Method not found');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    json_response([
        'name' => $serverInfo['name'],
        'version' => $serverInfo['version'],
        'endpoint' => 'https://fermedutempspaysages.fr/mcp',
        'transport' => 'streamable-http',
        'serverCard' => 'https://fermedutempspaysages.fr/.well-known/mcp/server-card.json',
    ]);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['error' => 'Method not allowed'], 405);
}

$raw = file_get_contents('php://input') ?: '';
$decoded = json_decode($raw, true);

if (!is_array($decoded)) {
    json_response(rpc_error(null, -32700, 'Parse error'), 400);
}

$isBatch = function_exists('array_is_list')
    ? array_is_list($decoded)
    : ($decoded !== [] && array_keys($decoded) === range(0, count($decoded) - 1));

if ($isBatch) {
    $out = [];
    foreach ($decoded as $item) {
        if (!is_array($item)) {
            $out[] = rpc_error(null, -32600, 'Invalid Request');
            continue;
        }
        $handled = handle_rpc($item, $serverInfo, $capabilities, $tools, $resources);
        if ($handled !== null) {
            $out[] = $handled;
        }
    }
    if ($out === []) {
        http_response_code(202);
        exit;
    }
    json_response($out);
}

$handled = handle_rpc($decoded, $serverInfo, $capabilities, $tools, $resources);
if ($handled === null) {
    http_response_code(202);
    exit;
}
json_response($handled);
