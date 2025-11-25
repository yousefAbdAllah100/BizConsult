@extends('front.master')
@section('title','services') 
@section('services-active','active')
@section('hero')  
   <x-hero-section title='service' subtitle='service'></x-hero-section>

            <!-- <div class="container-xxl bg-primary page-header">
                <div class="container text-center">
                    <h1 class="text-white animated zoomIn mb-3">Services</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a class="text-white" href="#">Home</a></li>
                            <li class="breadcrumb-item"><a class="text-white" href="#">Pages</a></li>
                            <li class="breadcrumb-item text-white active" aria-current="page">Services</li>
                        </ol>
                    </nav>
                </div>
            </div> -->
@endsection
@section('content')

<x-services-component></x-services-component>
    
        <x-testmonials-component></x-testmonials-component>

        @endsection
        

   
  