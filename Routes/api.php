<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\NotificationNew\Http\Controllers\NotificationNewController;
use Modules\NotificationNew\Services\NotificationManager;

Route::apiResource('templates', NotificationNewController::class)->names('notification');

Route::post('/notify', function (Request $request, NotificationManager $manager) {
    $request->validate([
        'template'   => 'required|string',
        'recipient'  => 'required|string',
        'variables'  => 'array',
        'meta'       => 'array',
    ]);

    $manager->notify(
        $request->template,
        $request->variables ?? [],
        $request->recipient,
        $request->meta ?? []
    );

    return response()->json(['status' => 'Notification sent']);
});
