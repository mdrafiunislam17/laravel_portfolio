<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
class ServiceController extends Controller
{
    //


       private function uploadImage($image): string
    {
        $uploadPath = public_path('uploads/service/image');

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
        $service = Service::all();
        return view('admin.service.index',compact('service'));
    }

    public function create(){
        return view('admin.service.create');
    }


     public function store(Request $request)
    {
          $request->validate([

            "image" => "required|image|mimes:jpeg,png,jpg,gif,svg|max:2048",

        ]);

         try {
            $service = new Service();
            $service->fill([
                "title" => $request->input("title"),
                "description" => $request->input("description"),
                "status" => $request->input("status"),
            ]);

             if ($request->hasFile('image')) {
                $service->image = $this->uploadImage($request->file('image'));
            }

            $service->save();

         } catch (QueryException $exception) {
            return redirect()
                ->back()
                ->withInput()
                ->with("error", "QueryException code: " . $exception->getCode());
        }

        return redirect()->route("admin.services.index")->with("success", "service has been inserted successfully.");
    }


    public function edit(Service $service){
        return view('admin.service.edit',compact('service'));
    }

      public function update(Request $request, Service $service)
{
    $request->validate([

        "image" => "nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048",
    ]);

    try {
        $service->update([
            "title" => $request->title,
            "description" => $request->description,
            "status" => $request->status,
        ]);

        if ($request->hasFile('image')) {
            $service->image = $this->uploadImage($request->file('image'));
            $service->save();
        }

    } catch (QueryException $exception) {
        return redirect()
            ->back()
            ->withInput()
            ->with("error", "Query Error Code: " . $exception->getCode());
    }

    return redirect()->route("admin.services.index")->with("success", "service updated successfully.");
}

public function destroy(Service $service)
{
    try{

    if ($service->image && file_exists(public_path('uploads/image/' . $service->image))) {
        unlink(public_path('uploads/image/' . $service->image));
    }
    $service->delete();

    } catch (QueryException $exception) {
        return redirect()
            ->back()
            ->withInput()
            ->with("error", "Query Error Code: " . $exception->getCode());
    }
    return redirect()->route("admin.services.index")->with("success", "service Deleted successfully.");
}
}
