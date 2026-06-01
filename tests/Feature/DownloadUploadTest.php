<?php

use App\Models\Models\Download;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

it('allows valid downloads with server-side mime validation', function () {
    Storage::fake('local');

    $user = User::factory()->create();
    $file = UploadedFile::fake()->createWithContent('test-document.pdf', '%PDF-1.4 example pdf content');

    $response = actingAs($user)->post(route('admin.downloads.store'), [
        'title' => 'Test Document',
        'status' => 'published',
        'attached_file' => $file,
    ]);

    $response->assertRedirect(route('admin.downloads.index'));
    $download = Download::first();

    expect($download)->not->toBeNull();
    expect($download->title)->toBe('Test Document');
    expect($download->file['mime_type'])->toBe('application/pdf');
    expect($download->file['original_name'])->toBe('test-document.pdf');
    Storage::disk('local')->assertExists($download->file['path']);
});

it('rejects image files renamed with disallowed executable extensions', function () {
    Storage::fake('local');

    $user = User::factory()->create();
    $file = UploadedFile::fake()->image('malicious.exe');

    $response = actingAs($user)->post(route('admin.downloads.store'), [
        'title' => 'Malicious File',
        'status' => 'published',
        'attached_file' => $file,
    ]);

    $response->assertSessionHasErrors('attached_file');
    expect(Download::count())->toBe(0);
});

it('rejects disallowed content types even when extension suggests inline preview', function () {
    Storage::fake('local');

    $user = User::factory()->create();
    $file = UploadedFile::fake()->createWithContent('payload.html', '<script>alert(1)</script>');

    $response = actingAs($user)->post(route('admin.downloads.store'), [
        'title' => 'Bad Payload',
        'status' => 'published',
        'attached_file' => $file,
    ]);

    $response->assertSessionHasErrors('attached_file');
    expect(Download::count())->toBe(0);
});
