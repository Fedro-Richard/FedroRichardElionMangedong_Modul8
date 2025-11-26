<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Upload;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UploadController extends Controller
{
    public function store(Request $request) {
    $request->validate([
        'file' => 'required|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048', 
    ]);
    $path = $request->file('file')->store('uploads', 'public');

    Upload::create([
        'filename' => $request->file('file')->getClientOriginalName(),
        'filepath' => $path,
        'user_id' => Auth::id(),
    ]);
    return back()->with('success', 'File berasil diupload dan disimpan');

    }
    
    public function destroy(Upload $upload) {
        if (!Auth::check()) {
            abort(403, 'Anda tidak berhak mengakses sumber daya ini.');
        }

        $user = Auth::user();
        if ($user->id !== $upload->user_id && !$user->isAdmin()) {
           abort(403, 'Anda tidak berhak menghapus file ini.');
        }
        Storage::disk('public')->delete($upload->filepath);
         $upload->delete();

         return back()->with('success', 'File berhasil dihapus.');
    }
}
