<?php

use App\Http\Controllers\Admin\DocumentDownloadController;
use App\Models\EntityDeletionRequest;
use App\Models\UploadedDocument;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->file(public_path('login.html'));
});

Route::middleware('auth:admin')
    ->prefix('admin/downloads')
    ->name('admin.downloads.')
    ->group(function (): void {
        Route::get('/documents/{document}', [DocumentDownloadController::class, 'document'])
            ->name('documents.show');
        Route::get('/companies/{company}/templates/{template}', [DocumentDownloadController::class, 'companyTemplate'])
            ->name('companies.templates.show');
        Route::get('/companies/{company}/{scope?}', [DocumentDownloadController::class, 'company'])
            ->whereIn('scope', ['all', 'company', 'employees', 'vehicles'])
            ->name('companies.show');
        Route::get('/companies/{company}/{scope?}/pdf', [DocumentDownloadController::class, 'companyPdf'])
            ->whereIn('scope', ['all', 'company', 'employees', 'vehicles'])
            ->name('companies.pdf');
        Route::get('/company-overview/pdf', [DocumentDownloadController::class, 'companyOverviewPdf'])
            ->name('companies.company-overview.pdf');
        Route::get('/templates/{template}', [DocumentDownloadController::class, 'template'])
            ->name('templates.show');
        Route::get('/templates/{template}/pdf', [DocumentDownloadController::class, 'templatePdf'])
            ->name('templates.pdf');
        Route::get('/templates/{template}/pdf/missing', [DocumentDownloadController::class, 'templateMissingPdf'])
            ->name('templates.missing-pdf');
    });

Route::middleware('auth:admin')
    ->get('/admin/document-approvals/pending-count', fn () => response()->json([
        'count' => UploadedDocument::query()
            ->where('status', 'pending')
            ->count(),
    ]))
    ->name('admin.document-approvals.pending-count');

Route::middleware('auth:admin')
    ->get('/admin/entity-deletion-requests/pending-count', fn () => response()->json([
        'count' => EntityDeletionRequest::query()
            ->where('status', 'pending')
            ->count(),
    ]))
    ->name('admin.entity-deletion-requests.pending-count');
