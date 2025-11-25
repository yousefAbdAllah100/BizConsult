@extends('admin.master')
@section('title',__('keywords.show_messages'))
@section('content')
  <!-- simple table -->
                <div class="container-fluid">
                  <div class="row justify-content-center">
                    <div class="col-12">
                      <h2 class="h5 page-title">{{__('keywords.show_messages')}}</h5>
                      <div class="card shadow">
                        <div class="card-body">
                        
                         <div class="col-md-6">
                           <label for="title">{{__('keywords.title')}}</label>
                          <p class="form-control">{{$message->title}}</p>
                         </div>

                      
                         <div class="col-md-6">
                               <div class="form-group">
                           <label for="email">{{__('keywords.email')}}</label>
                                                    <p class="form-control">{{$message->email}}</p>

                              </div>
                         </div>
                         <div class="col-md-6">
                               <div class="form-group">
                           <label for="subject">{{__('keywords.subject')}}</label>
                                                    <p class="form-control">{{$message->subject}}</p>

                              </div>
                         </div>
                         
                         <div class="col-md-6">
                            <div class="form-group">
                           <label for="message">{{__('keywords.message')}}</label>
                       <p class="form-conrol">{{$message->message}}</p>
                             </div>
                            
                         </div>



                      </div>
                    </div>
                  </div>
                </div> <!-- simple table -->
@endsection