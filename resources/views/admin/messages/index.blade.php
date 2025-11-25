@extends('admin.master')
@section('title',__('keywords.messages'))
@section('content')
  <!-- simple table -->
                <div class="container-fluid">
                  <div class="row justify-content-center">
                    <div class="col-12">
                      <h5 class="h5 page-title">{{__('keywords.messages')}}</h5>
                      <div class="page-title-right">
                      
                   

                      </div>
                      <x-success></x-success>
                      <table class="table table-hover">
                        <thead>
                          <tr>
                            <th width="5%">#</th>
                            <th >{{__('keywords.title')}}</th>
                            <th width="10%">{{__('keywords.email')}}</th>
                            <th width="15%">{{__('keywords.subject')}}</th>
                               <th width="15%">{{__('keywords.message')}}</th>
                               <th width="15%">{{__('keywords.actions')}}</th>

                          </tr>
                        </thead>
                        <tbody>
                         @if(count($messages) >0)
                             @foreach($messages as $key=> $message)
                          <tr>
                            <td>{{ $messages->firstItem() + $loop->index }}</td>
                            <td>{{$message->title}}</td>
                           <td>{{$message->email}}</td>
                           <td>{{$message->subject}}</td>
                           <td>{{$message->message}}</td>
                            <td>
                                <x-button href="{{route('admin.messages.show',['message'=>$message])}}" type="show"></x-button>
                                <x-delete href="{{route('admin.messages.destroy',['message'=>$message])}}" id="{{$message->id}}"></x-delete>
                            </td>
                          </tr>
                          @endforeach
                        @else
                       <x-empty></x-empty>
                        @endif
                        </tbody>
                      </table>
                      {{$messages->render('pagination::bootstrap-4')}}
                    </div>
                  </div>
                </div> <!-- simple table -->

         
@endsection