<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EditorUploadController extends Controller
{
    public function upload(Request $request)
    {
        if (!$request->hasFile('upload')) {
            return response('No file', 400);
        }

        $file = $request->file('upload');
        $ext = strtolower($file->getClientOriginalExtension());
        $allowed = ['jpg','jpeg','png','gif','webp'];
        if (!in_array($ext, $allowed)) {
            return response('Invalid file type', 422);
        }

        $filename = time().'_'.Str::random(8).'.'.$ext;
        $file->storeAs('public/image/blog-content', $filename);

        $url = route('assets.blog.content_image', $filename);
        $funcNum = $request->input('CKEditorFuncNum');
        $message = 'Upload berhasil';
        $script = "<script>window.parent.CKEDITOR.tools.callFunction($funcNum, '$url', '$message');</script>";
        return response($script, 200)->header('Content-Type', 'text/html; charset=utf-8');
    }
}