@extends('admin.master')
@section('title',__('keywords.services'))
@section('content')
  <!-- simple table -->
                <div class="container-fluid">
                  <div class="row justify-content-center">
                    <div class="col-12">
                      <h5 class="h5 page-title">{{__('keywords.services')}}</h5>
                      <div class="page-title-right">
                      
                                <x-button href="{{route('admin.services.create')}}" type="create"></x-button>

                      </div>
                      <x-success></x-success>
                      <table class="table table-hover">
                        <thead>
                          <tr>
                            <th width="5%">#</th>
                            <th >{{__('keywords.title')}}</th>
                            <th width="10%">{{__('keywords.icons')}}</th>
                            <th width="15%">{{__('keywords.actions')}}</th>
                          </tr>
                        </thead>
                        <tbody>
                         @if(count($services) >0)
                             @foreach($services as $key=> $service)
                          <tr>
                            <td>{{ $services->firstItem() + $loop->index }}</td>
                            <td>{{$service->title}}</td>
                            <td>
                                <i class="{{$service->icon}} fa-x2"></i>
                            </td>
                            <td>
                                <x-button href="{{route('admin.services.edit',['service'=>$service])}}" type="edit"></x-button>
                                  <x-button href="{{route('admin.services.show',['service'=>$service])}}" type="show"></x-button>
                                <x-delete href="{{route('admin.services.destroy',['service'=>$service])}}" id="{{$service->id}}"></x-delete>
                            </td>
                          </tr>
                          @endforeach
                        @else
                       <x-empty></x-empty>
                        @endif
                        </tbody>
                      </table>
                      {{$services->render('pagination::bootstrap-4')}}
                    </div>
                  </div>
                </div> <!-- simple table -->

         
@endsection