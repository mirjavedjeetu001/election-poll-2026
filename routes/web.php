<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VoteController;
use App\Http\Controllers\AdminController;

Route::get('/', [VoteController::class, 'index'])->name('home');
Route::post('/vote-party', [VoteController::class, 'voteParty'])->name('vote-party');
Route::post('/vote-yesno', [VoteController::class, 'voteYesno'])->name('vote-yesno');
Route::get('/live-results', [VoteController::class, 'getLiveResults'])->name('live-results');
Route::get('/banned-votes-list', [VoteController::class, 'getBannedVotesList'])->name('banned-votes-list');
Route::post('/check-vote-status', [VoteController::class, 'checkVoteStatus'])->name('check-vote-status');
Route::get('/location-stats', [VoteController::class, 'getLocationStats'])->name('location-stats');
Route::get('/vote-settings', [AdminController::class, 'getSettings'])->name('vote-settings');

// Admin Routes
Route::get('/admin', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.post');
Route::get('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/voters', [AdminController::class, 'voters'])->name('admin.voters');
Route::get('/admin/stats', [AdminController::class, 'getStats'])->name('admin.stats');
Route::post('/admin/reset-vote', [AdminController::class, 'resetVote'])->name('admin.reset-vote');
Route::post('/admin/ban-vote', [AdminController::class, 'banVote'])->name('admin.ban-vote');
Route::post('/admin/unban-vote', [AdminController::class, 'unbanVote'])->name('admin.unban-vote');
Route::post('/admin/auto-ban-invalid-emails', [AdminController::class, 'autoBanInvalidEmails'])->name('admin.auto-ban-invalid-emails');
Route::post('/admin/update-settings', [AdminController::class, 'updateSettings'])->name('admin.update-settings');
Route::get('/admin/report-data', [AdminController::class, 'getReportData'])->name('admin.report-data');
