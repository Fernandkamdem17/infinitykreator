@extends('admin')
@section('title')
    Infinity Kreator - Formations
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
                    <a href="#" class="nav-item nav-link">À propos</a>
                    <a href="#" class="nav-item nav-link">Services</a>
                    <a href="#" class="nav-item nav-link">Réalisations</a>
                    <div class="nav-item dropdown">
                        <a href="{{route('formations')}}" class="nav-link dropdown-toggle active" data-bs-toggle="dropdown">Formations</a>
                        <div class="dropdown-menu fade-up m-0">
                            <a href="#" class="dropdown-item">Marketing Digital</a>
                            <a href="#" class="dropdown-item">Infographie Numérique</a>
                            <a href="#" class="dropdown-item">Développement Web & Mobile</a>
                        </div>
                    </div>
                    <a href="{{route('contact')}}" class="nav-item nav-link">Contact</a>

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
    <!-- Page Header Start -->
    <div class="container-fluid page-header mb-5 py-5">
        <div class="container">
            <h1 class="display-3 text-white mb-3 animated slideInDown">Nos Formations</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb text-uppercase">
                    <li class="breadcrumb-item"><a class="text-white" href="{{route('accueil')}}">Accueil</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">Formations</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Formations Start -->
    <section id="contact" class="contact section">
    <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Formations</h2>
        <p><span>Avez vous besoin d'une formation de qualité?</span></p>
      </div><!-- End Section Title -->

      
    </section>
    <!-- Formations End -->
@endsection