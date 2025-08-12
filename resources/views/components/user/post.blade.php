@props(['post'])

<div class="col-sm-6 col-md-4 col-lg-3">
    <a href="{{ route('blog.details', $post->slug) }}">
        <img src="{{ uploaded_file($post->image) }}" class="img-fluid" alt="" srcset="">
        <div class="mt-3 text-center">
            <h4 class="text-primary">{{ Str::limit($post->title, 35, '...') }}</h4>
            <p class="fs-17 text-grey">{{ Str::limit($post->short_description, 90, '...') }}</p>
        </div>
    </a>

</div>
