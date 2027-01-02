<?php

namespace App\Http\Controllers\Pagination;

use App\Data\Users\UserIndexQueryData;
use App\Services\UserQueryService;
use Inertia\Response;

class PaginationTableController extends PaginationController
{
    public function __invoke(UserIndexQueryData $query, UserQueryService $users): Response
    {
        return $this->render('pagination/Table', $query, $users);
    }
}
