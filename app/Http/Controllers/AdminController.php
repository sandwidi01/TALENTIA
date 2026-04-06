<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Template;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function index()
    {
        $usersCount = User::where('role', 'user')->count();
        $templatesCount = Template::count();
        $templates = Template::all();
        $users = User::all();
        
        // Simuler ou récupérer les dernières activités (sessions)
        $activeSessions = \DB::table('sessions')->whereNotNull('user_id')->get();

        $messages = \App\Models\ContactMessage::orderBy('created_at', 'desc')->get();
        $unreadMessagesCount = \App\Models\ContactMessage::where('is_read', false)->count();
        
        return view('admin.dashboard', compact('usersCount', 'templatesCount', 'templates', 'users', 'activeSessions', 'messages', 'unreadMessagesCount'));
    }

    public function deleteUser($id)
    {
        User::findOrFail($id)->delete();
        return back()->with('success', 'Utilisateur supprimé');
    }

    public function storeTemplate(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'category' => 'required',
            'template_file' => 'required|file',
            'description' => 'nullable|string',
            'features' => 'nullable|string',
        ]);

        $file = $request->file('template_file');
        $extension = $file->getClientOriginalExtension();
        
        // Ensure it has an extension (fallback to .php if somehow missing)
        if (empty($extension)) {
            $extension = 'php';
        }
        
        // Create a unique name but keep the extension
        $filename = uniqid('tpl_') . '.' . $extension;
        $path = $file->storeAs('templates', $filename);
        
        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        // Process features text into array
        $features = null;
        if ($request->filled('features')) {
            $features = array_map('trim', explode("\n", $request->features));
            $features = array_filter($features); // Remove empty lines
        }
        
        Template::create([
            'name' => $request->name,
            'category' => $request->category,
            'file_path' => $path,
            'thumbnail' => $thumbnailPath,
            'description' => $request->description,
            'features' => $features,
        ]);

        return back()->with('success', 'Template ajouté');
    }

    public function updateTemplate(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'category' => 'required',
            'description' => 'nullable|string',
            'features' => 'nullable|string',
        ]);

        $template = Template::findOrFail($id);

        $features = null;
        if ($request->filled('features')) {
            $features = array_map('trim', explode("\n", $request->features));
            $features = array_filter($features); // Remove empty lines
        }

        $template->update([
            'name' => $request->name,
            'category' => $request->category,
            'description' => $request->description,
            'features' => $features,
        ]);

        return back()->with('success', 'Template mis à jour');
    }

    public function updateThumbnail(Request $request, $id)
    {
        $request->validate([
            'thumbnail' => 'required|image|max:2048'
        ]);

        $template = Template::findOrFail($id);

        if ($template->thumbnail) {
            Storage::disk('public')->delete($template->thumbnail);
        }

        $thumbnailPath = $request->file('thumbnail')->store('thumbnails', 'public');
        $template->update(['thumbnail' => $thumbnailPath]);

        return back()->with('success', 'Image de couverture mise à jour');
    }

    public function deleteThumbnail($id)
    {
        $template = Template::findOrFail($id);

        if ($template->thumbnail) {
            Storage::disk('public')->delete($template->thumbnail);
            $template->update(['thumbnail' => null]);
        }

        return back()->with('success', 'Image de couverture supprimée');
    }

    public function deleteTemplate($id)
    {
        $template = Template::findOrFail($id);
        if ($template->thumbnail) {
            Storage::disk('public')->delete($template->thumbnail);
        }
        $template->delete();
        return back()->with('success', 'Template supprimé');
    }
}
