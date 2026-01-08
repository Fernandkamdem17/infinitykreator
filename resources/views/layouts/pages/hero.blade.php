@extends('admin')
@section('title')
    Infinity Kreator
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
                    <a href="{{route('accueil')}}" class="nav-item nav-link active">Accueil</a>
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
        <!-- Hero start -->
    <div id="hero" class="hero section">
      <picture>
        
        <source srcset="{{ asset('assets/img/banner-mobile-portrait.gif') }}" media="(max-width: 575.98px) and (orientation: portrait)">

            
        <source srcset="{{ asset('assets/img/banner-mobile-landscape.gif') }}" media="(max-width: 575.98px) and (orientation: landscape)">

            
        <source srcset="{{ asset('assets/img/banner-tablet-small-portrait.gif') }}" media="(max-width: 767.98px) and (orientation: portrait)">

            
        <source srcset="{{ asset('assets/img/banner-tablet-small-landscape.gif') }}" media="(max-width: 767.98px) and (orientation: landscape)">

            
        <source srcset="{{ asset('assets/img/banner-tablet-large.gif') }}" media="(max-width: 1199.98px)">

            
        <source srcset="{{ asset('assets/img/banner-desktop-full.gif') }}" media="(min-width: 1200px)">
    
        <img src="{{asset('assets/img/bg.jpg')}}" alt="" data-aos="fade-in">
        </picture>



      <div class="container">
        <div class="row">
  <div class="col-lg-6">
    <!-- Titre avec animation WOW + AOS -->
    <h2 
      class="text-secondary wow fadeInUp" 
      data-wow-delay="0.3s" 
      data-aos="fade-up" 
      data-aos-delay="100">
      Créateur de solutions digitales innovantes...
    </h2>

    <!-- Texte descriptif avec effet décalé -->
    <p 
      class="mt-3 wow fadeInUp" 
      data-wow-delay="0.5s" 
      data-aos="fade-up" 
      data-aos-delay="200">
      Nous accompagnons les entreprises dans leur transformation digitale 
      avec des stratégies sur-mesure, des designs modernes et des technologies performantes 
      pour renforcer votre visibilité et atteindre vos objectifs.
    </p>

    <!-- Boutons animés -->
    <div 
      class="d-flex mt-4 gap-3 wow fadeInUp" 
      data-wow-delay="0.7s" 
      data-aos="fade-up" 
      data-aos-delay="300">
      <a href="#quote" class="btn-get-started">Demander un devis</a>
      <a href="{{route('services')}}" class="btn-get-started btn-secondary">Voir nos services</a>
    </div>
  </div>
