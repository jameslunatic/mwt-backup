<?php

use App\Models\Models\Barangay;
use App\Models\User;

test('admin barangay index pagination returns Laravel paginator page links', function () {
    $user = User::factory()->create();

    foreach (range(1, 16) as $index) {
        Barangay::create([
            'name' => "Barangay {$index}",
            'slug' => "brgy-{$index}",
            'is_active' => true,
        ]);
    }

    $response = $this->actingAs($user)
        ->withHeaders(['X-Inertia' => 'true'])
        ->get('/admin/barangays?page=2');

    $response->assertStatus(200);
    $response->assertHeader('X-Inertia');
    $response->assertSee('"current_page":2', false);
    $response->assertSee('"from":16', false);
    $response->assertSee('"to":16', false);
    $response->assertSee('"total":16', false);
    $response->assertSee('"prev_page_url"', false);
    $response->assertSee('"next_page_url"', false);
});
