<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Template;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $query = Template::query();
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('category', 'like', '%' . $request->search . '%');
        }
        $templates = $query->get();
        return view('dashboard.index', compact('templates'));
    }

    public function editTemplate($id)
    {
        $template = Template::findOrFail($id);

        $templateContent = '';
        $absolutePath = storage_path('app/' . $template->file_path);
        $privatePath = storage_path('app/private/' . $template->file_path);

        $pathToInclude = null;
        if (file_exists($absolutePath)) {
            $pathToInclude = $absolutePath;
        } elseif (file_exists($privatePath)) {
            $pathToInclude = $privatePath;
        }

        if ($pathToInclude) {
            ob_start();
            include $pathToInclude;
            $templateContent = ob_get_clean();
        } else {
            $templateContent = '<div class="p-5 text-center text-white">Contenu du modèle introuvable.</div>';
        }

        return view('dashboard.edit', compact('template', 'templateContent'));
    }

    public function saveTemplateSource(Request $request, $id)
    {
        $template = Template::findOrFail($id);

        $absolutePath = storage_path('app/' . $template->file_path);
        $privatePath = storage_path('app/private/' . $template->file_path);

        $pathToInclude = null;
        if (file_exists($absolutePath)) {
            $pathToInclude = $absolutePath;
        } elseif (file_exists($privatePath)) {
            $pathToInclude = $privatePath;
        }

        if ($pathToInclude) {
            file_put_contents($pathToInclude, $request->input('content'));
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false, 'message' => 'Fichier introuvable'], 404);
    }
}
