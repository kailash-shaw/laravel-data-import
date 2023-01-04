@if (isset($testimonials))
<section class="block-testimonial mt-5 mb-5">
    <div class="container-fluid">
        <div class="row justify-content-lg-center">
            <div class="col-lg-10 col-xl-11 text-center">
                <div class="content mb-4">
                    <h3>What our client says</h3>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
                </div>
                <div class="slider center">
                    @forelse ($testimonials as $key=>$item)
                    <div class="card">
                        <a href="{{ route('testimonial',['id'=>$item->id]) }}">
                            <figure class="figure">
                                <img class="img-fluid" alt="customer1" @if ($item->image!='')
                                src="{{ asset('public/uploads/testimonial/original') }}/{{ $item->image }}"
                                @else
                                src="{{ asset('public/grow-more') }}/ui/images/cust-2.png"
                                @endif
                                >
                                <figcaption class="figure-caption">
                                    <p class="cust-comment">{{$item->short_description}}</p>
                                    <p class="cust-name">{{$item->title}}</p>
                                </figcaption>
                            </figure>
                        </a>

                    </div>
                    @empty
                    <div class="card">
                        <figure class="figure">
                            <img src="{{ asset('public/grow-more') }}/ui/images/cust-2.png" class="img-fluid"
                                alt="customer1">
                            <figcaption class="figure-caption">
                                <p class="cust-comment">In publishing and graphic design, Lorem ipsum is a
                                    placeholder text commonly used to demonstrate the visual form of a document or
                                    a
                                    typeface without relying on meaningful content.</p>
                                <p class="cust-name">Lorem ipsum</p>
                            </figcaption>
                        </figure>
                    </div>
                    @endforelse

                </div>
            </div>
        </div>
    </div>
</section>

@endif
