@extends('admin.master')
@section('title',__('keywords.edit_testmonials'))
@section('content')
  <!-- simple table -->
                <div class="container-fluid">
                  <div class="row justify-content-center">
                    <div class="col-12">
                      <h2 class="h5 page-title">{{__('keywords.edit_testmonials')}}</h5>
                      <div class="card shadow">
                        <div class="card-body">
                        
<form method="post" action="{{route('admin.testmonials.update',['testmonial'=>$testmonial])}}" enctype="multipart/form-data">
  @method('PUT')
@csrf
                         <div class="col-md-6">
                           <x-label field="name"></x-label>
                           <input type="text" name="name"class="form-control" placeholder="{{__('keywords.name')}}" value="{{$testmonial->name}}">
                             <x-validation field="name"></x-validation>
                         </div>

                      
                         <div class="col-md-6">
                               <div class="form-group">
                             <x-label field="position"></x-label>
                           <input type="text" name="position"class="form-control" placeholder="{{__('keywords.position')}}"value="{{$testmonial->position}}">
                           <x-validation field="position"></x-validation>
                              </div>
                         </div>

                         <div class="col-md-6">
                          
                           <x-label field="image"></x-label>
                           <input type="file" name="image"class="form-control-file" placeholder="{{__('keywords.image')}}"value="{{$testmonial->image}}">
                             <x-validation field="image"></x-validation>
                         </div>

                         
                         <div class="col-md-6">
                            <div class="form-group">
                         <x-label field="description"></x-label>
                           <input type="text" name="description"class="form-control" placeholder="{{__('keywords.description')}}" value="{{$testmonial->description}}">
                            
                           <x-validation field="description"></x-validation>
                            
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