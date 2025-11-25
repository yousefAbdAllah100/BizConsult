@extends('admin.master')
@section('title',__('keywords.edit_setting'))
@section('content')
  <!-- simple table -->
                <div class="container-fluid">
                  <div class="row justify-content-center">
                    <div class="col-12">
                      <h2 class="h5 page-title">{{__('keywords.edit_setting')}}</h5>
                      <div class="card shadow">
                        <div class="card-body">
                        
                                              <x-success></x-success>

<form method="post" action="{{route('admin.setting.update',['setting'=>$setting])}}" enctype="multipart/form-data">
                           @method('PUT')
                           @csrf
                         <div class="col-md-6">
                           <x-label field="address"></x-label>
                           <input type="text" name="address"class="form-control" placeholder="{{__('keywords.address')}}" value="{{$setting->address}}">
                              <x-validation field="address"></x-validation>
                         </div>

                          <div class="col-md-6">
                           <x-label field="email"></x-label>
                           <input type="text" name="email"class="form-control" placeholder="{{__('keywords.email')}}" value="{{$setting->email}}">
                              <x-validation field="email"></x-validation>
                         </div>

                          <div class="col-md-6">
                           <x-label field="linkedin"></x-label>
                           <input type="text" name="linkedin"class="form-control" placeholder="{{__('keywords.linkedin')}}" value="{{$setting->linkedin}}">
                              <x-validation field="linkedin"></x-validation>
                         </div>
                         
                          <div class="col-md-6">
                           <x-label field="facebook"></x-label>
                           <input type="text" name="facebook"class="form-control" placeholder="{{__('keywords.facebook')}}" value="{{$setting->facebook}}">
                              <x-validation field="facebook"></x-validation>
                         </div>

                          <div class="col-md-6">
                           <x-label field="youtube"></x-label>
                           <input type="text" name="youtube"class="form-control" placeholder="{{__('keywords.youtube')}}" value="{{$setting->youtube}}">
                              <x-validation field="youtube"></x-validation>
                         </div>
                          <div class="col-md-6">
                           <x-label field="phone"></x-label>
                           <input type="text" name="phone"class="form-control" placeholder="{{__('keywords.phone')}}" value="{{$setting->phone}}">
                              <x-validation field="phone"></x-validation>
                         </div>
                          <div class="col-md-6">
                           <x-label field="twitter"></x-label>
                           <input type="text" name="twitter"class="form-control" placeholder="{{__('keywords.twitter')}}" value="{{$setting->twitter}}">
                              <x-validation field="twitter"></x-validation>
                         </div>

                         <div>
                            <x-submit></x-submit>
                         </div>

                       </form>


                      </div>
                    </div>
                  </div>
                </div> <!-- simple table -->
@endsection