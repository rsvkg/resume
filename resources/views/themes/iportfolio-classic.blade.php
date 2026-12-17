<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>{{ $portfolio->meta_title ?: ('Portfolio - ' . $portfolio->full_name) }}</title>
  <meta content="{{ $portfolio->meta_description ?: $portfolio->short_bio }}" name="description">
  <meta property="og:title" content="{{ $portfolio->meta_title ?: ($portfolio->full_name . ' — ' . $portfolio->headline) }}">
  <meta property="og:description" content="{{ $portfolio->meta_description ?: $portfolio->short_bio }}">
  <meta property="og:image" content="{{ $portfolio->ogImageUrl() }}">
  <meta property="og:url" content="{{ route('portfolio.show', $user->username) }}">
  <meta property="og:type" content="profile">

  <!-- Favicons -->
  <link href="{{ $portfolio->profileImageUrl() }}" rel="icon">
  <link href="{{ $portfolio->profileImageUrl() }}" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i|Inter:400,600,700" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ asset('assets/vendor/aos/aos.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">

  <style>
    :root {
      --primary-accent: {{ $portfolio->primary_color ?: '#149ddd' }};
      --secondary-accent: {{ $portfolio->secondary_color ?: '#173b6c' }};
    }
    body { font-family: "{{ $portfolio->font_family ?: 'Open Sans' }}", sans-serif; }
    #hero { background: url("{{ $portfolio->heroImageUrl() }}") top center; background-size: cover; }
    a, .nav-menu a:hover i, .nav-menu .active i, .portfolio #portfolio-flters li:hover, .portfolio #portfolio-flters li.filter-active, .services .icon-box:hover .icon i, .contact .info i { color: var(--primary-accent); }
    .back-to-top, .mobile-nav-toggle, #header .profile .social-links a:hover, .section-title h2::after, .skills .progress-bar, .services .icon, .contact .info .email:hover i, .contact .info .address:hover i, .contact .info .phone:hover i, .contact .info .social-links a:hover { background: var(--primary-accent); }
    .services .icon, .testimonials .swiper-pagination .swiper-pagination-bullet { border-color: var(--primary-accent); }
    .testimonials .swiper-pagination .swiper-pagination-bullet-active { background-color: var(--primary-accent); }
    #hero p span { border-bottom-color: var(--primary-accent); }
    .section-title h2, .about .content h3, .contact .info p { color: var(--secondary-accent); }
    .resume .resume-item { border-left-color: var(--secondary-accent); }
    .resume .resume-item::before { border-color: var(--secondary-accent); }
    .preview-banner { position: fixed; top: 12px; right: 64px; z-index: 9999; }
    @media (max-width: 1199px) {
      .preview-banner { left: 15px; right: auto; top: 15px; }
    }
  </style>
</head>

