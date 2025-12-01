<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    // Tampilkan semua postingan (JSON)
    // // Jika ingin menyertakan URL full untuk file:
    // $posts->map(function($p){
    //     if ($p->photo) {
    //         $p->photo_url = asset('storage/' . $p->photo); // misal "post/filename.jpg"
    //     } else {
    //         $p->photo_url = null;
    //     }
    //     return $p;
    // });
    public function index()
    {
        $posts = Post::latest()->get();
        return response()->json(["data" => $posts, "status" => "success"]);
    }

    // Simpan postingan baru
    public function store(Request $request)
    {
    $request->validate([
        'title'   => 'required|string|max:255',
        'caption' => 'required|string',
        // file opsional: nullable, file, tipe gambar, max 20MB
        'file'    => 'nullable|file|mimes:jpeg,png,jpg|max:20480',
    ]);

    $path = null;

    // cek apakah ada file yang diupload dan valid
    if ($request->hasFile('file') && $request->file('file')->isValid()) {
        $file = $request->file('file');

        // Buat nama file unik
        $filename = now()->format('YmdHis') . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();

        // Simpan ke storage/app/public/post
        $path = $file->storeAs('post', $filename, 'public'); // hasil: "post/namafile.ext"
    }

    $post = Post::create([
        'title'   => $request->title,
        'caption' => $request->caption,
        'photo'   => $path, // bisa null jika tidak ada gambar
    ]);

    return redirect()->back()->with('message', 'Berita Berhasil Ditambahkan');
    }

    // (opsional) Hapus postingan beserta file
    public function destroy($id){
        $post = Post::find($id);
        if (!$post) {
            return response()->json(['status' => 'error', 'message' => 'Post not found'], 404);
        }

        // Hapus file foto jika ada
        if ($post->photo && Storage::disk('public')->exists($post->photo)) {
            Storage::disk('public')->delete($post->photo);
        }

        $post->delete();

        return response()->json(['status' => 'success', 'message' => 'Post deleted']);
    }
}
