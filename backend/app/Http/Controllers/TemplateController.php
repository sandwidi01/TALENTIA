<?php

namespace App\Http\Controllers;

use App\Http\Resources\TemplateResource;
use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TemplateController extends Controller
{
    /**
     * Liste publique des modèles publiés (catalogue côté client).
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $templates = Template::query()
            ->with('category')
            ->where('is_published', true)
            ->when($request->query('type'), fn ($q, $type) => $q->where('type', $type))
            ->when($request->query('category'), fn ($q, $slug) => $q->whereHas('category', fn ($c) => $c->where('slug', $slug)))
            ->latest()
            ->get();

        return TemplateResource::collection($templates);
    }

    /**
     * Détail d'un modèle publié.
     */
    public function show(Template $template): TemplateResource
    {
        abort_unless($template->is_published, 404);

        return new TemplateResource($template->load('category'));
    }
}
