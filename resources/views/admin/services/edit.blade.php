@extends('admin.master')
@section('title',__('keywords.edit_services'))
@section('content')
  <!-- simple table -->
                <div class="container-fluid">
                  <div class="row justify-content-center">
                    <div class="col-12">
                      <h2 class="h5 page-title">{{__('keywords.edit_services')}}</h5>
                      <div class="card shadow">
                        <div class="card-body">
                        
<form method="post" action="{{route('admin.services.update',['service'=>$service])}}" enctype="multipart/form-data">
  @method('PUT')
@csrf
                         <div class="col-md-6">
                           <x-label field="title"></x-label>
                           <input type="text" name="title"class="form-control" placeholder="{{__('keywords.title')}}" value="{{$service->title}}">
                              <x-validation field="title"></x-validation>
                         </div>

                      
                         <div class="col-md-6">
                               <div class="form-group">
                          <x-label field="icons"></x-label>
                           <input type="text" name="icons"class="form-control" placeholder="{{__('keywords.icons')}}" value="{{$service->icons}}">
                               <x-validation field="icons"></x-validation>

                              </div>
                         </div>
                         
                         <div class="col-md-6">
                            <div class="form-group">
                            <x-label field="description"></x-label>
                           <input type="text" name="description"class="form-control" placeholder="{{__('keywords.description')}}" value="{{$service->description}}">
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