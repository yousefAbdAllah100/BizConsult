<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoresubscribeRequest;
use App\Models\Subscriber;


class frontcontroller extends Controller
{
   public function index(){
   return view('front.index');
   }
    public function about(){
      return view('front.about');
   }
    public function service(){
      return view('front.service');
   }
    public function contact(){
      return view('front.contact');
   }
   public function subscriber(StoresubscribeRequest $request)
   {
      $data=$request->validated();
      $subscriber=subscriber::create($data);
      return back()->with('success','Subscriber successfuly');
   }
}
