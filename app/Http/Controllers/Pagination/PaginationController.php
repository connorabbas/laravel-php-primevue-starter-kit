<?php

namespace App\Http\Controllers\Pagination;

use App\Data\PaginatedData;
use App\Data\UserData;
use App\Data\Users\UserIndexQueryData;
use App\Http\Controllers\Controller;
use App\Services\UserQueryService;
use Illuminate\Pagination\LengthAwarePaginator;
use Inertia\Inertia;
use Inertia\Response;

abstract class PaginationController extends Controller
{
    protected function render(string $page, PaginatedData|UserIndexQueryData $query, UserQueryService $users): Response
    {
        /** @var LengthAwarePaginator<int, UserData>|null $paginator */
        $paginator = null;
        $paginate = static function () use (&$paginator, $users, $query): LengthAwarePaginator {
            return $paginator ??= $users->paginate($query);
        };

        return Inertia::render($page, [
            'users' => $paginate,
            'query' => fn (): PaginatedData|UserIndexQueryData => clone($query, ['page' => $paginate()->currentPage()]),
            ...($query instanceof UserIndexQueryData ? ['userFilterOptions' => $users->filterOptions(...)] : []),
        ]);
    }
}
