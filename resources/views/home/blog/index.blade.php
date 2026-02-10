<div class="container">
    <div class="container my-2">
        <div class="text-center">
            <h4 class="">Blog</h4>
            <p>Apa saja kabar hari ini?</p>
        </div>

        <div class="row">

            @foreach ($blog as $item)
                <div class="col-md-3">
                    <div class="card shadow-sm">
                        <div class="wrapper-card-blog">
                            <img src="/{{ $item->cover }}" class="img-card-blog" alt="">
                        </div>
                        <div class="p-3">
                            <a href="/blog/show/{{ $item->id }}" class="text-decoration-none">
                                <h5><b>{{ $item->title }}</b></h5>
                            </a>
                            {!! Illuminate\Support\Str::limit($item->body, 100) !!}
                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
</div>
