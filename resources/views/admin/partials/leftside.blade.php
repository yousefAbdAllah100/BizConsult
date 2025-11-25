  <aside class="sidebar-left border-right bg-white shadow" id="leftSidebar" data-simplebar>
        <a href="#" class="btn collapseSidebar toggle-btn d-lg-none text-muted ml-2 mt-3" data-toggle="toggle">
          <i class="fe fe-x"><span class="sr-only"></span></i>
        </a>
        <nav class="vertnav navbar navbar-light">
          <!-- nav bar -->
          <div class="w-100 mb-4 d-flex">
            <a class="navbar-brand mx-auto mt-2 flex-fill text-center" href="./index.html">
              <svg version="1.1" id="logo" class="navbar-brand-img brand-sm" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 120 120" xml:space="preserve">
                <g>
                  <polygon class="st0" points="78,105 15,105 24,87 87,87 	" />
                  <polygon class="st0" points="96,69 33,69 42,51 105,51 	" />
                  <polygon class="st0" points="78,33 15,33 24,15 87,15 	" />
                </g>
              </svg>
            </a>
          </div>
<ul class="navbar-nav flex-fill w-100 mb-2">
            <x-left-side href="{{route('admin.index')}}" icons="fe-home" name="{{__('keywords.Home')}}"></x-left-side>
</ul>
        
          <p class="text-muted nav-heading mt-4 mb-1">
            <span>{{__('keywords.Components')}}</span>
          </p>
          <ul class="navbar-nav flex-fill w-100 mb-2">
           
          </ul>
        <x-left-side href='{{route("admin.services.index")}}' icons="fe-codesandbox" name="{{__('keywords.services')}}"></x-left-side>
  <x-left-side href='{{route("admin.features.index")}}' icons="fe-bookmark" name="{{__('keywords.features')}}"></x-left-side>
   <x-left-side href='{{route("admin.messages.index")}}' icons="fe-message-square" name="{{__('keywords.messages')}}"></x-left-side>
    <x-left-side href='{{route("admin.subscribers.index")}}' icons="fe-users" name="{{__('keywords.subscribers')}}"></x-left-side>
        <x-left-side href='{{route("admin.testmonials.index")}}' icons="fe-message-circle" name="{{__('keywords.testmonials')}}"></x-left-side>
<x-left-side href='{{route("admin.setting.index")}}' icons="fe-settings" name="{{__('keywords.setting')}}"></x-left-side>

        </nav>
      </aside>