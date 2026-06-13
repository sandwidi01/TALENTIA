<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\ContactMessageResource;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ContactMessageController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return ContactMessageResource::collection(
            ContactMessage::latest()->get()
        );
    }

    /**
     * Marquer lu / non lu.
     */
    public function update(Request $request, ContactMessage $contactMessage): ContactMessageResource
    {
        $validated = $request->validate([
            'is_read' => ['required', 'boolean'],
        ]);

        $contactMessage->update($validated);

        return new ContactMessageResource($contactMessage);
    }

    public function destroy(ContactMessage $contactMessage): JsonResponse
    {
        $contactMessage->delete();

        return response()->json(['message' => 'Message supprimé.']);
    }
}
