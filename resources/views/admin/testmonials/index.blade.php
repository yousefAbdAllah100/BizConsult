@extends('admin.master')
@section('title',__('keywords.testmonials'))
@section('content')
  <!-- simple table -->
                <div class="container-fluid">
                  <div class="row justify-content-center">
                    <div class="col-12">
                      <h5 class="h5 page-title">{{__('keywords.testmonials')}}</h5>
                      <div class="page-title-right">
                      
                                <x-button href="{{route('admin.testmonials.create')}}" type="create"></x-button>

                      </div>
                      <x-success></x-success>
                      <table class="table table-hover">
                        <thead>
                          <tr>
                            <th width="5%">#</th>
                            <th >{{__('keywords.name')}}</th>
                            <th width="10%">{{__('keywords.position')}}</th>
                              <th width="5%">{{__('keywords.image')}}</th>
                            <th width="15%">{{__('keywords.actions')}}</th>
                          </tr>
                        </thead>
                        <tbody>
                         @if(count($testmonials) >0)
                             @foreach($testmonials as $key=> $testmonial)
                          <tr>
                            <td>{{ $testmonials->firstItem() + $loop->index }}</td>
                            <td>{{$testmonial->name}}</td>
                           <td>{{$testmonial->position}}</td>
                           <td>
                            <img src="{{asset('storage/testmonials/'.$testmonial->image)}}"width="50px"></img>
                           </td>
                            <td>
                                <x-button href="{{route('admin.testmonials.edit',['testmonial'=>$testmonial])}}" type="edit"></x-button>
                                  <x-button href="{{route('admin.testmonials.show',['testmonial'=>$testmonial])}}" type="show"></x-button>
                                <x-delete href="{{route('admin.testmonials.destroy',['testmonial'=>$testmonial])}}" id="{{$testmonial->id}}"></x-delete>
                            </td>
                          </tr>
                          @endforeach
                        @else
                       <x-empty></x-empty>
                        @endif
                        </tbody>
                      </table>
                      {{$testmonials->render('pagination::bootstrap-4')}}
                    </div>
                  </div>
                </div> <!-- simple table -->

         
@endsection