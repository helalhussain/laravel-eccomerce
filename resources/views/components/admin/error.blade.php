
@if(Session::has('success'))
    <div class="alert alert-success alert-dismissible fade show mb-0" role="alert">
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        {{ Session::get('success') }}
    </div>
@else
    <div class="alert mb-0"></div>
@endif
@if(Session::has('fail'))
    <div class="alert alert-danger alert-dismissible fade show mb-0" role="alert">
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        {{ Session::get('fail') }}
    </div>
@endif
