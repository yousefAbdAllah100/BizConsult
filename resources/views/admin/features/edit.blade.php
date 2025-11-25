@extends('admin.master')
@section('title',__('keywords.edit_features'))
@section('content')
  <!-- simple table -->
                <div class="container-fluid">
                  <div class="row justify-content-center">
                    <div class="col-12">
                      <h2 class="h5 page-title">{{__('keywords.edit_features')}}</h5>
                      <div class="card shadow">
                        <div class="card-body">
                        
<form method="post" action="{{route('admin.features.update',['feature'=>$feature])}}" enctype="multipart/form-data">
  @method('PUT')
@csrf
                         <div class="col-md-6">
                           <x-label field="title"></x-label>
                           <input type="text" name="title"class="form-control" placeholder="{{__('keywords.title')}}" value="{{$feature->title}}">
                              <x-validation field="title"></x-validation>
                         </div>

                      
                         <div class="col-md-6">
                               <div class="form-group">
                          <x-label field="icons"></x-label>
                           <input type="text" name="icons"class="form-control" placeholder="{{__('keywords.icons')}}" value="{{$feature->icons}}">
                               <x-validation field="icons"></x-validation>

                              </div>
                         </div>
                         
                         <div class="col-md-6">
                            <div class="form-group">
                            <x-label field="description"></x-label>
                           <input type="text" name="description"class="form-control" placeholder="{{__('keywords.description')}}" value="{{$feature->description}}">
                             </div>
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