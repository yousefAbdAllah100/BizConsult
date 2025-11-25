@extends('admin.master')
@section('title',__('keywords.show_services'))
@section('content')
  <!-- simple table -->
                <div class="container-fluid">
                  <div class="row justify-content-center">
                    <div class="col-12">
                      <h2 class="h5 page-title">{{__('keywords.show_services')}}</h5>
                      <div class="card shadow">
                        <div class="card-body">
                        
                         <div class="col-md-6">
                           <label for="title">{{__('keywords.title')}}</label>
                          <p class="form-control">{{$service->title}}</p>
                         </div>

                      
                         <div class="col-md-6">
                               <div class="form-group">
                           <label for="icons">{{__('keywords.icons')}}</label>
                                                    <p class="form-control">{{$feature->icons}}</p>

                              </div>
                         </div>
                         
                         <div class="col-md-6">
                            <div class="form-group">
                           <label for="description">{{__('keywords.description')}}</label>
                       <p class="form-conrol">{{$service->description}}</p>
                             </div>
                            
                         </div>



                      </div>
                    </div>
                  </div>
                </div> <!-- simple table -->
@endsection