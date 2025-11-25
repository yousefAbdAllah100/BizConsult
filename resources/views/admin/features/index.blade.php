@extends('admin.master')
@section('title',__('keywords.features'))
@section('content')
  <!-- simple table -->
                <div class="container-fluid">
                  <div class="row justify-content-center">
                    <div class="col-12">
                      <h5 class="h5 page-title">{{__('keywords.features')}}</h5>
                      <div class="page-title-right">
                      
                                <x-button href="{{route('admin.features.create')}}" type="create"></x-button>

                      </div>
                      <x-success></x-success>
                      <table class="table table-hover">
                        <thead>
                          <tr>
                            <th width="5%">#</th>
                            <th >{{__('keywords.title')}}</th>
                            <th width="10%">{{__('keywords.description')}}</th>
                          <th width="10%">{{__('keywords.icons')}}</th>

                            <th width="15%">{{__('keywords.actions')}}</th>
                          </tr>
                        </thead>
                        <tbody>
                         @if(count($features) >0)
                             @foreach($features as $key=> $feature)
                          <tr>
                            <td>{{ $features->firstItem() + $loop->index }}</td>
                            <td>{{$feature->title}}</td>
                             <td>{{$feature->description}}</td>
                                <td>{{$feature->icons}}</td>
                            <td>
                                <x-button href="{{route('admin.features.edit',['feature'=>$feature])}}" type="edit"></x-button>
                                  <x-button href="{{route('admin.features.show',['feature'=>$feature])}}" type="show"></x-button>
                                <x-delete href="{{route('admin.features.destroy',['feature'=>$feature])}}" id="{{$feature->id}}"></x-delete>
                            </td>
                          </tr>
                          @endforeach
                        @else
                       <x-empty></x-empty>
                        @endif
                        </tbody>
                      </table>
                      {{$features->render('pagination::bootstrap-4')}}
                    </div>
                  </div>
                </div> <!-- simple table -->

         
@endsection