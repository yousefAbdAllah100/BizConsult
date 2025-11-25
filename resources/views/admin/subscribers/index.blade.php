@extends('admin.master')
@section('title',__('keywords.subscribers'))
@section('content')
  <!-- simple table -->
                <div class="container-fluid">
                  <div class="row justify-content-center">
                    <div class="col-12">
                      <h5 class="h5 page-title">{{__('keywords.subscribers')}}</h5>
                      <div class="page-title-right">
                      
                   

                      </div>
                      <x-success></x-success>
                      <table class="table table-hover">
                        <thead>
                          <tr>
                            <th width="5%">#</th>
                         
                            <th width="10%">{{__('keywords.email')}}</th>
                           
                          
                               <th width="15%">{{__('keywords.actions')}}</th>

                          </tr>
                        </thead>
                        <tbody>
                         @if(count($subscribers) >0)
                             @foreach($subscribers as $key=> $subscriber)
                          <tr>
                            <td>{{ $subscribers->firstItem() + $loop->index }}</td>
                      
                           <td>{{$subscriber->email}}</td>

                            <td>
                                <x-delete href="{{route('admin.subscribers.destroy',['subscriber'=>$subscriber])}}" id="{{$subscriber->id}}"></x-delete>
                            </td>
                              
                          </tr>
                          @endforeach
                        @else
                       <x-empty></x-empty>
                        @endif
                        </tbody>
                      </table>
                      {{$subscribers->render('pagination::bootstrap-4')}}
                    </div>
                  </div>
                </div> <!-- simple table -->

         
@endsection