<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TaskCommentController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\TaskAttachmentController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::resource('projects', ProjectController::class);

    Route::post('/projects/{project}/tasks', [TaskController::class, 'store'])->name('projects.tasks.store');

    Route::get('/projects/{project}/tasks/{task}/edit', [TaskController::class, 'edit'])
    ->name('projects.tasks.edit');

    Route::put('/projects/{project}/tasks/{task}', [TaskController::class, 'update'])
    ->name('projects.tasks.update');

    Route::delete('/projects/{project}/tasks/{task}', [TaskController::class, 'destroy'])
    ->name('projects.tasks.destroy');

    Route::patch('/projects/{project}/tasks/{task}/status', [TaskController::class, 'updateStatus'])
    ->name('projects.tasks.status');

    Route::post('/tasks/{taskId}/comments', [TaskCommentController::class, 'store'])
    ->name('tasks.comments.store');

    Route::delete('/tasks/comments/{id}', [TaskCommentController::class, 'destroy'])
    ->name('tasks.comments.destroy');

    Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

    Route::get('/activity-logs', [ActivityLogController::class, 'index'])
    ->name('activity_logs.index');

    Route::get('/notifications', [NotificationController::class, 'index'])
    ->name('notifications.index');

    Route::patch('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])
        ->name('notifications.read');

    Route::patch('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])
        ->name('notifications.readAll');

    Route::post('/tasks/{taskId}/attachments', [TaskAttachmentController::class, 'store'])
    ->name('tasks.attachments.store');

    Route::get('/tasks/attachments/{id}/download', [TaskAttachmentController::class, 'download'])
    ->name('tasks.attachments.download');

    Route::delete('/tasks/attachments/{id}', [TaskAttachmentController::class, 'destroy'])
    ->name('tasks.attachments.destroy');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {

    Route::get('/dashboard', function () {
        return 'Admin access granted!';
    })->name('admin.dashboard');

    Route::get('/users', [AdminUserController::class, 'index'])
    ->name('users.index');

    Route::patch('/users/{user}/role', [AdminUserController::class, 'updateRole'])
    ->name('users.updateRole');

    

});

