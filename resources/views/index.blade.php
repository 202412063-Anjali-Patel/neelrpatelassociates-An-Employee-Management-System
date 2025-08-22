<!DOCTYPE html>
<html lang="en">

  <head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <title>NEEL R PATEL & ASSOCIATES - SEO HTML5 Template</title>

    <!-- Bootstrap core CSS -->
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="assets2/css/fontawesome.css">
    <link rel="stylesheet" href="assets2/css/templatemo-space-dynamic.css">
    <link rel="stylesheet" href="assets2/css/animated.css">
    <link rel="stylesheet" href="assets2/css/owl.css">
<!--
    
TemplateMo 562 NEEL R PATEL & ASSOCIATES

https://templatemo.com/tm-562-space-dynamic

-->
  </head>

<body>

  <!-- ***** Preloader Start ***** -->
  <div id="js-preloader" class="js-preloader">
    <div class="preloader-inner">
      <span class="dot"></span>
      <div class="dots">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </div>
  </div>
  <!-- ***** Preloader End ***** -->

  <!-- ***** Header Area Start ***** -->
  <header class="header-area header-sticky wow slideInDown" data-wow-duration="0.75s" data-wow-delay="0s">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <nav class="main-nav">
            <!-- ***** Logo Start ***** -->
            <a href="index.html" class="logo">
              <h4>NEEL R PATEL<span> & ASSOCIATES</span></h4>
            </a>
            <!-- ***** Logo End ***** -->
            <!-- ***** Menu Start ***** -->
            <ul class="nav">
              <li class="scroll-to-section"><a href="#top" class="active">Home</a></li>
              <li class="scroll-to-section"><a href="#about">About Us</a></li>
              <li class="scroll-to-section"><a href="#services">Services</a></li>
              <li class="scroll-to-section"><a href="#contact">Contact Us</a></li> 
              <li class="scroll-to-section"><div class="main-red-button"><a href="{{ url(route('login')) }}">Login</a></div></li> 
            </ul>        
            <a class='menu-trigger'>
                <span>Menu</span>
            </a>
            <!-- ***** Menu End ***** -->
          </nav>
        </div>
      </div>
    </div>
  </header>
  <!-- ***** Header Area End ***** -->


  <div class="main-banner wow fadeIn" id="top" data-wow-duration="1s" data-wow-delay="0.5s">
    <div class="container">
      @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" style = "margin-top : -70px;">
          <strong>Success!</strong> {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert" style = "margin-top : -70px;">
          <strong>Error!</strong> {{ session('error') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      <div class="row">
        <div class="col-lg-12">
          <div class="row">
            <div class="col-lg-6 align-self-center">
              <div class="left-content header-text wow fadeInLeft" data-wow-duration="1s" data-wow-delay="1s">
                <h6>Welcome to NEEL R PATEL & ASSOCIATES</h6>
                <h2>Your<em> Business Partner</em> <br><span>Without sharing your </span>Profit</h2>
                <p>Since 2014 providing service in the field of accounting,<br> audit, tax deducations and other finance-related services.</p>
                <form id="search" action="#" method="GET">
                  <fieldset>
                    <input type="address" name="address" class="email" placeholder="Book an appointment now!" autocomplete="on" required>
                  </fieldset>
                  <fieldset>
                    <button type="submit" class="main-button">Contact Us</button>
                  </fieldset>
                </form>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="right-image wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.5s">
                <img src="assets2/images/banner-right-image.png" alt="team meeting">
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div id="about" class="about-us section">
    <div class="container">
      <div class="row">
        <div class="col-lg-4">
          <div class="left-image wow fadeIn" data-wow-duration="1s" data-wow-delay="0.2s">
            <img src="assets2/images/about-left-image.png" alt="person graphic">
          </div>
        </div>
        <div class="col-lg-8 align-self-center">
          <div class="services">
            <div class="row">
              <div class="col-lg-6">
                <div class="item wow fadeIn" data-wow-duration="1s" data-wow-delay="0.5s">
                  <div class="icon">
                    <img src="assets2/images/service-icon-01.png" alt="reporting">
                  </div>
                  <div class="right-text">
                    <h4>Accounting & Bookkeeping</h4>
                    <p>Accounting and bookkeeping services to ensure accurate financial records</p>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="item wow fadeIn" data-wow-duration="1s" data-wow-delay="0.7s">
                  <div class="icon">
                    <img src="assets2/images/service-icon-02.png" alt="">
                  </div>
                  <div class="right-text">
                    <h4>Tax Planning & Preparation </h4>
                    <p>Individuals and Businesses minimize tax liabilities and maximize tax savings.</p>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="item wow fadeIn" data-wow-duration="1s" data-wow-delay="0.9s">
                  <div class="icon">
                    <img src="assets2/images/service-icon-03.png" alt="">
                  </div>
                  <div class="right-text">
                    <h4>Auditing & Assurance</h4>
                    <p>Audit and Assurance services to provide financial statements.</p>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="item wow fadeIn" data-wow-duration="1s" data-wow-delay="1.1s">
                  <div class="icon">
                    <img src="assets2/images/service-icon-04.png" alt="">
                  </div>
                  <div class="right-text">
                    <h4>Business Consulting</h4>
                    <p>Strategic business consulting services to help companies improve performance.</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div id="services" class="our-services section">
    <div class="container">
      <div class="row">
        <div class="col-lg-6 align-self-center  wow fadeInLeft" data-wow-duration="1s" data-wow-delay="0.2s">
          <div class="left-image">
            <img src="assets2/images/services-left-image.png" alt="">
          </div>
        </div>
        <div class="col-lg-6 wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.2s">
          <div class="section-heading">
            <h2>Grow your Business with our <em>Accounting</em> service</h2>
            <p>NEEL R PATEL & ASSOCIATES is a dedicated team of financial professionals providing expert accounting, tax, and consulting services to individuals and businesses.</p>
          </div>
          <div class="row">
            <div class="col-lg-12">
              <div class="first-bar progress-skill-bar">
                <h4>Tax Planning & Preparation</h4>
                <span>84%</span>
                <div class="filled-bar"></div>
                <div class="full-bar"></div>
              </div>
            </div>
            <div class="col-lg-12">
              <div class="second-bar progress-skill-bar">
                <h4>Financial Reporting & Analysis</h4>
                <span>88%</span>
                <div class="filled-bar"></div>
                <div class="full-bar"></div>
              </div>
            </div>
            <div class="col-lg-12">
              <div class="third-bar progress-skill-bar">
                <h4>Auditing & Assurance</h4>
                <span>94%</span>
                <div class="filled-bar"></div>
                <div class="full-bar"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div id="blog" class="our-blog section">
    <div class="container">
      <div class="row">
        <div class="col-lg-6 wow fadeInDown" data-wow-duration="1s" data-wow-delay="0.25s">
          <div class="section-heading">
            <h2>Check Out What <em>Services</em><span> We</span> Provide!</h2>
          </div>
        </div>
        <div class="col-lg-6 wow fadeInDown" data-wow-duration="1s" data-wow-delay="0.25s">
          <div class="top-dec">
            <img src="assets2/images/blog-dec.png" alt="">
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-12 wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.25s">
          <div class="right-list">
            <ul> 
              <li>
                <div class="right-image" style = "margin-right : 2em;">
                  <a href="#"><img src="assets2/images/blog-thumb-01.jpg" alt=""></a>
                </div>
                <div class="left-content align-self-center">
                  <a><h4>Income Tax</h4></a>
                  <span style = "color : gray;">Worried on how to do tax planning? Does the income tax deadline panic you? you can always count on our expert assistance for all your income tax-related queries.</span>
                  <p></p>
                </div>
              </li>

              <li>
                <div class="left-content align-self-center">
                  <a><h4>Auditing</h4></a>
                  <span>Be it Tax Audit, GST Audit, Statutory audit or any other assurance services; allow our experts to handle your auditing needs with precision and professionalism.</span>
                  <p></p>
                </div>
                <div class="right-image">
                  <a href="#"><img src="assets2/images/blog-thumb-01.jpg" alt=""></a>
                </div>
              </li>

              <li>
                <div class="right-image" style = "margin-right : 2em;">
                  <a href="#"><img src="assets2/images/blog-thumb-01.jpg" alt=""></a>
                </div>
                <div class="left-content align-self-center">
                  <a><h4>GST</h4></a>
                  <span>From GST registration, preparation and filing of returns and others, representation, advisory.. let our team guide you through the complexities of the GST compliance.</span>
                  <p></p>
                </div>
              </li>

              <li>
                <div class="left-content align-self-center">
                  <a><h4>Company Formation</h4></a>
                  <span>Incorporating a new business, start it with confidence with our expert assitance in company formation.</span>
                  <p></p>
                </div>
                <div class="right-image">
                  <a href="#"><img src="assets2/images/blog-thumb-01.jpg" alt=""></a>
                </div>
              </li>

              <li>
                <div class="right-image" style = "margin-right : 2em;">
                  <a href="#"><img src="assets2/images/blog-thumb-01.jpg" alt=""></a>
                </div>
                <div class="left-content align-self-center">
                  <a><h4>Corporate Compliances</h4></a>
                  <span>Let complicated tax and compliance be made practical, to make it an enabler for business growth with our comprehensive corporate compliance solutions.</span>
                  <p></p>
                </div>
              </li>

              <li>
                <div class="left-content align-self-center">
                  <a><h4>Taxation</h4></a>
                  <span>Our services cater to the unique taxation needs of non-residents, ensuring compliance with both indian and foreign tax regulations.</span>
                  <p></p>
                </div>
                <div class="right-image">
                  <a href="#"><img src="assets2/images/blog-thumb-01.jpg" alt=""></a>
                </div>
              </li>

            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div id="contact" class="contact-us section">
    <div class="container">
      <div class="row">
        <div class="col-lg-6 align-self-center wow fadeInLeft" data-wow-duration="0.5s" data-wow-delay="0.25s">
          <div class="section-heading">
            <h2>Feel Free To Contact Us</h2>
            <p>Our expert will guide you.</p>
            <div class="phone-info">
              <h4 style = "margin-bottom : 0.5em;"><span><i class="fa fa-phone"></i> <a href="#">9327622459</a></span></h4>
              <h4 style = "margin-bottom : 0.5em;"><span><i class="fa fa-phone"></i> <a href="#">9723639670</a></span></h4>
              <h4 style = "margin-bottom : 0.5em;"><span><i class="fa fa-envelope"></i> <a href="#">Neel9042@gmail.com</a></span></h4>
              <h4 style = "margin-bottom : 0.5em;"><span><i class="fa fa-home"></i> <a href="#">FF 1-5, 9-10, SIDDHI VINAYAK ARCADE ODHAV CROSS ROADE, Sardar patel ring rode, near SHABRI HOTEL, Odhav, Ahmedabad, Gujarat 382430</a></span></h4>
            </div>
          </div>
        </div>
        <div class="col-lg-6 wow fadeInRight" data-wow-duration="0.5s" data-wow-delay="0.25s">

          <form id="contact" action="{{ route('contact_form_submission') }}" method="post">
            @csrf
            <div class="row">
              <div class="col-lg-12">
                <fieldset>
                  <input type="name" name="name" id="name" placeholder="Name" autocomplete="on" required>
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <input type="text" name="email" id="email" pattern="[^ @]*@[^ @]*" placeholder="Your Email" required="">
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <textarea name="message" type="text" class="form-control" id="message" placeholder="Message" required=""></textarea>  
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <button type="submit" id="form-submit" class="main-button ">Send Message</button>
                </fieldset>
              </div>
            </div>
            <div class="contact-dec">
              <img src="assets2/images/contact-decoration.png" alt="">
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <footer>
    <div class="container">
      <div class="row">
        <div class="col-lg-12 wow fadeIn" data-wow-duration="1s" data-wow-delay="0.25s">
          <p>© Copyright 2025 | <span style = "color : #023c6c">NEEL R PATEL & ASSOCIATES</span> | All Rights Reserved.           
        </div>
      </div>
    </div>
  </footer>
  <!-- Scripts -->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets2/js/owl-carousel.js"></script>
  <script src="assets2/js/animation.js"></script>
  <script src="assets2/js/imagesloaded.js"></script>
  <script src="assets2/js/templatemo-custom.js"></script>

</body>
</html>

 <!-- --------------- please do not remove this code block ------------------- -->
    @if(Session::has('adminCreatedMsg'))
        <script>
            alert("{{ Session::get('adminCreatedMsg') }}");
        </script>
    @endif
 <!-- ------------------------------------------------------------------------- -->