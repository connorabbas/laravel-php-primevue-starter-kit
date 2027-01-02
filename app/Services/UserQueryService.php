<?php

namespace App\Services;

use App\Data\FilterOptionData;
use App\Data\PaginatedData;
use App\Data\UserData;
use App\Data\Users\UserIndexQueryData;
use App\Enums\UserSort;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

final class UserQueryService
{
    /** @return LengthAwarePaginator<int, UserData> */
    public function paginate(PaginatedData|UserIndexQueryData $query): LengthAwarePaginator
    {
        $users = User::query();

        if ($query instanceof UserIndexQueryData) {
            $this->applyFilters($users, $query);
        }

        $sort = $query instanceof UserIndexQueryData ? $query->sort : UserSort::Newest;
        [$column, $direction] = $sort->orderBy();
        $total = $users->count();
        $lastPage = max(1, (int) ceil($total / $query->perPage));

        return $users->orderBy($column, $direction)
            ->orderBy('users.id')
            ->paginate(perPage: $query->perPage, page: min($query->page, $lastPage), total: $total)
            ->through(UserData::fromModel(...))
            ->appends($query->toArray());
    }

    /** @return list<FilterOptionData> */
    public function filterOptions(): array
    {
        return array_values(User::query()
            ->orderBy('name')
            ->orderBy('id')
            ->limit(100)
            ->get(['id', 'name', 'email'])
            ->map(fn (User $user): FilterOptionData => new FilterOptionData((string) $user->id, "{$user->name} ({$user->email})"))
            ->all());
    }

    /** @param Builder<User> $users */
    private function applyFilters(Builder $users, UserIndexQueryData $query): void
    {
        if ($query->search !== null) {
            $search = "%{$query->search}%";
            $users->where(fn (Builder $users) => $users
                ->whereLike('users.name', $search)
                ->orWhereLike('users.email', $search));
        }

        if ($query->userIds !== null) {
            $users->whereIn('users.id', array_map(intval(...), $query->userIds));
        }

        if ($query->verified !== null) {
            $users->whereNull('users.email_verified_at', not: $query->verified);
        }

        if ($query->verifiedAt !== null) {
            $day = CarbonImmutable::parse($query->verifiedAt)->startOfDay();
            $users->where('users.email_verified_at', '>=', $day)
                ->where('users.email_verified_at', '<', $day->addDay());
        }

        if ($query->createdFrom !== null) {
            $users->where('users.created_at', '>=', CarbonImmutable::parse($query->createdFrom)->startOfDay());
        }

        if ($query->createdUntil !== null) {
            $users->where('users.created_at', '<', CarbonImmutable::parse($query->createdUntil)->startOfDay()->addDay());
        }
    }
}
