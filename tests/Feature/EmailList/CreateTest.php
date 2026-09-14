<?php

use App\Models\User;
use Illuminate\Http\UploadedFile;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\post;

beforeEach(function () {
    login();
});

test('title should be required', function () {
    //arrange
    $data = [
        'title' => '',
        'listFile' => UploadedFile::fake()->createWithContent(
            'sample_names.csv',
            <<<'CSV'
                Name,Email
                John Doe,joe@doe.com
                CSV
        ),
    ];

    //act
    $request = post(route('email-list.store'), $data);

    //assert
    $request->assertSessionHasErrors('title');
});

test('title should not exceed 255 characters', function () {
    //arrange
    $data = [
        'title' => str_repeat('a', 256),
        'listFile' => UploadedFile::fake()->createWithContent(
            'sample_names.csv',
            <<<'CSV'
                Name,Email
                John Doe,
                CSV
        ),
    ];

    //act
    $request = post(route('email-list.store'), $data);

    //assert
    $request->assertSessionHasErrors('title');
});

test('file should be required', function () {
    //arrange
    $data = [
        'title' => 'My Email List',
        'listFile' => null,
    ];

    //act
    $request = post(route('email-list.store'), $data);

    //assert
    $request->assertSessionHasErrors('listFile');
});

test('it should be able create an email list', function () {
    // $this->withoutExceptionHandling();
    $user = User::factory()->create();

    actingAs($user);

    //arrange
    $data = [
        'title' => 'My Email List',
        'listFile' => UploadedFile::fake()->createWithContent(
            'sample_names.csv',
            <<<'CSV'
                Name,Email
                John Doe,joe@doe.com
                CSV
        ),
    ];

    //act
    $request = post(route('email-list.store'), $data);

    //assert
    $request
        ->assertRedirectToRoute('email-list.index');

    assertDatabaseHas('email_lists', [
        'title' => 'My Email List',
    ]);

    assertDatabaseHas('subscribers', [
        'email_list_id' => 1,
        'name' => 'John Doe',
        'email' => 'joe@doe.com'
    ]);
});
