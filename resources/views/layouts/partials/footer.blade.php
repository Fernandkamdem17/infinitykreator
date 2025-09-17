
    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-light footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-5 col-md-6">
                    <img src="{{asset('assets/img/logo-white.png')}}" class="mb-3" alt="">
                    <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>BAFOUSSAM(100 mètres après la maison Orange, Route DJEMOUN, sur l'immeuble POLYPHARMA)</p>
                    <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>+237 683 180 737</p>
                    <p class="mb-2"><i class="fa fa-envelope me-3"></i>infinitykreator5@gmail.com</p>
                    <div class="d-flex pt-2">
                        <a class="btn btn-outline-light btn-social" href="" target="_blank"><i class="fab fa-tiktok"></i></a>
                        <a class="btn btn-outline-light btn-social" href="" target="_blank"><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-outline-light btn-social" href="" target="_blank"><i class="fab fa-instagram"></i></a>
                        <a class="btn btn-outline-light btn-social" href="" target="_blank"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">Liens Utiles</h4>
                    <a class="btn btn-link" href="">Accueil</a>
                    <a class="btn btn-link" href="">A propos</a>
                    <a class="btn btn-link" href="">Services</a>
                    <a class="btn btn-link" href="">Témoignages</a>
                    <a class="btn btn-link" href="">Contact</a>
                </div>
                <div class="col-lg-4 col-md-6">
                    <h4 class="text-light mb-4">Contactez-Nous</h4>
                    <div class="position-relative" style="max-width: 400px;" id="myFooterContact">
                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        <form action="{{route('notification-2')}}" method="POST">
                            @csrf
                            <input class="form-control border-0 w-100 mb-2" name="email" type="text" placeholder="Votre email">
                            @error('email')
                                <span class="invalid-feedback d-block">{{$message}}</span>
                            @enderror
                            <input class="form-control border-0 w-100 mb-2" name="name" type="text" placeholder="Votre nom">
                            @error('name')
                                <span class="invalid-feedback d-block">{{$message}}</span>
                            @enderror
                            <textarea class="form-control border-0 w-100 mb-2" name="requestt" placeholder="Votre requete" name="" id="" cols="2" rows="2"></textarea>
                            @error('requestt')
                                <span class="invalid-feedback d-block">{{$message}}</span>
                            @enderror
                            <input type="submit" class="btn btn-primary border-0  w-100 py-2" value="Envoyer">
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="copyright">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        &copy; <span>2025 InfinityKreator</span>, Tous droits reservés.
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        Développé par <a href="#">FK</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->
    
    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-secondary btn-lg-square rounded-5 back-to-top"><i class="bi bi-arrow-up"></i></a>

    <div id="google_translate_element" style="display:none;"></div>

    
