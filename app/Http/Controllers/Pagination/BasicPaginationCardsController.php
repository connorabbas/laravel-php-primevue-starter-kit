<?php

namespace App\Http\Controllers\Pagination;

use App\Data\PaginatedData;
use App\Services\UserQueryService;
use Inertia\Response;

class BasicPaginationCardsController extends PaginationController
{
    public function __invoke(PaginatedData $query, UserQueryService $users): Response
    {
        return $this->render('pagination/basic/Cards', $query, $users);
    }
}
