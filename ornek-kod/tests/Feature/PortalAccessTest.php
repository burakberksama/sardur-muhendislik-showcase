<?php

namespace Tests\Feature;

use App\Models\Hotel;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalAccessTest extends TestCase
{
    use RefreshDatabase;

    private array $createdFiles = [];

    protected function tearDown(): void
    {
        foreach ($this->createdFiles as $file) {
            @unlink($file);
        }
        parent::tearDown();
    }

    private function makeProjectWithImage(Hotel $hotel): array
    {
        $project = Project::create([
            'hotel_id' => $hotel->id,
            'title' => 'Davlumbaz Temizliği',
            'work_date' => '2026-10-10',
            'status' => 'completed',
            'frequency_days' => 60,
            'reminder_days_before' => 7,
            'reminder_active' => false,
        ]);

        $relative = 'project_images/test-' . uniqid() . '.jpg';
        $absolute = storage_path('app/public/' . $relative);
        @mkdir(dirname($absolute), 0755, true);
        file_put_contents($absolute, 'test');
        $this->createdFiles[] = $absolute;

        $image = ProjectImage::create(['project_id' => $project->id, 'image_path' => $relative, 'type' => 'after']);

        return [$project, $image];
    }

    private function customerOf(?Hotel $hotel): User
    {
        return User::factory()->create(['role' => 'hotel_manager', 'hotel_id' => $hotel?->id]);
    }

    public function test_customer_sees_only_own_hotels_projects(): void
    {
        $own = Hotel::create(['name' => 'Otel A']);
        $other = Hotel::create(['name' => 'Otel B']);
        [$ownProject] = $this->makeProjectWithImage($own);
        [$otherProject] = $this->makeProjectWithImage($other);

        $this->actingAs($this->customerOf($own))
            ->get(route('musteri.projects.index'))
            ->assertOk()
            ->assertViewHas('projects', fn ($projects) => $projects->pluck('id')->all() === [$ownProject->id]);
    }

    public function test_customer_cannot_open_or_download_another_hotels_project(): void
    {
        $own = Hotel::create(['name' => 'Otel A']);
        $other = Hotel::create(['name' => 'Otel B']);
        [$otherProject, $otherImage] = $this->makeProjectWithImage($other);

        $this->actingAs($this->customerOf($own));

        $this->get(route('musteri.projects.show', $otherProject->id))->assertNotFound();
        $this->get(route('musteri.projects.downloadImage', $otherImage->id))->assertNotFound();
        $this->get(route('musteri.projects.downloadAll', $otherProject->id))->assertNotFound();
    }

    public function test_user_without_hotel_sees_nothing(): void
    {
        $hotel = Hotel::create(['name' => 'Otel A']);
        [$project] = $this->makeProjectWithImage($hotel);

        $this->actingAs($this->customerOf(null));

        $this->get(route('musteri.projects.index'))
            ->assertOk()
            ->assertViewHas('projects', fn ($projects) => $projects->isEmpty());
        $this->get(route('musteri.projects.show', $project->id))->assertNotFound();
    }

    public function test_zip_is_built_outside_public_storage_with_the_usual_name(): void
    {
        $hotel = Hotel::create(['name' => 'Otel A']);
        [$project] = $this->makeProjectWithImage($hotel);

        $response = $this->actingAs($this->customerOf($hotel))
            ->get(route('musteri.projects.downloadAll', $project->id));

        $response->assertOk();
        $response->assertDownload('proje-' . $project->id . '-fotograflar.zip');
        $this->assertStringStartsWith(storage_path('app/private/temp/'), $response->baseResponse->getFile()->getPathname());
        $this->assertFileDoesNotExist(storage_path('app/public/temp/proje-' . $project->id . '-fotograflar.zip'));
    }

    public function test_guest_is_sent_to_login(): void
    {
        $this->get(route('musteri.projects.index'))->assertRedirect(route('login'));
    }
}
