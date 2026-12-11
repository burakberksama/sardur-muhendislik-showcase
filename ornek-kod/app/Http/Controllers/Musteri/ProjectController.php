<?php

namespace App\Http\Controllers\Musteri;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use ZipArchive;

class ProjectController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Kullanıcının oteline ait projeleri getir
        $projects = Project::forUser($user)
            ->orderBy('work_date', 'desc')
            ->get();

        return view('musteri.projects.index', [
            'projects' => $projects,
        ]);
    }

    public function show($id)
    {
        $user = Auth::user();

        // Projeyi bul ve kullanıcının oteline ait olduğunu kontrol et
        $project = Project::forUser($user)
            ->with('images')
            ->findOrFail($id);

        $beforeImages = $project->images->where('type', 'before')->values();
        $afterImages = $project->images->where('type', 'after')->values();

        // JavaScript için medya verilerini hazırla
        $beforeMediaData = $beforeImages->map(function ($img) {
            return [
                'id' => $img->id,
                'path' => asset('storage/' . $img->image_path),
                'isVideo' => $img->isVideo(),
                'type' => 'before'
            ];
        })->toArray();

        $afterMediaData = $afterImages->map(function ($img) {
            return [
                'id' => $img->id,
                'path' => asset('storage/' . $img->image_path),
                'isVideo' => $img->isVideo(),
                'type' => 'after'
            ];
        })->toArray();

        return view('musteri.projects.show', [
            'project' => $project,
            'beforeImages' => $beforeImages,
            'afterImages' => $afterImages,
            'beforeMediaData' => $beforeMediaData,
            'afterMediaData' => $afterMediaData,
        ]);
    }

    public function downloadImage($id)
    {
        $user = Auth::user();

        // Görsel bilgisini al
        $image = \App\Models\ProjectImage::findOrFail($id);

        // Projenin kullanıcının oteline ait olduğunu kontrol et
        Project::forUser($user)->findOrFail($image->project_id);

        $path = storage_path('app/public/' . $image->image_path);

        if (file_exists($path)) {
            return response()->download($path);
        }

        return back()->with('error', 'Dosya bulunamadı.');
    }

    public function downloadAll($id)
    {
        $user = Auth::user();

        // Projeyi bul ve kontrol et
        $project = Project::forUser($user)
            ->with('images')
            ->findOrFail($id);

        if ($project->images->isEmpty()) {
            return back()->with('error', 'İndirilecek fotoğraf bulunamadı.');
        }

        // ZIP dosyası herkese açık klasörde değil, özel bir geçici klasörde ve
        // tahmin edilemeyen bir adla oluşturulur; eşzamanlı istekler çakışmaz.
        // Kullanıcının gördüğü dosya adı aynı kalır.
        $zipFileName = 'proje-' . $project->id . '-fotograflar.zip';
        $tempDir = storage_path('app/private/temp');
        $zipPath = $tempDir . '/' . Str::uuid() . '.zip';

        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        $zip = new ZipArchive;
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
            foreach ($project->images as $image) {
                $filePath = storage_path('app/public/' . $image->image_path);
                if (file_exists($filePath)) {
                    $zip->addFile($filePath, basename($image->image_path));
                }
            }
            $zip->close();

            return response()->download($zipPath, $zipFileName)->deleteFileAfterSend(true);
        }

        return back()->with('error', 'ZIP dosyası oluşturulamadı.');
    }
}