</div>

      </div>
    </div>

    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-md-6 col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                    <h1 class="mb-4">Votre partenaire de communication depuis 2020</h1>
                    <p class="mb-4">Depuis 2020, nous accompagnons entreprises et particuliers dans la création de solutions de communication efficaces et modernes. 
                        Notre mission est de valoriser votre image, renforcer votre visibilité et vous aider à atteindre vos objectifs.</p>
                    <p class="fw-medium text-primary"><i class="fa fa-check text-success me-3"></i>Stratégies de communication adaptées à vos besoins</p>
                    <p class="fw-medium text-primary"><i class="fa fa-check text-success me-3"></i>Création de contenus visuels et digitaux percutants</p>
                    <p class="fw-medium text-primary"><i class="fa fa-check text-success me-3"></i>Accompagnement professionnel et résultats mesurables</p>
                    <div class="bg-primary d-flex align-items-center p-4 mt-5">
                        <div class="d-flex flex-shrink-0 align-items-center justify-content-center bg-white" style="width: 60px; height: 60px;">
                            <i class="fab fa-whatsapp fa-3x text-primary"></i>
                        </div>
                        <div class="ms-3">
                            <p class="fs-5 fw-medium mb-2 text-white">Ecrivez-nous</p>
                            <h3 class="m-0 text-secondary" title="cliquez ici"><a href="https://wa.me/message/SNFQ76RK336SL1" class="text-secondary text-decoration-none" target="_blank">+237 683 180 737</a></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 pt-4" style="min-height: 100px;">
                    <div class="position-relative h-100 wow fadeInUp" data-wow-delay="0.5s">
                        <img class="img-fluid d-block mx-auto" src="{{asset('assets/img/about-1.png')}}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6 service-item-top wow fadeInUp" data-wow-delay="0.1s">
                    <div class="overflow-hidden">
                        <img class="img-fluid w-100 h-100" src="{{asset('assets/img/service-1.jpg')}}" alt="">
                    </div>
                    <div class="d-flex align-items-center justify-content-between bg-light p-4">
                        <h5 class="text-truncate me-3 mb-0">Roll Up</h5>
                        <a class="btn btn-square btn-outline-primary border-2 border-white flex-shrink-0" href="{{route('realisations')}}"><i class="fa fa-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 service-item-top wow fadeInUp" data-wow-delay="0.3s">
                    <div class="overflow-hidden">
                        <img class="img-fluid w-100 h-100" src="{{asset('assets/img/service-2.jpg')}}" alt="">
                    </div>
                    <div class="d-flex align-items-center justify-content-between bg-light p-4">
                        <h5 class="text-truncate me-3 mb-0">Site Web</h5>
                        <a class="btn btn-square btn-outline-primary border-2 border-white flex-shrink-0" href="{{route('realisations')}}"><i class="fa fa-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 service-item-top wow fadeInUp" data-wow-delay="0.5s">
                    <div class="overflow-hidden">
                        <img class="img-fluid w-100 h-100" src="{{asset('assets/img/service-3.jpg')}}" alt="">
                    </div>
                    <div class="d-flex align-items-center justify-content-between bg-light p-4">
                        <h5 class="text-truncate me-3 mb-0">Carte de Visite</h5>
                        <a class="btn btn-square btn-outline-primary border-2 border-white flex-shrink-0" href="{{route('realisations')}}"><i class="fa fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid my-5 px-0">
        <div class="container position-relative wow">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="text-secondary text-uppercase">Services</h6>
                <h1 class="mb-5">Découvrez nos solutions adaptées à vos besoins</h1>
            </div>

            <div id="services-hero" class="services-hero section">
                <div class="container">
                    <div class="row gy-4">
                        <div class="col-lg-4 col-md-6 wow fadeInUp"  data-wow-delay="0.1s">
                            <div class="service-item position-relative">
                            <div class="icon">
                                <i class="bi bi-palette"></i>
                            </div>
                            <a href="{{route('services')}}" class="stretched-link">
                                <h3>Conception graphique</h3>
                            </a>
                            <p>Nous créons des visuels uniques et percutants pour renforcer votre identité de marque et séduire votre audience.</p>
                            <a href="{{route('services')}}" class="stretched-link"></a>
                            </div>
                        </div><!-- End Service Item -->

                        <div class="col-lg-4 col-md-6 wow fadeInUp"  data-wow-delay="0.3s">
                            <div class="service-item position-relative">
                            <div class="icon">
                                <i class="bi bi-bar-chart-line"></i>
                            </div>
                            <a href="{{route('services')}}" class="stretched-link">
                                <h3>Marketing Digital</h3>
                            </a>
                            <p>Nous développons des stratégies digitales innovantes pour accroître votre visibilité en ligne et attirer plus de clients.</p>
                            <a href="{{route('services')}}" class="stretched-link"></a>
                            </div>
                        </div><!-- End Service Item -->

                        <div class="col-lg-4 col-md-6 wow fadeInUp"  data-wow-delay="0.5s">
                            <div class="service-item position-relative">
                            <div class="icon">
                                <i class="bi bi-globe"></i>
                            </div>
                            <a href="{{route('services')}}" class="stretched-link">
                                <h3>Création de sites web</h3>
                            </a>
                            <p>Nous concevons des sites modernes, rapides et responsives, adaptés à vos besoins et optimisés pour le référencement.</p>
                            <a href="{{route('services')}}" class="stretched-link"></a>
                            </div>
                        </div><!-- End Service Item -->
                    </div>

                    <div class="row mt-3">
                        <div class="col-12 d-flex align-items-center justify-content-center wow fadeInUp" data-aos-delay="0.7s">
                            <a href="{{route('services')}}" class="btn btn-outline-primary">Plus de services <i class="fa fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
    </div>

    <div class="container-fluid my-5 px-0" id="quote">
        <div class="container position-relative wow fadeInUp" data-wow-delay="0.1s" >
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="text-secondary text-uppercase">Demander un Devis</h6>
                <h1 class="mb-5">Parlez nous de votre projet</h1>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="bg-light text-center p-5">
                        <p class="mb-4">Parlez-nous de votre projet de communication et notre équipe vous recontactera rapidement.</p>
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
                        <form method="POST" action="{{route('notification-1')}}">
                        @csrf
                            <div class="row g-3">
                                <div class="col-12 col-sm-6">
                                    <input type="email" name="email" class="form-control border-0" placeholder="Votre email" value="{{old('email')}}" style="height: 55px;">
                                    @error('email')
                                        <span class="invalid-feedback d-block">{{$message}}</span>
                                    @enderror
                                </div>                        

                                <div class="col-12 col-sm-6">
                                    <input type="tel" name="phone" class="form-control border-0" placeholder="Votre téléphone" value="{{old('phone')}}" style="height: 55px;">
                                    @error('phone')
                                        <span class="invalid-feedback d-block">{{$message}}</span>
                                    @enderror
                                </div>
                                

                                <div class="col-12 col-sm-6">
                                    {{-- <select class="form-select border-0" name="service" style="height: 55px;" value="{{old('service')}}" >
                                        <option value="" selected>Sélectionnez un service</option>
                                        <option value="Identité visuelle & Branding">Identité visuelle & Branding</option>
                                        <option value="Design graphique">Design graphique</option>
                                        <option value="Création de sites web">Création de sites web</option>
                                        <option value="Web Design">Web Design</option>
                                        <option value="Création de contenu digital">Création de contenu digital</option>
                                        <option value="Audiovisuel">Audiovisuel</option>
                                        <option value="Marketing digital & Réseaux sociaux">Marketing digital & Réseaux sociaux</option>
                                        <option value="Motion Design">Motion Design</option>
                                        <option value="Conseil & Accompagnement">Conseil & Accompagnement</option>
                                    </select> --}}
                                    <select class="form-select border-0 @error('service') is-invalid @enderror" name="service" style="height: 55px;">
                                        <option value="" {{ old('service') == '' ? 'selected' : '' }}>Sélectionnez un service</option>
                                        <option value="Identité visuelle & Branding" {{ old('service') == 'Identité visuelle & Branding' ? 'selected' : '' }}>Identité visuelle & Branding</option>
                                        <option value="Design graphique" {{ old('service') == 'Design graphique' ? 'selected' : '' }}>Design graphique</option>
                                        <option value="Création de sites web" {{ old('service') == 'Création de sites web' ? 'selected' : '' }}>Création de sites web</option>
                                        <option value="Web Design" {{ old('service') == 'Web Design' ? 'selected' : '' }}>Web Design</option>
                                        <option value="Création de contenu digital" {{ old('service') == 'Création de contenu digital' ? 'selected' : '' }}>Création de contenu digital</option>
                                        <option value="Audiovisuel" {{ old('service') == 'Audiovisuel' ? 'selected' : '' }}>Audiovisuel</option>
                                        <option value="Marketing digital & Réseaux sociaux" {{ old('service') == 'Marketing digital & Réseaux sociaux' ? 'selected' : '' }}>Marketing digital & Réseaux sociaux</option>
                                        <option value="Motion Design" {{ old('service') == 'Motion Design' ? 'selected' : '' }}>Motion Design</option>
                                        <option value="Conseil & Accompagnement" {{ old('service') == 'Conseil & Accompagnement' ? 'selected' : '' }}>Conseil & Accompagnement</option>
                                    </select>
                                    @error('service')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-12 col-sm-6">
                                    <div class="date" id="date1" data-target-input="nearest">
                                        <input type="text" name="date" class="form-control border-0 datetimepicker-input" placeholder="Date de service" value="{{old('date')}}" data-target="#date1" data-toggle="datetimepicker" style="height: 55px;">
                                    </div>
                                    @error('date')
                                        <span class="invalid-feedback d-block">{{$message}}</span>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <textarea class="form-control border-0" name="project" placeholder="Décrivez votre projet..."> {{old('project')}}</textarea>
                                    @error('project')
                                        <span class="invalid-feedback d-block">{{$message}}</span>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <button class="btn btn-secondary w-100 py-3" type="submit">Envoyer ma demande</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('layouts.pages.partner_custumer')
    <!-- Hero End -->
@endsection