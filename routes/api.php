Route::post('/leegality/webhook', [\App\Http\Controllers\Api\LeegalityWebhookController::class, 'handle'])->name('leegality.webhook');
