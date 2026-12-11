<?php

namespace Tests\Feature;

use App\Filament\Resources\Projects\Pages\EditProject;
use App\Mail\ProjectMediaUploaded;
use App\Models\Hotel;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class NotifyCustomerTest extends TestCase
{
    use RefreshDatabase;

    private function makeProject(array $contacts, bool $withImages = true): Project
    {
        $hotel = Hotel::create(['name' => 'Test Otel ' . uniqid(), 'contacts' => $contacts]);

        $project = Project::create([
            'hotel_id' => $hotel->id,
            'title' => 'Mutfak Bacası Temizliği',
            'work_date' => '2026-10-10',
            'status' => 'completed',
            'frequency_days' => 60,
            'reminder_days_before' => 7,
            'reminder_active' => false,
        ]);

        if ($withImages) {
            ProjectImage::create(['project_id' => $project->id, 'image_path' => 'project_images/a.jpg', 'type' => 'before']);
            ProjectImage::create(['project_id' => $project->id, 'image_path' => 'project_images/b.jpg', 'type' => 'after']);
        }

        return $project;
    }

    private function actingAsAdmin(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
    }

    public function test_notify_action_sends_mail_to_each_contact_with_valid_email(): void
    {
        Mail::fake();
        $this->actingAsAdmin();

        $project = $this->makeProject([
            ['name' => 'Ayşe Yılmaz', 'email' => 'ayse@otel.com'],
            ['name' => 'Mehmet Kaya', 'email' => 'mehmet@otel.com'],
            ['name' => 'Mailsiz Yetkili', 'email' => null],
            ['name' => 'Tekrar', 'email' => 'AYSE@otel.com'],
        ]);

        Livewire::test(EditProject::class, ['record' => $project->getRouteKey()])
            ->callAction('notifyCustomer');

        Mail::assertSent(ProjectMediaUploaded::class, 2);
        Mail::assertSent(ProjectMediaUploaded::class, fn($mail) => $mail->hasTo('ayse@otel.com'));
        Mail::assertSent(ProjectMediaUploaded::class, fn($mail) => $mail->hasTo('mehmet@otel.com'));
        $this->assertNotNull($project->fresh()->notified_at);
    }

    public function test_notify_action_is_disabled_without_contact_emails_or_images(): void
    {
        $this->actingAsAdmin();

        $noContacts = $this->makeProject([['name' => 'Mailsiz', 'email' => '']]);
        Livewire::test(EditProject::class, ['record' => $noContacts->getRouteKey()])
            ->assertActionDisabled('notifyCustomer');

        $noImages = $this->makeProject([['name' => 'Ayşe', 'email' => 'ayse@otel.com']], withImages: false);
        Livewire::test(EditProject::class, ['record' => $noImages->getRouteKey()])
            ->assertActionDisabled('notifyCustomer');
    }

    public function test_mail_renders_project_details_and_panel_link(): void
    {
        $project = $this->makeProject([['name' => 'Ayşe', 'email' => 'ayse@otel.com']]);

        $html = (new ProjectMediaUploaded($project, 'Ayşe'))->render();

        $this->assertStringContainsString('Merhaba Ayşe', $html);
        $this->assertStringContainsString('Mutfak Bacası Temizliği', $html);
        $this->assertStringContainsString('10.10.2026', $html);
        $this->assertStringContainsString(route('musteri.projects.show', $project->id), $html);
    }
}
