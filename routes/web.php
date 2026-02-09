<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VoteController;

Route::get('/', [VoteController::class, 'index'])->name('home');
Route::post('/vote-party', [VoteController::class, 'voteParty'])->name('vote-party');
Route::post('/vote-yesno', [VoteController::class, 'voteYesno'])->name('vote-yesno');
Route::get('/live-results', [VoteController::class, 'getLiveResults'])->name('live-results');
Route::post('/check-vote-status', [VoteController::class, 'checkVoteStatus'])->name('check-vote-status');
Route::get('/location-stats', [VoteController::class, 'getLocationStats'])->name('location-stats');
