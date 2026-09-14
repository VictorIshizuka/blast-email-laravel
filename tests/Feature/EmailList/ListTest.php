<?php

namespace Tests\Feature\EmailList;

use App\Models\EmailList;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class ListTest extends \Tests\TestCase
{

    public function setUp(): void
    {
        parent::setUp();

        $this->login();
    }

    public function test_need_to_be_autenticated()
    {
        Auth::logout();

        $this->getJson(route('email-list.index'))->assertUnauthorized();

        $this->login();

        $this->getJson(route('email-list.index'))->assertSuccessful();
    }

    public function test_it_should_be_paginate()
    {
        // Arrange
        EmailList::factory()->count(40)->create();

        // Act
        $response = $this->get(route('email-list.index'));

        // Asset
        $response->assertViewHas('emailLists', function ($list) {
            $this->assertInstanceOf(LengthAwarePaginator::class, $list);

            $this->assertCount(5, $list);

            return true;
        });
    }

    public function test_it_should_be_able_to_search_a_list()
    {

        // Arrange
        EmailList::factory()->count(40)->create();

        $list = EmailList::factory()->create([
            'title' => 'My List',
        ]);

        $list2 = EmailList::factory()->create([
            'title' => 'My List 2',
        ]);

        // Act
        $response = $this->get(route('email-list.index', [
            'search' => 'My List 2',
        ]));

        // Asset
        $response->assertViewHas('emailLists', function ($list) use ($list2) {

            $this->assertCount(1, $list);

            $this->assertEquals($list2->title, $list->first()->title);

            $this->assertEquals($list2->id, $list->first()->id);

            return true;
        });
    }
}
