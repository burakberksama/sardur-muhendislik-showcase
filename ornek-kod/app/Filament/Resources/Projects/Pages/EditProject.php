<?php

namespace App\Filament\Resources\Projects\Pages;

use App\Filament\Resources\Projects\ProjectResource;
use App\Mail\ProjectMediaUploaded;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EditProject extends EditRecord
{
    protected static string $resource = ProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('notifyCustomer')
                ->label('Müşteriye Bildir')
                ->icon('heroicon-o-envelope')
                ->color('success')
                ->requiresConfirmation()
                ->modalHeading('Müşteriye mail gönderilsin mi?')
                ->modalDescription(function () {
                    $emails = $this->record->notificationContacts()->pluck('email')->implode(', ');
                    $description = 'Görsellerin yüklendiğine dair mail şu adreslere gönderilecek: ' . $emails;

                    if ($this->record->notified_at) {
                        $description .= ' — Bu temizlik için ' . $this->record->notified_at->format('d.m.Y H:i') . ' tarihinde zaten mail gönderildi.';
                    }

                    return $description;
                })
                ->modalSubmitActionLabel('Gönder')
                ->disabled(fn() => $this->record->notificationContacts()->isEmpty() || !$this->record->images()->exists())
                ->tooltip(function () {
                    if ($this->record->notificationContacts()->isEmpty()) {
                        return 'Otelin yetkili kişilerinde e-posta adresi yok.';
                    }
                    if (!$this->record->images()->exists()) {
                        return 'Önce görsel yükleyin.';
                    }
                    return $this->record->notified_at
                        ? 'Son bildirim: ' . $this->record->notified_at->format('d.m.Y H:i')
                        : null;
                })
                ->action(function () {
                    $contacts = $this->record->notificationContacts();
                    $failed = [];

                    foreach ($contacts as $contact) {
                        try {
                            Mail::to($contact['email'], $contact['name'] ?? null)
                                ->send(new ProjectMediaUploaded($this->record, $contact['name'] ?? null));
                        } catch (\Throwable $e) {
                            Log::error('Müşteri bildirim maili gönderilemedi', [
                                'project_id' => $this->record->id,
                                'email' => $contact['email'],
                                'error' => $e->getMessage(),
                            ]);
                            $failed[] = $contact['email'];
                        }
                    }

                    $sentCount = $contacts->count() - count($failed);

                    if ($sentCount > 0) {
                        $this->record->update(['notified_at' => now()]);
                    }

                    if (empty($failed)) {
                        Notification::make()
                            ->title('Mail gönderildi')
                            ->body($sentCount . ' yetkili kişiye bildirim gönderildi.')
                            ->success()
                            ->send();
                    } else {
                        Notification::make()
                            ->title('Bazı mailler gönderilemedi')
                            ->body('Gönderilemeyen adresler: ' . implode(', ', $failed) . '. Mail ayarlarını kontrol edin.')
                            ->danger()
                            ->persistent()
                            ->send();
                    }
                }),

            DeleteAction::make(),
        ];
    }
}
