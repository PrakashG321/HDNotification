<?php

namespace Modules\NotificationNew\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\NotificationNew\Http\Request\StoreNotificationRequest;
use Modules\NotificationNew\Entities\NotificationTemplate;
use Illuminate\Http\Request;

class NotificationNewController extends Controller
{
    public function index()
    {
        return response()->json(NotificationTemplate::all());
    }

    public function store(StoreNotificationRequest $request)
    {
        $arguments = $request->validated();
        $template = NotificationTemplate::create($arguments);

        return response()->json($template, 201);
    }

    public function update(Request $request, NotificationTemplate $template)
    {
        $validated = $request->validate([
            'key' => 'required|unique:notification_templates,key,' . $template->id,
            'content' => 'required',
            'channels' => 'array'
        ]);

        $template->update($validated);
        return response()->json($template);
    }

    public function destroy(NotificationTemplate $template)
    {
        $template->delete();
        return response()->json(null, 204);
    }
}
