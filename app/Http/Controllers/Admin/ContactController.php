<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class ContactController extends Controller
{
    //

     public function index(){
        $contact = Contact::all();
        return view('admin.contact.index',compact('contact'));
    }

    public function create(){
        return view('admin.contact.create');
    }


     public function store(Request $request)
    {
          $request->validate([

            "name" => "nullable",

        ]);

         try {
            $contact = new Contact();
            $contact->fill([
                "name" => $request->input("name"),
                "email" => $request->input("email"),
                "massage" => $request->input("massage"),
            ]);



            $contact->save();

         } catch (QueryException $exception) {
            return redirect()
                ->back()
                ->withInput()
                ->with("error", "QueryException code: " . $exception->getCode());
        }

        return redirect()->route("admin.contacts.index")->with("success", "contact has been inserted successfully.");
    }


    public function edit(Contact $contact){
        return view('admin.contact.edit',compact('contact'));
    }


    public function show(Contact $contact){
        return view('admin.contact.show',compact('contact'));
    }

      public function update(Request $request, Contact $contact)
{
    $request->validate([

        "name" => "nullable",
    ]);

    try {
        $contact->update([
            "name" => $request->name,
            "email" => $request->email,
            "massage" => $request->massage,
        ]);


            $contact->save();


    } catch (QueryException $exception) {
        return redirect()
            ->back()
            ->withInput()
            ->with("error", "Query Error Code: " . $exception->getCode());
    }

    return redirect()->route("admin.contacts.index")->with("success", "contact updated successfully.");
}

public function destroy(Contact $contact)
{
    try{


    $contact->delete();

    } catch (QueryException $exception) {
        return redirect()
            ->back()
            ->withInput()
            ->with("error", "Query Error Code: " . $exception->getCode());
    }
    return redirect()->route("admin.contacts.index")->with("success", "contact Deleted successfully.");
}
}
