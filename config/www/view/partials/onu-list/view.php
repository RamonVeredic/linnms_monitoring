<?php

declare(strict_types=1);

const ONU_LIST_PAGE_SIZES = [50, 100, 500, 1000];

function onu_list_row_reference(int $onuId): string
{
    return hash_hmac('sha256', 'onu-list:' . $onuId, route_token_key());
}

function onu_list_filters_from_request(?array $request = null): array
{
    $request ??= $_GET;
    $status = strtolower(trim((string)($request['status'] ?? '')));
    if (!in_array($status, ['online', 'down', 'powerdown', 'loss', 'problem'], true)) $status = '';

    $oltRaw = $request['olt'] ?? null;
    $olt = function_exists('valid_nonzero_id')
        ? valid_nonzero_id($oltRaw)
        : ((is_numeric($oltRaw) && (int)$oltRaw > 0) ? (int)$oltRaw : null);

    $q = trim((string)($request['q'] ?? ''));
    $q = function_exists('mb_substr') ? mb_substr($q, 0, 100) : substr($q, 0, 100);

    $pon = trim((string)($request['pon'] ?? ''));
    $pon = function_exists('mb_substr') ? mb_substr($pon, 0, 120) : substr($pon, 0, 120);

    $perPage = filter_var($request['per'] ?? null, FILTER_VALIDATE_INT);
    if (!in_array($perPage, ONU_LIST_PAGE_SIZES, true)) $perPage = ONU_LIST_PAGE_SIZES[0];

    return [
        'per' => $perPage,
        'olt' => $olt,
        'source' => function_exists('valid_olt_source') ? valid_olt_source($request['source'] ?? null) : null,
        'pon' => $pon,
        'status' => $status,
        'q' => $q,
    ];
}

function onu_list_filter_url(array $filters, int $page = 1, string $fragment = ''): string
{
    $params = array_filter([
        'page' => 'onus',
        'olt' => isset($filters['olt']) && $filters['olt'] !== null ? (int)$filters['olt'] : null,
        'pon' => trim((string)($filters['pon'] ?? '')) !== '' ? (string)$filters['pon'] : null,
        'status' => trim((string)($filters['status'] ?? '')) !== '' ? (string)$filters['status'] : null,
        'q' => trim((string)($filters['q'] ?? '')) !== '' ? (string)$filters['q'] : null,
        'source' => $filters['source'] ?? null,
        'per' => ($filters['per'] ?? ONU_LIST_PAGE_SIZES[0]) !== ONU_LIST_PAGE_SIZES[0] ? $filters['per'] : null,
        'p' => $page > 1 ? $page : null,
    ], static fn($v): bool => $v !== null && $v !== '');
    return public_page_url('onus', $params, $fragment);
}
