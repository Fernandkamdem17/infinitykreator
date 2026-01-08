@extends('admin')
@section('title')
    Infinity Kreator - Contacts
@endsection

@section('navbar')
    <div class="container-fluid nav-bar bg-light">
        <nav class="navbar navbar-expand-lg navbar-light bg-white p-3 py-lg-0 px-lg-4">
            <a href="" class="navbar-brand d-flex align-items-center m-0 p-0 d-lg-none">
                <img src="{{asset('assets/img/logo-blue.png')}}" alt="Logo Infinity Kreator" > 
            </a>
                    <div class="nav-item dropdown">
                        <!-- Bouton affichant la langue active -->
                        <a class="nav-link dropdown-toggle" href="javascript:;" id="langDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <img id="currentFlag" src="{{asset('assets/img/fr.png')}}" alt="FR" style="width:20px; height:auto;"> 
                            <span id="currentLang"  class="notranslate">FR</span>
                        </a>

                        <!-- Menu déroulant -->
                        <ul class="dropdown-menu" aria-labelledby="langDropdown">
                            <li>
                            <a class="dropdown-item" href="javascript:;" data-lang="fr" data-flag="{{asset('assets/img/fr.png')}}" data-label="FR">
                                <img src="{{asset('assets/img/fr.png')}}" alt="FR" style="width:20px; height:auto;">  Français
                            </a>
                            </li>
                            <li>
                            <a class="dropdown-item" href="javascript:;" data-lang="en" data-flag="{{asset('assets/img/en.png')}}" data-label="EN">
                                <img src="{{asset('assets/img/en.png')}}" alt="EN" style="width:20px; height:auto;">  Anglais
                            </a>
                            </li>
                        </ul>
                    </div>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="fa fa-bars"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav me-auto">
                    <a href="{{route('accueil')}}" class="nav-item nav-link">Accueil</a>
                    <a href="{{route('about')}}" class="nav-item nav-link">À propos</a>
                    <a href="{{route('services')}}" class="nav-item nav-link">Services</a>
                    <a href="{{route('realisations')}}" class="nav-item nav-link">Réalisations</a>
                    <div class="nav-item dropdown">
                        <a href="{{route('formations')}}" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Formations</a>
                        <div class="dropdown-menu fade-up m-0">
                            <a href="#" class="dropdown-item">Marketing Digital</a>
                            <a href="#" class="dropdown-item">Infographie Numérique</a>
                            <a href="#" class="dropdown-item">Développement Web & Mobile</a>
                        </div>
                    </div>
                    <a href="{{route('contact')}}" class="nav-item nav-link active">Contact</a>
                </div>
                <div class="mt-4 mt-lg-0 me-lg-n4 py-3 px-4 bg-primary d-flex align-items-center">
                    <div class="d-flex flex-shrink-0 align-items-center justify-content-center bg-white" style="width: 45px; height: 45px;">
                        <i class="fa fa-phone-alt text-primary"></i>
                    </div>
                    <div class="ms-3">
                        <p class="mb-1 text-white">Appelez-nous</p>
                        <h5 class="m-0 text-secondary">+237 683 180 737</h5>
                    </div>
                </div>
            </div>
        </nav>
    </div>
@endsection
@section('content')
    <!-- Contact start -->

    <!-- Page Header Start -->
    <div class="container-fluid page-header mb-5 py-5">
        <div class="container">
            <h1 class="display-3 text-white mb-3 animated slideInDown">Contactez-Nous</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb text-uppercase">
                    <li class="breadcrumb-item"><a class="text-white" href="#">Accueil</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">Contact</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Contact Start -->
    <section id="contact" class="contact section">
    <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up" id="myFromContact">
        <h2>Contact</h2>
        <p><span><i class="fa fa-envelope"></i> Envoyez-nous un email</span></p>

      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">

          <div class="col-lg-5">

            <div class="info-wrap">
              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
                <i class="bi bi-geo-alt flex-shrink-0"></i>
                <div>
                  <h3>Adresse</h3>
                  <p>BAFOUSSAM(100 mètres après la maison Orange, Route DJEMOUN, sur l'immeuble POLYPHARMA)</p>
                </div>
              </div><!-- End Info Item -->

              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
                <i class="bi bi-telephone flex-shrink-0"></i>
                <div>
                  <h3>Appelez Nous</h3>
                  <p>+237 683 180 737 / 694 244 970</p>
                </div>
              </div><!-- End Info Item -->

              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
                <i class="bi bi-envelope flex-shrink-0"></i>
                <div>
                  <h3>Ecrivez Nous</h3>
                  <p>infinitykreator5@gmail.com</p>
                </div>
              </div><!-- End Info Item -->

              <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3971.6368827829137!2d10.423117899999998!3d5.471926299999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x105f9bd59f242fe1%3A0x1653d3aa74bea755!2sPOLYPHARMA%20Sarl!5e0!3m2!1sfr!2scm!4v1757066493821!5m2!1sfr!2scm" frameborder="0" style="border:0; width: 100%; height: 270px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
          </div>

          <div class="col-lg-7">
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
            <form action="{{route('notification')}}" method="post" class="php-email-form" data-aos="fade-up" data-aos-delay="200">
              @csrf
              <div class="row gy-4">

                <div class="col-md-6">
                  <label for="name-field" class="pb-2">Votre Nom</label>
                  <input type="text" name="name" id="name-field" class="form-control" required="">
                </div>

                <div class="col-md-6">
                  <label for="email-field" class="pb-2">Votre Email</label>
                  <input type="email" class="form-control" name="email" id="email-field" required="">
                </div>

                <div class="col-md-12">
                  <label for="subject-field" class="pb-2">Sujet</label>
                  <input type="text" class="form-control" name="subject" id="subject-field" required="">
                </div>

                <div class="col-md-12">
                  <label for="message-field" class="pb-2">Message</label>
                  <textarea class="form-control" name="message" rows="10" id="message-field" required=""></textarea>
                </div>

                <div class="col-md-12 text-center">
                  <div class="loading">Loading</div>
                  <button type="submit" class="btn btn-primary">Send Message</button>
              </div>



              </div>
            </form>
          </div><!-- End Contact Form -->

        </div>

      </div>
    </section>
    <!-- Contact End -->
@endsection