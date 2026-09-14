<?php

namespace Tests\Feature\EmailList;

use App\Models\User;
use Illuminate\Http\UploadedFile;

class CreateTest extends \Tests\TestCase
{
    public function setUp(): void
    {
        parent::setUp();

        $this->login();
    }

    public function test_title_should_be_required()
    {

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
        $request = $this->post(route('email-list.store'), $data);

        //assert
        $request->assertSessionHasErrors('title');
    }

    public function test_title_should_not_exceed_255_characters()
    {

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
        $request = $this->post(route('email-list.store'), $data);

        //assert
        $request->assertSessionHasErrors('title');
    }

    public function test_file_should_be_required()
    {

        //arrange
        $data = [
            'title' => 'My Email List',
            'listFile' => null,
        ];

        //act
        $request = $this->post(route('email-list.store'), $data);

        //assert
        $request->assertSessionHasErrors('listFile');
    }

    public function test_it_should_be_able_create_an_email_list()
    {
        // $this->withoutExceptionHandling();

        $user = User::factory()->create();

        $this->actingAs($user);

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
        $request = $this->post(route('email-list.store'), $data);


        //assert
        $request
            ->assertRedirectToRoute('email-list.index');

        $this->assertDatabaseHas('email_lists', [
            'title' => 'My Email List',
        ]);

        $this->assertDatabaseHas('subscribers', [
            'email_list_id' => 1,
            'name' => 'John Doe',
            'email' => 'joe@doe.com'
        ]);
    }
}
