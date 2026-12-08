<?php

declare(strict_types=1);

namespace app\helpers;

class ListHelper {
    public static function parse(
        array $query,
        array $allowedFilters = [],
        string $defaultSort = 'id',
        string $defaultDir = 'desc',
        int $defaultPerPage = 15,
        int $maxPerPage = 100
    ): array {
        $page = max(1, (int) ($query['page'] ?? 1));
        $perPage = (int) ($query['per_page'] ?? $defaultPerPage);
        if ($perPage <= 0) {
            $perPage = $defaultPerPage;
        }
        $perPage = min($maxPerPage, $perPage);

        $search = trim((string) ($query['q'] ?? ''));
        $sort = trim((string) ($query['sort'] ?? $defaultSort));
        $dir = strtolower(trim((string) ($query['dir'] ?? $defaultDir)));
        if (!in_array($dir, ['asc', 'desc'], true)) {
            $dir = strtolower($defaultDir) === 'asc' ? 'asc' : 'desc';
        }

        $filters = [];
        foreach ($allowedFilters as $key) {
            $val = $query[$key] ?? null;
            if ($val !== null && $val !== '') {
                $filters[$key] = is_string($val) ? trim($val) : $val;
            }
        }

        return [
            'page'     => $page,
            'per_page' => $perPage,
            'offset'   => ($page - 1) * $perPage,
            'q'        => $search,
            'sort'     => $sort,
            'dir'      => $dir,
            'filters'  => $filters,
        ];
    }
}