<?php

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;

pest()->use(RefreshDatabase::class);

test('pagination examples require a verified account', function (string $route): void {
    $this->get(route($route))->assertRedirectToRoute('login');

    $this->actingAs(User::factory()->unverified()->create())
        ->get(route($route))
        ->assertRedirectToRoute('verification.notice');
})->with(['pagination.basic.table', 'pagination.basic.cards', 'pagination.table', 'pagination.cards']);

test('pagination examples are forbidden outside local and testing environments', function (): void {
    $this->actingAs(User::factory()->create());
    $this->app->detectEnvironment(fn (): string => 'production');

    $this->get(route('pagination.table'))->assertForbidden();
});

test('the navigation hides pagination examples when access is unavailable', function (): void {
    $this->actingAs(User::factory()->create());
    $this->app->detectEnvironment(fn (): string => 'production');

    $this->get(route('dashboard'))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page->where('showPaginationExamples', false));
});

test('basic pagination renders each view with page controls only', function (string $name, string $view): void {
    $viewer = User::factory()->create();
    $this->actingAs($viewer);

    $this->get(route($name, ['sort' => 'oldest', 'search' => 'ignored']))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component($view)
            ->where('query', ['page' => 1, 'perPage' => 10])
            ->where('showPaginationExamples', true)
            ->where('users.total', 1)
            ->where('users.data.0.id', $viewer->id)
            ->where('users.current_page', 1)
            ->missing('userFilterOptions'));
})->with([
    'table' => ['pagination.basic.table', 'pagination/basic/Table'],
    'cards' => ['pagination.basic.cards', 'pagination/basic/Cards'],
]);

test('a page past the end returns the last page and reports the effective query', function (): void {
    $this->actingAs(User::factory()->create(['created_at' => '2024-01-02']));
    User::factory(12)->sequence(fn (Sequence $sequence) => [
        'email' => "user-{$sequence->index}@pagination.example",
        'created_at' => '2024-01-01 12:00:00',
    ])->create();

    $this->get(route('pagination.basic.table', ['page' => PHP_INT_MAX]))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('pagination/basic/Table')
            ->where('query.page', 2)
            ->where('query.perPage', 10)
            ->where('users.current_page', 2)
            ->where('users.last_page', 2)
            ->where('users.per_page', 10)
            ->where('users.from', 11)
            ->where('users.to', 13)
            ->where('users.total', 13)
            ->where('users.data.0.email', 'user-9@pagination.example')
            ->has('users.data', 3));
});

test('advanced pages include ordinary seeded users and filter options', function (string $name, string $view): void {
    $this->actingAs(User::factory()->create(['name' => 'Viewer', 'created_at' => '2024-01-01']));
    $user = User::factory()->create(['name' => 'Example', 'email' => 'ordinary@example.com', 'created_at' => '2024-01-02']);

    $this->get(route($name))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component($view)
            ->where('query.sort', 'newest')
            ->where('query.verified', null)
            ->where('query.userIds', null)
            ->where('users.total', 2)
            ->where('users.data.0.id', $user->id)
            ->missing('users.data.0.password')
            ->has('userFilterOptions', 2)
            ->where('userFilterOptions.0.value', (string) $user->id)
            ->reloadOnly(['users', 'query'], fn (AssertableInertia $partial) => $partial
                ->has('users')
                ->has('query')
                ->missing('userFilterOptions')));
})->with([
    'table' => ['pagination.table', 'pagination/Table'],
    'cards' => ['pagination.cards', 'pagination/Cards'],
]);

test('search is trimmed and grouped with selected IDs and verification filters', function (): void {
    $this->actingAs(User::factory()->create());
    $matching = User::factory()->unverified()->create(['name' => 'Needle', 'email' => 'matching@pagination.example']);
    $ignored = User::factory()->create(['email' => 'verified-needle@pagination.example']);
    User::factory()->unverified()->create(['email' => 'needle@example.com']);
    User::factory()->unverified()->create(['email' => 'excluded-needle@pagination.example']);

    $this->get(route('pagination.table', [
        'search' => '  Needle  ',
        'verified' => '0',
        'userIds' => [$matching->id, $ignored->id],
        'perPage' => 1,
        'sort' => 'email_desc',
    ]))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->where('query.search', 'Needle')
            ->where('query.verified', false)
            ->where('query.userIds', [(string) $matching->id, (string) $ignored->id])
            ->where('query.sort', 'email_desc')
            ->where('users.total', 1)
            ->where('users.data.0.id', $matching->id)
            ->where('users.data.0.emailVerifiedAt', null)
            ->where('users.first_page_url', fn (string $url): bool => str_contains($url, 'verified=0')));
});

test('an ordinary user can be selected by ID', function (): void {
    $account = User::factory()->create();
    $selected = User::factory()->create(['email' => 'ordinary@example.com']);

    $this->actingAs($account)
        ->get(route('pagination.cards', ['userIds' => [$selected->id]]))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->where('users.total', 1)
            ->where('users.data.0.id', $selected->id));
});

