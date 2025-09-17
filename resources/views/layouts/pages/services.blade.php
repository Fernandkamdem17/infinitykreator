@extends('admin')
@section('title')
    Infinity Kreator - Services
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
                    <a href="{{route('services')}}" class="nav-item nav-link active">Services</a>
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
            <h1 class="display-3 text-white mb-3 animated slideInDown">Nos Services</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb text-uppercase">
                    <li class="breadcrumb-item"><a class="text-white" href="{{route('accueil')}}">Accueil</a></li>
                    <li class="breadcrumb-item text-white" aria-current="page">Services</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Services Start -->

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Services</h2>
        <p><span><i class="fa fa-cogs mr-1"></i> Nos services incluent…</span></p>
      </div><!-- End Section Title -->

      <div id="services-hero" class="services-hero section">
                <div class="container">
                    <div class="row gy-4">
                        <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                            <div class="service-item position-relative">
                                <div class="icon">
                                    <i class="bi bi-pencil-square"></i>
                                </div>
                                <h3>Identité visuelle & Branding</h3>
                                <p>Logo, charte graphique, cartes de visite et tous les éléments qui définissent votre image de marque.</p>
                            </div>
                        </div><!-- End Service Item -->

                        <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.2s">
                            <div class="service-item position-relative">
                                <div class="icon">
                                    <i class="bi bi-palette"></i>
                                </div>
                                <h3>Design graphique</h3>
                                <p>Flyers, affiches, brochures, catalogues et packaging créés pour captiver votre audience.</p>
                            </div>
                        </div><!-- End Service Item -->

                        <div class="col-lg-4 col-md-6 wow fadeInUp"  data-wow-delay="0.5s">
                            <div class="service-item position-relative">
                            <div class="icon">
                                <i class="bi bi-globe"></i>
                            </div>
                                <h3>Création de sites web</h3>
                            <p>Nous concevons des sites modernes, rapides et responsives, adaptés à vos besoins et optimisés pour le référencement.</p>
                            </div>
                        </div><!-- End Service Item -->
                    </div>


                    <div class="row gy-4 mt-3">
                         <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                            <div class="service-item position-relative">
                                <div class="icon">
                                    <i class="bi bi-laptop"></i>
                                </div>
                                <h3>Web Design</h3>
                                <p>Maquettes de sites web, UI/UX design et intégration visuelle pour une expérience utilisateur optimale.</p>
                            </div>
                        </div><!-- End Service Item -->

                        <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.4s">
                            <div class="service-item position-relative">
                                <div class="icon">
                                    <i class="bi bi-camera-video"></i>
                                </div>
                                <h3>Création de contenu digital</h3>
                                <p>Bannières, publications réseaux sociaux et motion design pour dynamiser votre communication.</p>
                            </div>
                        </div><!-- End Service Item -->

                        <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                            <div class="service-item position-relative">
                                <div class="icon">
                                    <i class="bi bi-play-circle"></i>
                                </div>
                                <h3>Audiovisuel</h3>
                                <p>Montage vidéo, spots publicitaires, voix-off et teasers promotionnels pour votre marque.</p>
                            </div>
                        </div><!-- End Service Item -->
                    </div>

                    <div class="row gy-4 mt-3">
                         <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                            <div class="service-item position-relative">
                                <div class="icon">
                                    <i class="bi bi-camera-reels"></i>
                                </div>
                                <h3>Motion Design</h3>
                                <p>Création d’animations graphiques dynamiques pour vidéos, bannières et contenus digitaux engageants.</p>
                            </div>
                        </div><!-- End Service Item -->

                        <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                            <div class="service-item position-relative">
                                <div class="icon">
                                    <i class="bi bi-graph-up"></i>
                                </div>
                                <h3>Marketing digital & Réseaux sociaux</h3>
                                <p>Gestion de vos campagnes publicitaires, animation de vos réseaux sociaux et stratégie digitale pour booster votre visibilité.</p>
                            </div>
                        </div><!-- End Service Item -->

                        <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                                <div class="service-item position-relative">
                                    <div class="icon">
                                        <i class="bi bi-briefcase"></i>
                                    </div>
                                    <h3>Conseil & Accompagnement</h3>
                                    <p>Stratégie visuelle, communication digitale et création de portfolio pour guider votre succès.</p>
                                </div>
                        </div><!-- End Service Item -->
                    </div>
                </div>
                
            </div>
            @include('layouts.pages.partner_custumer')
    <!-- Services End -->
@endsection