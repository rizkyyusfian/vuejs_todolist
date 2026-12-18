<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TodoTest extends TestCase
{
    use RefreshDatabase;

    public function test_todo_lifecycle(): void
    {
        $this->get('/todolist')->assertOk();
        $this->postJson('/todolist/create', ['content' => 'Audit'])->assertJson(['status' => true]);
        $id = $this->getJson('/todolist/get?search=Audit')->assertJsonCount(1)->json('0.id');
        $this->postJson("/todolist/update/$id", ['content' => 'Updated'])->assertOk();
        $this->postJson("/todolist/getdetail/$id")->assertJson(['content' => 'Updated']);
        $this->postJson("/todolist/delete/$id")->assertOk();
        $this->getJson('/todolist/get')->assertExactJson([]);
    }
}