<body>
  @if(!empty($isPreview))
    <div class="preview-banner">
      <a href="{{ route('dashboard') }}" class="btn btn-dark btn-sm shadow rounded-pill px-3">
        <i class="bi bi-arrow-left me-1"></i> Back to Dashboard (Preview)
      </a>
    </div>
  @endif

  <!-- ======= Mobile nav toggle button ======= -->
  <i class="bi bi-list mobile-nav-toggle d-xl-none"></i>

  <!-- ======= Header ======= -->
  <header id="header">
    <div class="d-flex flex-column">

      <div class="profile">
        <img src="{{ $portfolio->profileImageUrl() }}" alt="{{ $portfolio->full_name }}" class="img-fluid rounded-circle">
        <h1 class="text-light"><a href="#hero">{{ $portfolio->full_name }}</a></h1>
        @if($user->socialLinks->isNotEmpty())
          <div class="social-links mt-3 text-center">
            @foreach($user->socialLinks as $social)
              <a href="{{ $social->url }}" target="_blank" rel="noopener" class="{{ strtolower($social->platform) }}"><i class="{{ $social->icon_class ?: 'bx bx-globe' }}"></i></a>
            @endforeach
          </div>
        @endif
      </div>

      <nav id="navbar" class="nav-menu navbar">
        <ul>
          <li><a href="#hero" class="nav-link scrollto active"><i class="bx bx-home"></i> <span>Home</span></a></li>
          <li><a href="#about" class="nav-link scrollto"><i class="bx bx-user"></i> <span>About</span></a></li>
          <li><a href="#resume" class="nav-link scrollto"><i class="bx bx-file-blank"></i> <span>Resume</span></a></li>
          @if($portfolio->show_portfolio && $user->projects->isNotEmpty())
            <li><a href="#portfolio" class="nav-link scrollto"><i class="bx bx-book-content"></i> <span>Portfolio</span></a></li>
          @endif
          @if($portfolio->show_services && $user->services->isNotEmpty())
            <li><a href="#services" class="nav-link scrollto"><i class="bx bx-server"></i> <span>Services</span></a></li>
          @endif
          <li><a href="#contact" class="nav-link scrollto"><i class="bx bx-envelope"></i> <span>Contact</span></a></li>
          @if($user->resume?->show_download_button ?? true)
            <li><a href="{{ route('portfolio.resume', $user->username) }}" class="nav-link"><i class="bx bx-download"></i> <span>Download CV</span></a></li>
          @endif
        </ul>
      </nav><!-- .nav-menu -->
    </div>
  </header><!-- End Header -->

  <!-- ======= Hero Section ======= -->
  <section id="hero" class="d-flex flex-column justify-content-center align-items-center">
    <div class="hero-container" data-aos="fade-in">
      <h1>{{ $portfolio->full_name }}</h1>
      <p>I'm <span class="typed" data-typed-items="{{ $portfolio->typed_titles ?: ($portfolio->headline ?: 'Developer') }}"></span></p>
    </div>
  </section>
  <!-- End Hero -->

  <main id="main">

    <!-- ======= About Section ======= -->
    <section id="about" class="about">
      <div class="container">

        <div class="section-title">
          <h2>About</h2>
          @if($portfolio->short_bio)
            <p>{{ $portfolio->short_bio }}</p>
          @endif
        </div>

        <div class="row">
          <div class="col-lg-4" data-aos="fade-right">
            <img src="{{ $portfolio->profileImageUrl() }}" class="img-fluid" alt="{{ $portfolio->full_name }}">
          </div>
          <div class="col-lg-8 pt-4 pt-lg-0 content" data-aos="fade-left">
            <h3>{{ $portfolio->about_title ?: $portfolio->headline }}</h3>
            @if($portfolio->about_subtitle)
              <p class="fst-italic">{{ $portfolio->about_subtitle }}</p>
            @endif
            <div class="row">
              <div class="col-lg-6">
                <ul>
                  @if($portfolio->birthday)<li><i class="bi bi-chevron-right"></i> <strong>Birthday:</strong> <span>{{ $portfolio->birthday }}</span></li>@endif
                  @if($portfolio->website)<li><i class="bi bi-chevron-right"></i> <strong>Website:</strong> <span>{{ $portfolio->website }}</span></li>@endif
                  @if($portfolio->phone)<li><i class="bi bi-chevron-right"></i> <strong>Phone:</strong> <span>{{ $portfolio->phone }}</span></li>@endif
                  @if($portfolio->city)<li><i class="bi bi-chevron-right"></i> <strong>City:</strong> <span>{{ $portfolio->city }}</span></li>@endif
                </ul>
              </div>
              <div class="col-lg-6">
                <ul>
                  @if($portfolio->age)<li><i class="bi bi-chevron-right"></i> <strong>Age:</strong> <span>{{ $portfolio->age }}</span></li>@endif
                  @if($portfolio->degree)<li><i class="bi bi-chevron-right"></i> <strong>Degree:</strong> <span>{{ $portfolio->degree }}</span></li>@endif
                  @if($portfolio->email)<li><i class="bi bi-chevron-right"></i> <strong>Email:</strong> <span>{{ $portfolio->email }}</span></li>@endif
                </ul>
              </div>
            </div>
            @if($portfolio->about_description)
              <p>{{ $portfolio->about_description }}</p>
            @endif
          </div>
        </div>

      </div>
    </section><!-- End About Section -->

    <!-- ======= Facts Section ======= -->
    @if($portfolio->show_facts && $user->profileStats->isNotEmpty())
      <section id="facts" class="facts">
        <div class="container">
          <div class="section-title">
            <h2>Facts</h2>
          </div>
          <div class="row no-gutters">
            @foreach($user->profileStats as $index => $stat)
              <div class="col-lg-3 col-md-6 d-md-flex align-items-md-stretch" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                <div class="count-box">
                  <i class="bi {{ $stat->icon ?: 'bi-emoji-smile' }}"></i>
                  <span data-purecounter-start="0" data-purecounter-end="{{ $stat->value }}" data-purecounter-duration="1" class="purecounter"></span>
                  <p><strong>{{ $stat->label }}</strong> {{ $stat->subtitle }}</p>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </section>
    @endif
    <!-- End Facts Section -->

    <!-- ======= Skills Section ======= -->
    @if($user->skills->isNotEmpty())
      @php
        $half = (int) ceil($user->skills->count() / 2);
        $skillCols = [$user->skills->slice(0, $half), $user->skills->slice($half)];
      @endphp
      <section id="skills" class="skills section-bg">
        <div class="container">
          <div class="section-title">
            <h2>Skills</h2>
          </div>
          <div class="row skills-content">
            @foreach($skillCols as $colIdx => $colSkills)
              <div class="col-lg-6" data-aos="fade-up" @if($colIdx > 0) data-aos-delay="100" @endif>
                @foreach($colSkills as $skill)
                  <div class="progress">
                    <span class="skill">{{ $skill->name }} <i class="val">{{ $skill->percentage }}%</i></span>
                    <div class="progress-bar-wrap">
                      <div class="progress-bar" role="progressbar" aria-valuenow="{{ $skill->percentage }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                  </div>
                @endforeach
              </div>
            @endforeach
          </div>
        </div>
      </section>
    @endif
    <!-- End Skills Section -->

    <!-- ======= Resume Section ======= -->
    <section id="resume" class="resume">
      <div class="container">

        <div class="section-title">
          <h2>Resume</h2>
          @if($portfolio->resume_summary)
            <p>{{ $portfolio->resume_summary }}</p>
          @endif
        </div>

        <div class="row">
          <div class="col-lg-6" data-aos="fade-up">
            <h3 class="resume-title">Summary</h3>
            <div class="resume-item pb-0">
              <h4>{{ $portfolio->full_name }}</h4>
              @if($portfolio->about_subtitle)<p><em>{{ $portfolio->about_subtitle }}</em></p>@endif
              <ul>
                @if($portfolio->city)<li>{{ $portfolio->city }}</li>@endif
                @if($portfolio->phone)<li>{{ $portfolio->phone }}</li>@endif
                @if($portfolio->email)<li>{{ $portfolio->email }}</li>@endif
              </ul>
            </div>

            @if($user->educations->isNotEmpty())
              <h3 class="resume-title">Education</h3>
              @foreach($user->educations as $edu)
                <div class="resume-item">
                  <h4>{{ $edu->degree }}</h4>
                  <h5>{{ $edu->start_year }}@if($edu->end_year) - {{ $edu->end_year }}@endif</h5>
                  <p><em>{{ $edu->institution }}</em></p>
                  @if($edu->description)<p>{{ $edu->description }}</p>@endif
                </div>
              @endforeach
            @endif

            @if(($portfolio->show_certifications && $user->certifications->isNotEmpty()) || ($portfolio->show_awards && $user->awards->isNotEmpty()))
              <h3 class="resume-title">Certifications &amp; Awards</h3>
              @if($portfolio->show_certifications)
                @foreach($user->certifications as $cert)
                  <div class="resume-item">
                    <h4>{{ $cert->title }}</h4>
                    @if($cert->issue_date)<h5>{{ $cert->issue_date }}</h5>@endif
                    <p><em>{{ $cert->issuer }}@if($cert->credential_id) &bull; ID: {{ $cert->credential_id }}@endif</em></p>
                  </div>
                @endforeach
              @endif
              @if($portfolio->show_awards)
                @foreach($user->awards as $award)
                  <div class="resume-item">
                    <h4>{{ $award->title }}</h4>
                    @if($award->award_date)<h5>{{ $award->award_date }}</h5>@endif
                    <p><em>{{ $award->issuer }}</em></p>
                    @if($award->description)<p>{{ $award->description }}</p>@endif
                  </div>
                @endforeach
              @endif
            @endif
          </div>

          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
            @if($user->experiences->isNotEmpty())
              <h3 class="resume-title">Professional Experience</h3>
              @foreach($user->experiences as $exp)
                <div class="resume-item">
                  <h4>{{ $exp->role }}, {{ $exp->company }}</h4>
                  <h5>{{ $exp->start_date }} : {{ $exp->is_current ? 'Present' : $exp->end_date }}</h5>
                  @if($exp->location)<p><em>{{ $exp->location }}</em></p>@endif
                  @if(count($exp->descriptionLines()) > 0)
                    <ul>
                      @foreach($exp->descriptionLines() as $line)
                        <li>{{ $line }}</li>
                      @endforeach
                    </ul>
                  @endif
                  @if($exp->skills_used)
                    <p><em>Skills: {{ $exp->skills_used }}</em></p>
                  @endif
                </div>
              @endforeach
            @endif
          </div>
        </div>

      </div>
    </section><!-- End Resume Section -->

    <!-- ======= Portfolio Section ======= -->
    @if($portfolio->show_portfolio && $user->projects->isNotEmpty())
      @php
        $categories = $user->projects->pluck('category')->filter()->unique();
      @endphp
      <section id="portfolio" class="portfolio section-bg">
        <div class="container">

          <div class="section-title">
            <h2>Portfolio</h2>
          </div>

          <div class="row" data-aos="fade-up">
            <div class="col-lg-12 d-flex justify-content-center">
              <ul id="portfolio-flters">
                <li data-filter="*" class="filter-active">All</li>
                @foreach($categories as $cat)
                  <li data-filter=".filter-{{ \Illuminate\Support\Str::slug($cat) }}">{{ ucfirst($cat) }}</li>
                @endforeach
              </ul>
            </div>
          </div>

          <div class="row portfolio-container" data-aos="fade-up" data-aos-delay="100">
            @foreach($user->projects as $project)
              <div class="col-lg-4 col-md-6 portfolio-item filter-{{ \Illuminate\Support\Str::slug($project->category ?: 'web') }}">
                <div class="portfolio-wrap">
                  <img src="{{ $project->imageUrl() }}" class="img-fluid" alt="{{ $project->title }}">
                  <div class="portfolio-links">
                    <a href="{{ $project->imageUrl() }}" data-gallery="portfolioGallery" class="portfolio-lightbox" title="{{ $project->title }} — {{ $project->short_description }}"><i class="bx bx-plus"></i></a>
                    @if($project->project_url || $project->github_url)
                      <a href="{{ $project->project_url ?: $project->github_url }}" target="_blank" rel="noopener" title="More Details"><i class="bx bx-link"></i></a>
                    @endif
                  </div>
                </div>
              </div>
            @endforeach
          </div>

        </div>
      </section>
    @endif
    <!-- End Portfolio Section -->

    <!-- ======= Services Section ======= -->
    @if($portfolio->show_services && $user->services->isNotEmpty())
      <section id="services" class="services">
        <div class="container">
          <div class="section-title">
            <h2>Services</h2>
          </div>
          <div class="row">
            @foreach($user->services as $idx => $service)
              <div class="col-lg-4 col-md-6 icon-box" data-aos="fade-up" data-aos-delay="{{ $idx * 100 }}">
                <div class="icon"><i class="bi {{ $service->icon ?: 'bi-briefcase' }}"></i></div>
                <h4 class="title"><a href="#contact">{{ $service->title }}</a></h4>
                <p class="description">{{ $service->description }}</p>
              </div>
            @endforeach
          </div>
        </div>
      </section>
    @endif
    <!-- End Services Section -->

    <!-- ======= Testimonials Section ======= -->
    @if($portfolio->show_testimonials && $user->testimonials->isNotEmpty())
      <section id="testimonials" class="testimonials section-bg">
        <div class="container">
          <div class="section-title">
            <h2>Testimonials</h2>
          </div>
          <div class="testimonials-slider swiper" data-aos="fade-up" data-aos-delay="100">
            <div class="swiper-wrapper">
              @foreach($user->testimonials as $idx => $testimonial)
                <div class="swiper-slide">
                  <div class="testimonial-item" data-aos="fade-up" data-aos-delay="{{ $idx * 100 }}">
                    <p>
                      <i class="bx bxs-quote-alt-left quote-icon-left"></i>
                      {{ $testimonial->quote }}
                      <i class="bx bxs-quote-alt-right quote-icon-right"></i>
                    </p>
                    <img src="{{ $testimonial->authorImageUrl() }}" class="testimonial-img" alt="{{ $testimonial->author_name }}">
                    <h3>{{ $testimonial->author_name }}</h3>
                    <h4>{{ $testimonial->author_role }}</h4>
                  </div>
                </div>
              @endforeach
            </div>
            <div class="swiper-pagination"></div>
          </div>
        </div>
      </section>
    @endif
    <!-- End Testimonials Section -->

    <!-- ======= Contact Section ======= -->
    <section id="contact" class="contact">
      <div class="container">
        <div class="section-title">
          <h2>Contact</h2>
        </div>

        <div class="row" data-aos="fade-in">
          <div class="{{ $portfolio->show_contact_form ? 'col-lg-5' : 'col-lg-12' }} d-flex align-items-stretch">
            <div class="info">
              @if($portfolio->address || $portfolio->city)
                <div class="address">
                  <i class="bi bi-geo-alt"></i>
                  <h4>Location:</h4>
                  <p>{{ $portfolio->address ?: $portfolio->city }}</p>
                </div>
              @endif

              @if($portfolio->email)
                <div class="email">
                  <i class="bi bi-envelope"></i>
                  <h4>Email:</h4>
                  <p>{{ $portfolio->email }}</p>
                </div>
              @endif

              @if($portfolio->phone)
                <div class="phone">
                  <i class="bi bi-phone"></i>
                  <h4>Call:</h4>
                  <p>{{ $portfolio->phone }}</p>
                </div>
              @endif

              @if(\App\Models\Portfolio::isTrustedMapUrl($portfolio->map_embed_url))
                <iframe src="{{ $portfolio->map_embed_url }}" width="100%" height="290" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
              @endif
            </div>
          </div>

          @if($portfolio->show_contact_form)
            <div class="col-lg-7 mt-5 mt-lg-0 d-flex align-items-stretch">
              <form action="{{ route('portfolio.contact', $user->username) }}" method="POST" class="php-email-form">
                @csrf
                <input type="text" name="website_hp" value="" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px;" aria-hidden="true">
                @if(session('contact_success'))
                  <div class="alert alert-success mb-3">{{ session('contact_success') }}</div>
                @endif
                @if($errors->any())
                  <div class="alert alert-danger mb-3">
                    @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                  </div>
                @endif
                <div class="row">
                  <div class="form-group col-md-6">
                    <label for="name">Your Name</label>
                    <input type="text" name="name" class="form-control" id="name" required>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="email">Your Email</label>
                    <input type="email" class="form-control" name="email" id="email" required>
                  </div>
                </div>
                <div class="form-group">
                  <label for="subject">Subject</label>
                  <input type="text" class="form-control" name="subject" id="subject" required>
                </div>
                <div class="form-group">
                  <label for="message">Message</label>
                  <textarea class="form-control" name="message" rows="8" required></textarea>
                </div>
                <div class="text-center"><button type="submit">Send Message</button></div>
              </form>
            </div>
          @endif
        </div>

      </div>
    </section><!-- End Contact Section -->

  </main><!-- End #main -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="{{ asset('assets/vendor/purecounter/purecounter.js') }}"></script>
  <script src="{{ asset('assets/vendor/aos/aos.js') }}"></script>
  <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/typed.js/typed.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/waypoints/noframework.waypoints.js') }}"></script>

  <!-- Template Main JS File -->
  <script src="{{ asset('assets/js/main.js') }}"></script>

</body>
</html>
