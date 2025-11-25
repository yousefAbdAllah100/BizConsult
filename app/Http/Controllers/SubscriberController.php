<?php

namespace App\Http\Controllers;

use App\Models\subscriber;
use App\Http\Requests\StoresubscribeRequest;
use App\Http\Requests\UpdatesubscribeRequest;

class SubscriberController extends Controller
{
    public function index()
    {
        $subscribers=subscriber::paginate(10);
        return view('admin.subscribers.index',get_defined_vars());
    }
    
   public function destroy(subscriber $subscriber)
    {
        $subscriber->delete();
         return to_route('admin.subscribers.index')->with('sucessfuly',__('keywords.deleted_successfuly'));
    }
}


