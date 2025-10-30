<?php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;

class UserFilter implements FilterContract
{

    public function apply(Builder $builder): Builder
    {
        return $builder->when(request()->filled('search'), function (Builder $builder) {
            $builder->where('name', 'like', '%' . request('search') . '%');
        });
    }
}
