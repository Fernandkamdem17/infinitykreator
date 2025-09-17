@extends('admin')
@section('title')
    Infinity Kreator - A propos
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
                    <a href="{{route('about')}}" class="nav-item nav-link active">À propos</a>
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
            <h1 class="display-3 text-white mb-3 animated slideInDown">À propos</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb text-uppercase">
                    <li class="breadcrumb-item"><a class="text-white" href="{{route('accueil')}}">Accueil</a></li>
                    <li class="breadcrumb-item text-white" aria-current="page">À propos</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- About Start -->
      <div class="container section-title" data-aos="fade-up">
        <h2>À propos</h2>
        <p><span><i class="fa fa-heart mr-1"></i> Nous mettons passion et qualité au cœur de nos projets.</span></p>
      </div><!-- End Section Title -->

    <div class="container-fluid py-6 px-5">
        <div class="row g-5">
            <div class="col-lg-7">
                <h1 class="text-uppercase mb-4">Nous sommes <span class="text-primary">le partenaire créatif</span> de votre communication.</h1>
                <h4 class="text-uppercase mb-3 text-body">Des stratégies innovantes et des solutions visuelles percutantes pour renforcer votre image de marque.</h4>
                <p>Notre agence de communication accompagne les entreprises dans la création d’une identité forte et cohérente. 
       De la conception graphique au marketing digital, en passant par le développement web et la gestion de campagnes, 
       nous mettons notre savoir-faire au service de votre réussite.</p>
                <div class="row gx-5 py-2">
                    <div class="col-sm-6 mb-2">
                        <p class="fw-bold mb-2"><i class="fa fa-check text-secondary me-3"></i>Identité visuelle unique</p>
                        <p class="fw-bold mb-2"><i class="fa fa-check text-secondary me-3"></i>Conception graphique</p>
                        <p class="fw-bold mb-2"><i class="fa fa-check text-secondary me-3"></i>Sites web modernes</p>
                    </div>
                    <div class="col-sm-6 mb-2">
                        <p class="fw-bold mb-2"><i class="fa fa-check text-secondary me-3"></i>Stratégies digitales efficaces</p>
                        <p class="fw-bold mb-2"><i class="fa fa-check text-secondary me-3"></i>Campagnes publicitaires ciblées</p>
                        <p class="fw-bold mb-2"><i class="fa fa-check text-secondary me-3"></i>Accompagnement personnalisé</p>
                    </div>
                </div>
                <p class="mb-4">Nous créons des expériences de communication qui marquent les esprits et renforcent la relation entre votre marque et vos clients. Aliquyam diam amet diam et eos labore</p>
            </div>
            <div class="col-lg-5 pb-5" style="min-height: 100px;">
                <div class="position-relative bg-dark-radial h-100 ms-5">
                    <img class="img-fluid d-block mx-auto" src="{{asset('assets/img/logo-blue.png')}}">
                </div>
            </div>
        </div>
    </div>

    @include('layouts.pages.partner_custumer')
    <!-- About End -->
@endsection