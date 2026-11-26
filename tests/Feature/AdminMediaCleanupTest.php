<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\Setting;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminMediaCleanupTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public_direct');
    }

    public function test_media_used_as_team_member_photo_cannot_be_deleted(): void
    {
        $media = $this->storedMedia('team/photo.jpg');
        TeamMember::create(['role_fr' => 'Responsable', 'role_en' => 'Head', 'photo' => $media->path]);

        $this->actingAs(User::factory()->create())
            ->delete(route('admin.media.destroy', $media))
            ->assertSessionHas('error');

        $this->assertModelExists($media);
        Storage::disk('public_direct')->assertExists($media->path);
    }

    public function test_media_used_as_setting_image_cannot_be_deleted(): void
    {
        $media = $this->storedMedia('branding/logo.jpg');
        Setting::set('logo_image', $media->path);

        $this->actingAs(User::factory()->create())
            ->delete(route('admin.media.destroy', $media))
            ->assertSessionHas('error');

        $this->assertModelExists($media);
    }

    public function test_deleting_a_team_member_removes_its_unused_photo(): void
    {
        $media = $this->storedMedia('team/photo.jpg');
        $member = TeamMember::create(['role_fr' => 'Responsable', 'role_en' => 'Head', 'photo' => $media->path]);

        $this->actingAs(User::factory()->create())
            ->delete(route('admin.members.destroy', $member))
            ->assertRedirect(route('admin.members.index'));

        $this->assertModelMissing($member);
        $this->assertModelMissing($media);
        Storage::disk('public_direct')->assertMissing($media->path);
    }

    public function test_replacing_a_team_member_photo_removes_the_previous_one(): void
    {
        $previous = $this->storedMedia('team/old.jpg');
        $member = TeamMember::create(['role_fr' => 'Responsable', 'role_en' => 'Head', 'photo' => $previous->path]);

        $this->actingAs(User::factory()->create())
            ->put(route('admin.members.update', $member), [
                'role_fr' => 'Responsable',
                'role_en' => 'Head',
                'photo' => UploadedFile::fake()->image('new.jpg'),
            ])
            ->assertRedirect(route('admin.members.index'));

        $this->assertNotSame($previous->path, $member->fresh()->photo);
        $this->assertModelMissing($previous);
        Storage::disk('public_direct')->assertMissing($previous->path);
        Storage::disk('public_direct')->assertExists($member->fresh()->photo);
    }

    private function storedMedia(string $path): Media
    {
        Storage::disk('public_direct')->put($path, 'image');

        return Media::create(['name' => basename($path), 'path' => $path, 'mime_type' => 'image/jpeg', 'size' => 5]);
    }
}
