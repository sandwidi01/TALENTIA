<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTemplateRequest;
use App\Http\Resources\TemplateResource;
use App\Models\Template;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Str;

class TemplateController extends Controller
{
    /**
     * Liste complète (publiés ET brouillons) pour l'admin.
     */
    public function index(): AnonymousResourceCollection
    {
        return TemplateResource::collection(
            Template::with('category')->latest()->get()
        );
    }

    public function store(StoreTemplateRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['slug'] ??= Str::slug($data['name']);

        $template = Template::create($data);

        return (new TemplateResource($template->load('category')))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Template $template): TemplateResource
    {
        return new TemplateResource($template->load('category'));
    }

    public function update(StoreTemplateRequest $request, Template $template): TemplateResource
    {
        $data = $request->validated();
        $data['slug'] ??= Str::slug($data['name']);

        $template->update($data);

        return new TemplateResource($template->load('category'));
    }

    public function destroy(Template $template): JsonResponse
    {
        $template->delete();

        return response()->json(['message' => 'Modèle supprimé.']);
    }
}
