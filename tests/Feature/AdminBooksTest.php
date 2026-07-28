<?php

use App\Models\User;
use App\Livewire\AdminBooks;
use Livewire\Livewire;

it('can open add book form', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin);

    Livewire::test(AdminBooks::class)
        ->assertSet('activeForm', false)
        ->call('showCreateForm')
        ->assertSet('activeForm', true);
});
