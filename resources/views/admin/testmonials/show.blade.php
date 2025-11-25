@extends('admin.master')
@section('title',__('keywords.show_testmonials'))
@section('content')
  <!-- simple table -->
                <div class="container-fluid">
                  <div class="row justify-content-center">
                    <div class="col-12">
                      <h2 class="h5 page-title">{{__('keywords.show_testmonials')}}</h5>
                      <div class="card shadow">
                        <div class="card-body">
                        
                         <div class="col-md-6">
                           <label for="name">{{__('keywords.name')}}</label>
                          <p class="form-control">{{$testmonial->name}}</p>
                         </div>

                      
                         <div class="col-md-6">
                               <div class="form-group">
                           <label for="image">{{__('keywords.image')}}</label>
                           <div>
                                <img src="{{asset('storage/testmonials/'.$testmonial->image)}}"width="50px"></img>
</div>

                              </div>
                         </div>

                         
                         <div class="col-md-6">
                            <div class="form-group">
                           <label for="description">{{__('keywords.description')}}</label>
                       <p class="form-conrol">{{$testmonial->description}}</p>
                             </div>
                            
                         </div>



                      </div>
                    </div>
                  </div>
                </div> <!-- simple table -->
@endsection