<section class="home-section-2 section-b-space">
    <div class="container-fluid-lg">

        <div id="homeCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">

            <!-- Indicadores -->
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="2"></button>
                <button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="3"></button>
            </div>

            <div class="carousel-inner">

                <!-- SLIDE 1 -->
                <div class="carousel-item active">
                    <div class="home-contain text-white position-relative">
                        <img src="{{ asset('assets/images/veg-3/home/1.png') }}" style="width:700px; height:460px;" class="d-block w-100" alt="Soju">
                        <div class="carousel-caption text-start">
                        </div>
                    </div>
                </div>

                <!-- SLIDE 2 -->
                <div class="carousel-item">
                    <div class="position-relative">
                        <img src="{{ asset('assets/images/veg-3/home/2.png') }}" style="width:700px; height:460px;" class="d-block w-100" alt="Orgánico">
                        <div class="carousel-caption">
                        </div>
                    </div>
                </div>

                <!-- SLIDE 3 -->
                <div class="carousel-item">
                    <div class="position-relative">
                        <img src="{{ asset('assets/images/veg-3/home/3.png') }}" style="width:700px; height:460px;" class="d-block w-100" alt="Estilo de Vida">
                        <div class="carousel-caption">
                        </div>
                    </div>
                </div>

                <!-- SLIDE 4 -->
                <div class="carousel-item">
                    <div class="position-relative">
                        <img src="{{ asset('assets/images/veg-3/home/4.png') }}" style="width:700px; height:460px;" class="d-block w-100" alt="Descuento">
                        <div class="carousel-caption text-start">
                        </div>
                    </div>
                </div>

            </div>

            <!-- Controles -->
            <button class="carousel-control-prev" type="button" data-bs-target="#homeCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>

            <button class="carousel-control-next" type="button" data-bs-target="#homeCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>

        </div>
    </div>
</section>