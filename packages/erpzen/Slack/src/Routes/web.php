<?php

use Illuminate\Support\Facades\Route;
use ErpZen\Slack\Http\Controllers\DashboardController;
use ErpZen\Slack\Http\Controllers\SlackItemController;
use ErpZen\Slack\Http\Controllers\SlackSettingsController;

Route::middleware(['web', 'auth', 'verified', 'PlanModuleCheck:Slack'])->group(function () {
    Route::get('slack/settings', [SlackSettingsController::class, 'index'])->name('slack.settings.index');
    Route::post('slack/settings/store', [SlackSettingsController::class, 'store'])->name('slack.settings.store');
});
