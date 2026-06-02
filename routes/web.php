<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KanbanController;
use App\Http\Controllers\MyTaskController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('dashboard'));

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Projects
    Route::resource('projects', ProjectController::class);

    // Tasks (nested under projects)
    Route::prefix('projects/{project}/tasks')->name('projects.tasks.')->group(function () {
        Route::get('/',             [TaskController::class, 'index'])->name('index');
        Route::get('/create',       [TaskController::class, 'create'])->name('create');
        Route::post('/',            [TaskController::class, 'store'])->name('store');
        Route::get('/{task}',       [TaskController::class, 'show'])->name('show');
        Route::get('/{task}/edit',  [TaskController::class, 'edit'])->name('edit');
        Route::put('/{task}',       [TaskController::class, 'update'])->name('update');
        Route::delete('/{task}',    [TaskController::class, 'destroy'])->name('destroy');
        Route::patch('/{task}/status', [TaskController::class, 'updateStatus'])->name('status');
        Route::post('/{task}/comments',   [TaskController::class, 'storeComment'])->name('comments.store');
        Route::post('/{task}/attachments',[TaskController::class, 'storeAttachment'])->name('attachments.store');
        Route::post('/{task}/checklists', [TaskController::class, 'storeChecklist'])->name('checklists.store');
        Route::patch('/{task}/checklists/{checklist}/toggle', [TaskController::class, 'toggleChecklist'])->name('checklists.toggle');
        Route::get('/{task}/attachments/{attachment}/download', [TaskController::class, 'downloadAttachment'])->name('attachments.download');
        Route::delete('/{task}/attachments/{attachment}', [TaskController::class, 'destroyAttachment'])->name('attachments.destroy');
    });

    // Kanban board per project
    Route::get('/projects/{project}/kanban', [KanbanController::class, 'index'])->name('kanban.index');

    // My Tasks
    Route::get('/my-tasks', [MyTaskController::class, 'index'])->name('my-tasks.index');

    // Notifications
    Route::get('/notifications',          [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/poll',     [NotificationController::class, 'poll'])->name('notifications.poll');
    Route::post('/notifications/mark-read',[NotificationController::class, 'markRead'])->name('notifications.mark-read');

    // Settings
    Route::get('/settings',               [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings/profile',      [SettingsController::class, 'updateProfile'])->name('settings.profile');
    Route::post('/settings/password',     [SettingsController::class, 'updatePassword'])->name('settings.password');
    Route::post('/settings/preferences',  [SettingsController::class, 'updatePreferences'])->name('settings.preferences');

    // Kanban JSON endpoints (session auth — must be in web.php)
    Route::post('/api/kanban/update-order',   [App\Http\Controllers\Api\KanbanController::class, 'updateOrder'])->name('kanban.update-order');
    Route::get('/api/kanban/board/{project}', [App\Http\Controllers\Api\KanbanController::class, 'board'])->name('kanban.board');

    // User management — Manager only
    Route::resource('users', UserController::class)->except(['show'])->middleware('manager');
});

require __DIR__.'/auth.php';
