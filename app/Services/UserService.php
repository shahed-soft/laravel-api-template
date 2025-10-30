<?php

namespace App\Services;

use App\Filters\UserFilter;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

class UserService
{

    public function getUserList(int $perPage = 10): LengthAwarePaginator
    {
        $filteredUserQuery = (new UserFilter())->apply(User::query());

        return $filteredUserQuery
            ->latest('id')
            ->paginate($perPage);
    }
}
