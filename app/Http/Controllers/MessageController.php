<?php

namespace App\Http\Controllers;

use App\Models\message;
use App\Http\Requests\StoremessageRequest;
use App\Http\Requests\UpdatemessageRequest;

class MessageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   
  public function index()
    {
        $messages=message::paginate(10);
        return view('admin.messages.index',get_defined_vars());
    }
    

     public function show(message $message)
    {
        return view('admin.messages.show',get_defined_vars());
    }

   public function destroy(message $message)
    {
        $message->delete();
         return to_route('admin.messages.index')->with('sucessfuly',__('keywords.deleted_successfuly'));
    }
}
