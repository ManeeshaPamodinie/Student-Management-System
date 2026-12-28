{{--this app.blade file store the componets that have to show in every page--}}

{{--place according to th order how the website it have to show--}}

@include('component.head')
@include ('component.navbar');

<div class="d-flex" style="min-height: 100vh">
    @include('component.sidebar');

    <main class="flex-grow-1 p-4 bg-body-tertiary">
        @yield('content')
    </main>
</div>




@include('component.script') {{--closing tag is in there--}}