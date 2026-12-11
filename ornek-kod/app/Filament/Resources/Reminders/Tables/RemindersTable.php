<?php

namespace App\Filament\Resources\Reminders\Tables;

use App\Models\Project;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class RemindersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->query(
                Project::query()
                    ->withActiveReminders()
                    ->with('hotel')
            )
            ->columns([
                TextColumn::make('hotel.name')
                    ->label('Otel')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('title')
                    ->label('Hizmet')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('work_date')
                    ->label('Son Temizlik')
                    ->date('d.m.Y')
                    ->sortable(),

                TextColumn::make('next_service_date')
                    ->label('Sonraki Temizlik')
                    ->date('d.m.Y')
                    ->sortable()
                    ->color(fn(Project $record): string => $record->reminder_status_color),

                TextColumn::make('days_until_next_service')
                    ->label('Kalan Süre')
                    ->getStateUsing(fn(Project $record): string => $record->reminder_status_text)
                    ->badge()
                    ->color(fn(Project $record): string => $record->reminder_status_color),

                TextColumn::make('frequency_months')
                    ->label('Periyot')
                    ->formatStateUsing(fn(int $state): string => $state . ' ay')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Filter::make('overdue')
                    ->label('Gecikmiş')
                    ->query(fn(Builder $query) => $query->where('next_service_date', '<', today())),

                Filter::make('this_week')
                    ->label('Bu Hafta')
                    ->query(fn(Builder $query) => $query
                        ->where('next_service_date', '>=', today())
                        ->where('next_service_date', '<=', now()->addDays(7))),

                Filter::make('this_month')
                    ->label('Bu Ay')
                    ->query(fn(Builder $query) => $query
                        ->where('next_service_date', '>=', today())
                        ->where('next_service_date', '<=', now()->addDays(30))),

                SelectFilter::make('hotel_id')
                    ->label('Otel')
                    ->relationship('hotel', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                Action::make('complete')
                    ->label('Temizlik Yapıldı')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Temizlik Tamamlandı')
                    ->modalDescription('Bu temizlik tamamlandı olarak işaretlenecek ve sonraki temizlik tarihi güncellenecek.')
                    ->modalSubmitActionLabel('Evet, Tamamlandı')
                    ->action(function (Project $record): void {
                        $record->completeAndScheduleNext();

                        Notification::make()
                            ->title('Temizlik tamamlandı!')
                            ->body('Sonraki temizlik tarihi: ' . $record->next_service_date->format('d.m.Y'))
                            ->success()
                            ->send();
                    }),

                Action::make('edit_project')
                    ->label('Projeyi Düzenle')
                    ->icon('heroicon-o-pencil')
                    ->url(fn(Project $record) => route('filament.admin.resources.projects.edit', $record)),
            ])
            ->defaultSort('next_service_date', 'asc');
    }
}
