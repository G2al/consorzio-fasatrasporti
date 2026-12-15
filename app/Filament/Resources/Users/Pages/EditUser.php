<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Models\DocumentTemplate;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Select;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('downloadAllApproved')
                ->label('ZIP documenti')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('gray')
                ->visible(fn (): bool => $this->record->role === 'company')
                ->url(fn (): string => route('admin.downloads.companies.show', [$this->record, 'all']))
                ->openUrlInNewTab(),
            Action::make('downloadByTemplate')
                ->label('ZIP per documento')
                ->icon(Heroicon::OutlinedFunnel)
                ->color('gray')
                ->visible(fn (): bool => $this->record->role === 'company')
                ->modalHeading('Scarica documenti per tipo')
                ->modalDescription('Scarica in un unico ZIP tutti i documenti approvati del tipo scelto (es. ATP, Patente), con il riepilogo PDF.')
                ->modalSubmitActionLabel('Scarica ZIP')
                ->schema([
                    Select::make('template_id')
                        ->label('Documento')
                        ->options(fn (): array => self::templateOptions())
                        ->searchable()
                        ->required(),
                ])
                ->action(function (array $data): void {
                    $this->redirect(route('admin.downloads.companies.templates.show', [$this->record, $data['template_id']]));
                }),
            Action::make('documentOverview')
                ->label('Panoramica documenti')
                ->icon(Heroicon::OutlinedClipboardDocumentList)
                ->color('primary')
                ->visible(fn (): bool => $this->record->role === 'company')
                ->url(fn (): string => UserResource::getUrl('documents', ['record' => $this->record])),
            Action::make('downloadCompanyApproved')
                ->label('ZIP societa')
                ->icon(Heroicon::OutlinedBuildingOffice)
                ->color('gray')
                ->visible(fn (): bool => $this->record->role === 'company')
                ->url(fn (): string => route('admin.downloads.companies.show', [$this->record, 'company']))
                ->openUrlInNewTab(),
            Action::make('downloadEmployeesApproved')
                ->label('ZIP dipendenti')
                ->icon(Heroicon::OutlinedUsers)
                ->color('gray')
                ->visible(fn (): bool => $this->record->role === 'company')
                ->url(fn (): string => route('admin.downloads.companies.show', [$this->record, 'employees']))
                ->openUrlInNewTab(),
            Action::make('downloadVehiclesApproved')
                ->label('ZIP veicoli')
                ->icon(Heroicon::OutlinedTruck)
                ->color('gray')
                ->visible(fn (): bool => $this->record->role === 'company')
                ->url(fn (): string => route('admin.downloads.companies.show', [$this->record, 'vehicles']))
                ->openUrlInNewTab(),
            DeleteAction::make(),
        ];
    }

    /**
     * @return array<string, array<int, string>>
     */
    public static function templateOptions(): array
    {
        return DocumentTemplate::query()
            ->with('section')
            ->orderBy('name')
            ->get()
            ->groupBy(fn (DocumentTemplate $template): string => $template->section?->name ?: 'Altro')
            ->map(fn ($templates): array => $templates->pluck('name', 'id')->all())
            ->all();
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['role'] = 'company';
        $data['approved_at'] = ($data['approval_status'] ?? null) === 'approved'
            ? ($this->record->approved_at ?? now())
            : null;

        return $data;
    }
}
