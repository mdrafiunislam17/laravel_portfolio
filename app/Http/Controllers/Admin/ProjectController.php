<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Projects;
use Illuminate\Http\Request;

use Illuminate\Database\QueryException;

class ProjectController extends Controller
{
    //

       private function uploadImage($image): string
    {
        $uploadPath = public_path('uploads/project/image');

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
        $projects = Projects::all();
        return view('admin.project.index',compact('projects'));
    }

    public function create(){
        return view('admin.project.create');
    }

     public function store(Request $request)
    {
          $request->validate([

             "images" => "required|array",
             "images.*" => "image|mimes:jpeg,png,jpg,gif,svg|max:2048",

        ]);

         try {
            $projects = new Projects();
            $projects->fill([
                "title" => $request->input("title"),
                "client" => $request->input("client"),
                "branding" => $request->input("branding"),
                "date" => $request->input("date"),
                "description" => $request->input("description"),
                "status" => $request->input("status"),
            ]);

            if ($request->hasFile('images')) {

    $imageNames = [];

    foreach ($request->file('images') as $image) {
        $imageNames[] = $this->uploadImage($image);
    }

    // Save as JSON (recommended)
    $projects->image = json_encode($imageNames);
}

            $projects->save();

         } catch (QueryException $exception) {
            return redirect()
                ->back()
                ->withInput()
                ->with("error", "QueryException code: " . $exception->getCode());
        }

        return redirect()->route("admin.projects.index")->with("success", "Project has been inserted successfully.");
    }


    public function edit(Projects $project){
        return view('admin.project.edit',compact('project'));
    }


    public function update(Request $request, Projects $project)
{
    // Validation
    $request->validate([
        "title" => "required|string|max:255",
        "client" => "required|string|max:255",
        "branding" => "required|string|max:255",
        "date" => "required|integer",
        "description" => "required|string",
        "images.*" => "nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048",
        "status" => "required|boolean",
    ]);

    try {
        // Update basic fields
        $project->fill([
            "title" => $request->input("title"),
            "client" => $request->input("client"),
            "branding" => $request->input("branding"),
            "date" => $request->input("date"),
            "description" => $request->input("description"),
            "status" => $request->input("status"),
        ]);

        // Handle new uploaded images
        if ($request->hasFile('images')) {
            $imageNames = json_decode($project->image, true) ?? []; // existing images

            foreach ($request->file('images') as $image) {
                $imageNames[] = $this->uploadImage($image);
            }

            $project->image = json_encode($imageNames);
        }

        $project->save();

    } catch (QueryException $exception) {
        return redirect()
            ->back()
            ->withInput()
            ->with("error", "QueryException code: " . $exception->getCode());
    }

    return redirect()->route("admin.projects.index")
                     ->with("success", "Project has been updated successfully.");
}

public function destroy(Projects $project)
{
    try{

    if ($project->image && file_exists(public_path('uploads/image/' . $project->image))) {
        unlink(public_path('uploads/image/' . $project->image));
    }
    $project->delete();

    } catch (QueryException $exception) {
        return redirect()
            ->back()
            ->withInput()
            ->with("error", "Query Error Code: " . $exception->getCode());
    }
     return redirect()->route("admin.projects.index")->with("success", "Project Deleted successfully.");
}


public function deleteImage(Request $request, Projects $project)
{
    $request->validate([
        'index' => 'required|integer',
    ]);

    $images = json_decode($project->image, true) ?? [];

    if(!isset($images[$request->index])){
        return response()->json(['success' => false]);
    }

    // Delete the physical file if exists
    $filePath = public_path('uploads/project/image/' . $images[$request->index]);
    if(file_exists($filePath)){
        unlink($filePath);
    }

    // Remove from array
    array_splice($images, $request->index, 1);

    // Save back to database
    $project->image = json_encode($images);
    $project->save();

    return response()->json(['success' => true]);
}

}
