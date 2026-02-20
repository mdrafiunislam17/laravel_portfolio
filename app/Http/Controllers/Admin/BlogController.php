<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class BlogController extends Controller
{
    //
         private function uploadImage($image): string
    {
        $uploadPath = public_path('uploads/blog/image');

        // Create folder if it doesn't exist
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        // Clean original file name
        $originalName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
        $originalName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $originalName);

        $imageName = $originalName . '_' . time() . '.' . $image->getClientOriginalExtension();

        // Move the file
        $image->move($uploadPath, $imageName);

        return $imageName;
    }

    public function index(){
        $blogs = Blog::all();
        return view('admin.blog.index',compact('blogs'));
    }

    public function create(){
        return view('admin.blog.create');
    }


     public function store(Request $request)
    {
          $request->validate([

            "image" => "required|image|mimes:jpeg,png,jpg,gif,svg|max:2048",

        ]);

         try {
            $blog = new Blog();
            $blog->fill([
                "title" => $request->input("title"),
                "short_detail" => $request->input("short_detail"),
                "detail" => $request->input("detail"),
                "posted_by" => $request->input("posted_by"),
                "posted_on" => $request->input("posted_on"),
                "status" => $request->input("status"),
            ]);

             if ($request->hasFile('image')) {
                $blog->image = $this->uploadImage($request->file('image'));
            }

            $blog->save();

         } catch (QueryException $exception) {
            return redirect()
                ->back()
                ->withInput()
                ->with("error", "QueryException code: " . $exception->getCode());
        }

        return redirect()->route('admin.blogs.index')->with("success", "blog has been inserted successfully.");
    }


    public function edit(Blog $blog){
        return view('admin.blog.edit',compact('blog'));
    }

      public function update(Request $request, Blog $blog)
{
    $request->validate([

        "image" => "nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048",
    ]);

    try {
        $blog->update([
            "title" => $request->input("title"),
                "short_detail" => $request->input("short_detail"),
                "detail" => $request->input("detail"),
                "posted_by" => $request->input("posted_by"),
                "posted_on" => $request->input("posted_on"),
                "status" => $request->input("status"),
        ]);

        if ($request->hasFile('image')) {
            $blog->image = $this->uploadImage($request->file('image'));
            $blog->save();
        }

    } catch (QueryException $exception) {
        return redirect()
            ->back()
            ->withInput()
            ->with("error", "Query Error Code: " . $exception->getCode());
    }

    return redirect()->route('admin.blogs.index')->with("success", "blog updated successfully.");
}

public function destroy(Blog $blog)
{
    try{

    if ($blog->image && file_exists(public_path('uploads/image/' . $blog->image))) {
        unlink(public_path('uploads/image/' . $blog->image));
    }
    $blog->delete();

    } catch (QueryException $exception) {
        return redirect()
            ->back()
            ->withInput()
            ->with("error", "Query Error Code: " . $exception->getCode());
    }

     return redirect()->route('admin.blogs.index')->with("success", "blog Deleted successfully.");
}
}
