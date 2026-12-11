<?php

namespace App\Mail;

use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ProjectMediaUploaded extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Project $project,
        public ?string $contactName = null,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Temizlik görselleriniz yüklendi - ' . $this->project->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.project-media-uploaded',
            with: [
                'beforeCount' => $this->project->images()->where('type', 'before')->count(),
                'afterCount' => $this->project->images()->where('type', 'after')->count(),
                'url' => route('musteri.projects.show', $this->project->id),
            ],
        );
    }
}
