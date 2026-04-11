<section>
    <div class="container-fluid-lg">
        <div class="title">
            <h2>Nuestros arreglos</h2>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="three-slider arrow-slider ratio_65">

                    <!-- Oferta 1 -->
                    <div>
                        <div class="offer-banner hover-effect">
                            <img src="{{ asset('assets/images/veg-3/value/1.png') }}" class="img-fluid bg-img blur-up lazyload" alt="Frutas y Verduras">
                            <div class="banner-detail">
                                <h5 class="theme-color">Corona</h5>
                                <h6>Funebre</h6>
                            </div>
                            <div class="offer-box">
                                <button onclick="location.href = '{{ route('shop.index', ['categories' => 2]) }}';" class="btn-category btn theme-bg-color text-white">
                                    Comprar Ahora
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Oferta 2 -->
                    <div>
                        <div class="offer-banner hover-effect">
                            <img src="{{ asset('assets/images/veg-3/value/2.png') }}" class="img-fluid bg-img blur-up lazyload" alt="Verduras Orgánicas">
                            <div class="banner-detail">
                                <h5 class="theme-color">Cruz</h5>
                                <h6>Funebre</h6>
                            </div>
                            <div class="offer-box">
                                <button onclick="location.href = '{{ route('shop.index', ['categories' => 3]) }}';" class="btn-category btn theme-bg-color text-white">
                                    Comprar Ahora
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Oferta 3 -->
                    <div>
                        <div class="offer-banner hover-effect">
                            <img src="{{ asset('assets/images/veg-3/value/3.png') }}" class="img-fluid bg-img blur-up lazyload" alt="Frutas y Verduras en oferta">
                            <div class="banner-detail">
                                <h5 class="theme-color">Lagrima</h5>
                                <h6>Funebre</h6>
                            </div>
                            <div class="offer-box">
                                <button onclick="location.href = '{{ route('shop.index', ['categories' => 1]) }}';" class="btn-category btn theme-bg-color text-white">
                                    Comprar Ahora
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Oferta 4 (Repetida de la 1) -->
                    <div>
                        <div class="offer-banner hover-effect">
                            <img src="{{ asset('assets/images/veg-3/value/4.png') }}" class="img-fluid bg-img blur-up lazyload" alt="Frutas y Verduras en descuento">
                            <div class="banner-detail">
                                <h5 class="theme-color">Manto</h5>
                                <h6>Funebre</h6>
                            </div>
                            <div class="offer-box">
                                <button onclick="location.href = '{{ route('shop.index', ['categories' => 4]) }}';" class="btn-category btn theme-bg-color text-white">
                                    Comprar Ahora
                                </button>
                            </div>
                        </div>
                    </div>

                </div> <!-- Fin del slider -->
            </div>
        </div>
    </div>
</section>