test('advanced examples use the shared name-or-email filter', function (string $route): void {
    $this->actingAs(User::factory()->create(['name' => 'Viewer', 'email' => 'viewer@example.com']));
    $nameMatch = User::factory()->create(['name' => 'Alex Doe', 'email' => 'doe@example.com']);
    $emailMatch = User::factory()->create(['name' => 'Office Manager', 'email' => 'alex@example.com']);

    $this->get(route($route, ['search' => ' Alex ', 'name' => 'ignored', 'email' => 'ignored', 'sort' => 'email_asc']))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->where('query.search', 'Alex')
            ->missing('query.name')
            ->missing('query.email')
            ->where('users.total', 2)
            ->where('users.data.0.id', $emailMatch->id)
            ->where('users.data.1.id', $nameMatch->id));
})->with(['pagination.table', 'pagination.cards']);

test('advanced pagination rejects malformed query values', function (array $query, string $error): void {
    $this->actingAs(User::factory()->create())
        ->from(route('pagination.table'))
        ->get(route('pagination.table', $query))
        ->assertRedirectToRoute('pagination.table')
        ->assertSessionHasErrors($error);
})->with([
    'invalid page' => [['page' => 0], 'page'],
    'invalid size' => [['perPage' => 101], 'perPage'],
    'long search' => [['search' => str_repeat('a', 101)], 'search'],
    'invalid boolean' => [['verified' => 'maybe'], 'verified'],
    'invalid sort' => [['sort' => 'unknown'], 'sort'],
    'invalid date' => [['verifiedAt' => '2024-02-30'], 'verifiedAt'],
    'future creation date' => [['createdFrom' => '9999-01-01'], 'createdFrom'],
    'reversed dates' => [['createdFrom' => '2024-01-02', 'createdUntil' => '2024-01-01'], 'createdUntil'],
    'invalid IDs' => [['userIds' => ['abc']], 'userIds.0'],
    'missing ID' => [['userIds' => [99999]], 'userIds.0'],
    'non-list IDs' => [['userIds' => ['key' => 1]], 'userIds'],
    'too many IDs' => [['userIds' => range(1, 21)], 'userIds'],
]);

test('basic pagination validates the page size', function (): void {
    $this->actingAs(User::factory()->create())
        ->from(route('pagination.basic.cards'))
        ->get(route('pagination.basic.cards', ['perPage' => -1]))
        ->assertRedirectToRoute('pagination.basic.cards')
        ->assertSessionHasErrors('perPage');
});

test('selected IDs must be distinct', function (): void {
    $this->actingAs(User::factory()->create());
    $user = User::factory()->create(['email' => 'demo@pagination.example']);

    $this->from(route('pagination.table'))
        ->get(route('pagination.table', ['userIds' => [$user->id, $user->id]]))
        ->assertRedirectToRoute('pagination.table')
        ->assertSessionHasErrors('userIds.0');
});

test('date filters include the entire requested day and accept one-sided ranges', function (array $query, array $expected): void {
    $this->actingAs(User::factory()->create([
        'email' => 'viewer@example.com',
        'created_at' => '2024-05-04 00:00:00',
        'email_verified_at' => '2024-05-04 00:00:00',
    ]));
    foreach ([
        'before' => '2024-05-01 23:59:59',
        'start' => '2024-05-02 00:00:00',
        'end' => '2024-05-02 23:59:59',
        'after' => '2024-05-03 00:00:00',
    ] as $name => $timestamp) {
        User::factory()->create([
            'email' => "{$name}@pagination.example",
            'created_at' => $timestamp,
            'email_verified_at' => $timestamp,
        ]);
    }

    $this->get(route('pagination.cards', [...$query, 'sort' => 'oldest']))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->has('users.data', count($expected))
            ->where('users.data', fn ($users): bool => collect($users)->pluck('email')->all() === $expected));
})->with([
    'verification day' => [['verifiedAt' => '2024-05-02'], ['start@pagination.example', 'end@pagination.example']],
    'closed range' => [['createdFrom' => '2024-05-02', 'createdUntil' => '2024-05-02'], ['start@pagination.example', 'end@pagination.example']],
    'start only' => [['createdFrom' => '2024-05-02'], ['start@pagination.example', 'end@pagination.example', 'after@pagination.example', 'viewer@example.com']],
    'end only' => [['createdUntil' => '2024-05-02'], ['before@pagination.example', 'start@pagination.example', 'end@pagination.example']],
]);

test('all sort choices order users with a stable ID tie-breaker', function (string $sort, int $first, int $second): void {
    $this->actingAs(User::factory()->create(['name' => 'Viewer']));
    $users = User::factory(3)->sequence(
        ['name' => 'Alan', 'email' => 'z@pagination.example', 'created_at' => '2024-01-02'],
        ['name' => 'Alan', 'email' => 'a@pagination.example', 'created_at' => '2024-01-02'],
        ['name' => 'Zoe', 'email' => 'm@pagination.example', 'created_at' => '2024-01-01'],
    )->create();

    $this->get(route('pagination.table', ['sort' => $sort, 'perPage' => 100, 'userIds' => $users->modelKeys()]))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->where('query.perPage', 100)
            ->where('users.data.0.id', $users[$first]->id)
            ->where('users.data.1.id', $users[$second]->id));
})->with([
    ['newest', 0, 1],
    ['oldest', 2, 0],
    ['name_asc', 0, 1],
    ['name_desc', 2, 0],
    ['email_asc', 1, 2],
    ['email_desc', 0, 2],
]);
