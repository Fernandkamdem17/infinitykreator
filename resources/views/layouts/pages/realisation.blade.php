@extends('admin')
@section('title')
    Infinity Kreator - Réalisations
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
                    <a href="{{route('realisations')}}" class="nav-item nav-link active">Réalisations</a>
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
            <h1 class="display-3 text-white mb-3 animated slideInDown">Nos Réalisations</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb text-uppercase">
                    <li class="breadcrumb-item"><a class="text-white" href="{{route('accueil')}}">Accueil</a></li>
                    <li class="breadcrumb-item text-white" aria-current="page">Réalisations</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Réalisations Start -->
    
    <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Réalisations</h2>
        <p><span><i class="fa fa-briefcase mr-1"></i> Quelques de nos projets récents, reflet de notre savoir-faire.</span></p>
      </div><!-- End Section Title -->

      <div id="realisation" class="realisation section light-background">
            <div class="container">

                <!-- Logos -->
                <div class="realisation-title">
                    <h2>Logos</h2>
                    <p>Création de logos uniques et professionnels pour renforcer l’identité visuelle de votre marque.</p>
                </div>
                <div class="row gy-4 realisation-gallery">
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s"><img src="{{asset('assets/img/logo/logo-1.jpg')}}" class="img-fluid" alt=""></div>
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.2s"><img src="{{asset('assets/img/logo/logo-2.jpg')}}" class="img-fluid" alt=""></div>
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.3s"><img src="{{asset('assets/img/logo/logo-3.jpg')}}" class="img-fluid" alt=""></div>
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.4s"><img src="{{asset('assets/img/logo/logo-4.jpg')}}" class="img-fluid" alt=""></div>
                </div>

                <!-- Cartes de visite -->
                <div class="realisation-title mt-5">
                    <h2>Cartes de Visite</h2>
                    <p>Des cartes de visite élégantes et personnalisées pour laisser une première impression mémorable.</p>
                </div>
                <div class="row gy-4 realisation-gallery">
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s"><img src="{{asset('assets/img/flyer/flyer-1.jpg')}}" class="img-fluid" alt=""></div>
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.2s"><img src="{{asset('assets/img/flyer/flyer-2.jpg')}}" class="img-fluid" alt=""></div>
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.3s"><img src="{{asset('assets/img/flyer/flyer-3.jpg')}}" class="img-fluid" alt=""></div>
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.4s"><img src="{{asset('assets/img/flyer/flyer-4.jpg')}}" class="img-fluid" alt=""></div>
                </div>

                <!-- Dépliants -->
                <div class="realisation-title mt-5">
                    <h2>Dépliants</h2>
                    <p>Une communication visuelle claire et impactante pour vos campagnes marketing.</p>
                </div>
                <div class="row gy-4 realisation-gallery">
                    <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.2s"><img src="{{asset('assets/img/depliant/depliant-1.jpg')}}" class="img-fluid" alt=""></div>
                    <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.4s"><img src="{{asset('assets/img/depliant/depliant-2.jpg')}}" class="img-fluid" alt=""></div>
                    <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.6s"><img src="{{asset('assets/img/depliant/depliant-3.jpg')}}" class="img-fluid" alt=""></div>
                </div>

                <!-- Affiches -->
                <div class="realisation-title mt-5">
                    <h2>Affiches</h2>
                    <p>Des affiches professionnelles qui attirent l’œil et transmettent vos messages efficacement.</p>
                </div>
                <div class="row gy-4 realisation-gallery">
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s"><img src="{{asset('assets/img/affiche/affiche-1.jpg')}}" class="img-fluid" alt=""></div>
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.2s"><img src="{{asset('assets/img/affiche/affiche-2.jpg')}}" class="img-fluid" alt=""></div>
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.3s"><img src="{{asset('assets/img/affiche/affiche-3.jpg')}}" class="img-fluid" alt=""></div>
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.4s"><img src="{{asset('assets/img/affiche/affiche-4.jpg')}}" class="img-fluid" alt=""></div>
                </div>

                <!-- Roll-ups -->
                <div class="realisation-title mt-5">
                    <h2>Roll-ups</h2>
                    <p>Des supports grand format parfaits pour vos salons, conférences et expositions.</p>
                </div>
                <div class="row gy-4 realisation-gallery">
                    <div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="0.2s"><img src="{{asset('assets/img/roll-up/roll-up-1.jpg')}}" class="img-fluid" alt=""></div>
                    <div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="0.4s"><img src="{{asset('assets/img/roll-up/roll-up-3.jpg')}}" class="img-fluid" alt=""></div>
                </div>

                <!-- Étiquettes -->
                <div class="realisation-title mt-5">
                    <h2>Étiquettes</h2>
                    <p>Des étiquettes originales et adaptées à vos produits pour une meilleure identification.</p>
                </div>
                <div class="row gy-4 realisation-gallery">
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s"><img src="{{asset('assets/img/etiquette/etiquette-4.jpg')}}" class="img-fluid" alt=""></div>
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.2s"><img src="{{asset('assets/img/etiquette/etiquette-2.jpg')}}" class="img-fluid" alt=""></div>
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.3s"><img src="{{asset('assets/img/etiquette/etiquette-1.jpg')}}" class="img-fluid" alt=""></div>
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.4s"><img src="{{asset('assets/img/etiquette/etiquette-3.jpg')}}" class="img-fluid" alt=""></div>
                </div>

                <!-- Sites Web -->
    <div class="realisation-title mt-5">
        <h2 >Sites Web</h2>
        <p >
            Conception de sites modernes et performants pour une présence en ligne efficace.
        </p>
    </div>
    <div class="row gy-4">
        <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.2s">
            <div class="realisation-member text-center p-3 shadow-sm rounded">
                <div class="member-info">
                    <h4><a href="https://monasteredekoutaba.com" target="_blank">monasteredekoutaba.com</a></h4>
                    <span>Un site web moderne et élégant réalisé pour mettre en valeur la marque et ses services.</span>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.4s">
            <div class="realisation-member text-center p-3 shadow-sm rounded">
                <div class="member-info">
                    <h4><a href="https://cfp-md.com" target="_blank">cfp-md.com</a></h4>
                    <span>Une plateforme intuitive pensée pour améliorer l’expérience utilisateur et booster la visibilité.</span>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.6s">
            <div class="realisation-member text-center p-3 shadow-sm rounded">
                <div class="member-info">
                    <h4><a href="https://talent.cfp-dma.com" target="_blank">talent.cfp-dma.com</a></h4>
                    <span>Un site professionnel et responsive qui reflète l’image dynamique de l’entreprise.</span>
                </div>
            </div>
        </div>
    </div>
            </div>
      </div>
       @include('layouts.pages.partner_custumer')
    <!-- Réalisations End -->
@endsection