<?php

use App\Models\EmailList;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

use function Pest\Laravel\get;
use function Pest\Laravel\getJson;

beforeEach(function () {
    login();
});

test('need to be autenticated', function () {
    Auth::logout();

    getJson(route('email-list.index'))->assertUnauthorized();

    login();

    getJson(route('email-list.index'))->assertSuccessful();
});

test('it should be paginate', function () {
    // Arrange
    EmailList::factory()->count(40)->create();

    // Act
    $response = get(route('email-list.index'));

    // Asset
    $response->assertViewHas('emailLists', function ($list) {
        expect($list)->toBeInstanceOf(LengthAwarePaginator::class);

        expect($list)->toHaveCount(5);

        return true;
    });
});

test('it should be able to search a list', function () {
    // Arrange
    EmailList::factory()->count(40)->create();

    $list = EmailList::factory()->create([
        'title' => 'My List',
    ]);

    $list2 = EmailList::factory()->create([
        'title' => 'My List 2',
    ]);

    // Act
    $response = get(route('email-list.index', [
        'search' => 'My List 2',
    ]));

    // Asset
    $response->assertViewHas('emailLists', function ($list) use ($list2) {

        expect($list)->toHaveCount(1);

        expect($list->first()->title)->toEqual($list2->title);

        expect($list->first()->id)->toEqual($list2->id);

        return true;
    });
});
