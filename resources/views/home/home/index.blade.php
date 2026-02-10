<style>
    .wrapper-img-banner {
        max-width: 100%;
        max-height: 400px;
    }

    .img-banner {
        width: 100%;
    }
</style>

<div id="myCarousel" class="carousel slide mb-6" data-bs-ride="carousel">

    <div class="carousel-indicators">
        <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="2"></button>
    </div>

    <div class="carousel-inner">

        @foreach ($banner as $key => $item)
            
        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
            <div class="wrapper-img-banner">
                <img src="/{{ $item->gambar }}" class="img-banner">
            </div>

            <div class="container">
                <div class="carousel-caption text-start">
                    <h1>{{ $item->headline }}</h1>
                    <p>{{ $item->desc }}</p>
                </div>
            </div>
        </div>

        @endforeach


    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#myCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>

    <button class="carousel-control-next" type="button" data-bs-target="#myCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>




<div class="container mt-5">
    <div class="text-center">
        <h4 class="">ABOUT</h4>
        <p>Anda tahu kami? Kami beri tahu anda</p>
    </div>

    <div class="row">
        <div class="col-md-6">
            <img src="/{{ $about->cover }}" width="100%">
        </div>

        <div class="col-md-6">
            <p>{{ $about->desc }}</p>


        </div>
    </div>


</div>


<div class="bg-success my-5">
    <div class="container py-5">
        <div class="text-white">
            <h5>Pelajari tentang Kami</h5>
            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quod voluptas vitae qui id quos doloribus nisi
                facilis atque vero delectus doloremque, sint sunt rerum voluptatum alias iure vel obcaecati? Maiores
                delectus harum vel hic aliquid sint ut dicta officiis est.</p>
        </div>
    </div>
</div>

<div class="container my-4">
    <div class="text-center">
        <h4 class="">Services</h4>
        <p>Apa Yang akan dilakukan? Kami beri tahu anda</p>
    </div>

    <div class="row">

        @foreach ($service as $item)

        <div class="col-md-3">
            <div class="text-center">
                <i class="{{ $item->icon }} fa-3x text-success"></i>
                <h5><b>{{ $item->title }}</b></h5>
                <p>{{ $item->desc }}</p>
            </div>
        </div>

        @endforeach

    </div>

    <div class="text-center mt-3">
        <a href="" class="btn btn-success px-5">Selengakpnya <i class="fas fa-arrow-right"></i></a>
    </div>


    <div class="bg-light my-5">
        <div class="container py-5">
            <div class="text-dark text-center">
                <h5>Pelajari tentang Kami</h5>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quod voluptas vitae qui id quos doloribus
                    nisi facilis atque vero delectus doloremque, sint sunt rerum voluptatum alias iure vel obcaecati?
                    Maiores delectus harum vel hic aliquid sint ut dicta officiis est.</p>
            </div>
        </div>
    </div>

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
                            <a href="" class="text-decoration-none">
                                <h5>{{$item->title}}</h5>
                            </a>
                            <p>{!! Illuminate\Support\Str::limit($item->body, 100) !!}</p>
                            <a href="/blog/show/{{$item->id}}">Selengakpnya &rightarrow;</a>
                        </div>
                    </div>
                </div>

            @endforeach

            <div class="text-center mt-3">
                <a href="" class="btn btn-success px-5">Selengakpnya <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>

    <div class="bg-success my-5">
        <div class="container py-5">
            <div class="text-white">
                <h5>Pelajari tentang Kami</h5>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quod voluptas vitae qui id quos doloribus
                    nisi facilis atque vero delectus doloremque, sint sunt rerum voluptatum alias iure vel obcaecati?
                    Maiores delectus harum vel hic aliquid sint ut dicta officiis est.</p>
            </div>
        </div>
    </div>

    <div class="container my-2 mb-5">
        <div class="text-center">
            <h4 class="">Hubungi Kami</h4>
            <p>Anda dapat bertanya langsung ke kamk</p>
            <a href="" class="btn btn-success px-5"><i class="fas fa-phone"></i>Hubungi Akmi di Whatsapp</a>
        </div>
