<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ThinkingMinds | Course Detail</title>

  <!-- Favicon -->
  <link rel="shortcut icon" href="assets/img/favicon.ico" type="image/x-icon">

  <!-- Font awesome -->
  <link href="assets/css/font-awesome.css" rel="stylesheet">
  <!-- Bootstrap -->
  <link href="assets/css/bootstrap.css" rel="stylesheet">
  <!-- Slick slider -->
  <link rel="stylesheet" type="text/css" href="assets/css/slick.css">
  <!-- Fancybox slider -->
  <link rel="stylesheet" href="assets/css/jquery.fancybox.css" type="text/css" media="screen" />
  <!-- Theme color -->
  <link id="switcher" href="assets/css/theme-color/default-theme.css" rel="stylesheet">

  <!-- Main style sheet -->
  <link href="assets/css/style.css" rel="stylesheet">


  <!-- Google Fonts -->
  <link href='https://fonts.googleapis.com/css?family=Montserrat:400,700' rel='stylesheet' type='text/css'>
  <link href='https://fonts.googleapis.com/css?family=Roboto:400,400italic,300,300italic,500,700' rel='stylesheet'
    type='text/css'>


  <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->

</head>

<body>
  <a class="scrollToTop" href="#">
    <i class="fa fa-angle-up"></i>
  </a>
  <!-- END SCROLL TOP BUTTON -->

  <!-- Start header  -->
  <header id="mu-header">
    <div class="container">
      <div class="row">
        <div class="col-lg-12 col-md-12">
          <div class="mu-header-area">
            <div class="row">
              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                <div class="mu-header-top-left">
                  <div class="mu-top-email">
                    <i class="fa fa-envelope"></i>
                    <span>tminds2212@gmail.com</span>
                  </div>
                  <div class="mu-top-phone">
                    <i class="fa fa-phone"></i>
                    <span>+91 9552495373 | +91 8412978749</span>
                  </div>
                </div>
              </div>
              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                <div class="mu-header-top-right">
                  <nav>
                    <ul class="mu-top-social-nav">
                      <li><a href="#"><span class="fa fa-facebook"></span></a></li>
                      <li><a href="#"><span class="fa fa-twitter"></span></a></li>
                      <li><a href="#"><span class="fa fa-google-plus"></span></a></li>
                      <li><a href="#"><span class="fa fa-linkedin"></span></a></li>
                      <li><a href="#"><span class="fa fa-youtube"></span></a></li>
                    </ul>
                  </nav>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>
  <!-- End header  -->
  <!-- Start menu -->
  <section id="mu-menu">
    <nav class="navbar navbar-default" role="navigation">
      <div class="container">
        <div class="navbar-header">
          <!-- FOR MOBILE VIEW COLLAPSED BUTTON -->
          <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar"
            aria-expanded="false" aria-controls="navbar">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>
          <!-- LOGO -->
          <!-- TEXT BASED LOGO -->
          <a class="navbar-brand" href="index.php"><i class="fa fa-university"></i><span>Thinking</span><span
              style="color: rgb(46, 46, 245);">Minds</a>
          <!-- IMG BASED LOGO  
         <a class="navbar-brand" href="index.html"><img src="assets/img/logo.png" alt="logo"></a> -->
        </div>
        <div id="navbar" class="navbar-collapse collapse">
          <ul id="top-menu" class="nav navbar-nav navbar-right main-nav">
            <li><a href="index.php">Home</a></li>
            <li class="dropdown active">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown">Course <span
                  class="fa fa-angle-down"></span></a>
              <ul class="dropdown-menu" role="menu">
                <li><a href="course.php">Course Archive</a></li>
                <li><a href="course-detail.php">Course Detail</a></li>
              </ul>
            </li>
            <li><a href="gallery.php">Gallery</a></li>
            <!--<li class="dropdown">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown">Blog <span class="fa fa-angle-down"></span></a>
              <ul class="dropdown-menu" role="menu">
                <li><a href="blog-archive.html">Blog Archive</a></li>                
                <li><a href="blog-single.html">Blog Single</a></li>                
              </ul>
            </li>-->
            <li><a href="contact.php">Contact</a></li>
            <li><a href="404.php">404 Page</a></li>
            <li><a href="#" id="mu-search-icon"><i class="fa fa-search"></i></a></li>
          </ul>
        </div><!--/.nav-collapse -->
      </div>
    </nav>
  </section>
  <!-- End menu -->
  <!-- Start search box -->
  <div id="mu-search">
    <div class="mu-search-area">
      <button class="mu-search-close"><span class="fa fa-close"></span></button>
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <form class="mu-search-form">
              <input type="search" placeholder="Type Your Keyword(s) & Hit Enter">
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- End search box -->
  <!-- Page breadcrumb -->
  <section id="mu-page-breadcrumb">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <div class="mu-page-breadcrumb-area">
            <h2>Course Detail</h2>
            <ol class="breadcrumb">
              <li><a href="index.php">Home</a></li>
              <li class="active">Course Detail</li>
            </ol>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- End breadcrumb -->
  <section id="mu-course-content">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <div class="mu-course-content-area">
            <div class="row">
              <div class="col-md-9">
                <!-- start course content container -->
                <div class="mu-course-container mu-course-details">
                  <div class="row">
                    <div class="col-md-12">
                      <div class="mu-latest-course-single">
                        <figure class="mu-latest-course-img">
                          <a href="#"><img src="assets/img/courses/mern.png" alt="img"></a>
                          <figcaption class="mu-latest-course-imgcaption">
                            <a href="#">MERN Stack</a>
                            <span><i class="fa fa-clock-o"></i>6 Month+</span>
                          </figcaption>
                        </figure>
                        <div class="mu-latest-course-single-content">
                          <h2><a href="payment.php">Master MERN Stack Fast!</a></h2>
                          <h4>Course Information</h4>
                          <ul>
                            <li> <span>Course Price</span> <span>30000 rs.</span></li>
                            <li> <span>Place</span> <span>Akole/Remote</span></li>
                            <li> <span>Total Students</span> <span>50+</span></li>
                            <li> <span>Course Duration</span> <span>6 Month+</span></li>
                            <li> <span>Course Start</span> <span>15 April 2025</span></li>
                          </ul>
                          <h4>Description</h4>
                          <p>The Java Full Stack course at Thinking Minds Institute is designed to teach you everything
                            you need to become a skilled full stack developer.</p>

                          <blockquote>
                            <p> You'll learn both front-end (like HTML, CSS, JavaScript) and back-end (like Java, Spring
                              Boot) technologies, along with databases and tools like Git. </p>
                          </blockquote>
                          <p>The course includes hands-on projects, real-world examples, and guidance from experienced
                            instructors to help you build a strong portfolio and prepare for a career in software
                            development.

                          </p>


                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- end course content container -->
                <!-- start related course item -->
                <div class="row">
                  <div class="col-md-12">
                    <div class="mu-related-item">
                      <h3>Related Courses</h3>
                      <div class="mu-related-item-area">
                        <div id="mu-related-item-slide">
                          <div class="col-md-6">
                            <div class="mu-latest-course-single">
                              <figure class="mu-latest-course-img">
                                <a href="#"><img alt="img" src="assets/img/courses/c.png"></a>
                                <figcaption class="mu-latest-course-imgcaption">
                                  <a href="#">C Language</a>
                                  <span><i class="fa fa-clock-o"></i>30 Days</span>
                                </figcaption>
                              </figure>
                              <div class="mu-latest-course-single-content">
                                <h4><a href="#">Masters In C Language.!</a></h4>
                                <p>The C Language course at Thinking Minds Institute teaches you the fundamentals of
                                  programming, from basic syntax to advanced concepts, preparing you for a strong
                                  foundation in coding and software development.</p>
                                <div class="mu-latest-course-single-contbottom">
                                  <a href="#" class="mu-course-details">Enroll</a>
                                  <span href="#" class="mu-course-price">5000 rs.</span>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-6">
                            <div class="mu-latest-course-single">
                              <figure class="mu-latest-course-img">
                                <a href="#"><img alt="img" src="assets/img/courses/dst.png"></a>
                                <figcaption class="mu-latest-course-imgcaption">
                                  <a href="#">Data Structure</a>
                                  <span><i class="fa fa-clock-o"></i>45 Days</span>
                                </figcaption>
                              </figure>
                              <div class="mu-latest-course-single-content">
                                <h4><a href="#">Master In Data Structure.!</a></h4>
                                <p>The Data Structures course at Thinking Minds Institute helps you master essential
                                  concepts like arrays, linked lists, trees, and algorithms, enabling you to write
                                  efficient and optimized code for real-world problem-solving.</p>
                                <div class="mu-latest-course-single-contbottom">
                                  <a href="#" class="mu-course-details">Enroll</a>
                                  <span href="#" class="mu-course-price">7000 rs.</span>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-6">
                            <div class="mu-latest-course-single">
                              <figure class="mu-latest-course-img">
                                <a href="#"><img alt="img" src="assets/img/courses/da.png"></a>
                                <figcaption class="mu-latest-course-imgcaption">
                                  <a href="#">Data Analist</a>
                                  <span><i class="fa fa-clock-o"></i>90 Days</span>
                                </figcaption>
                              </figure>
                              <div class="mu-latest-course-single-content">
                                <h4><a href="#">Masters In Data Analist.!</a></h4>
                                <p>The Data Analyst course at Thinking Minds Institute equips you with skills in data
                                  analysis, visualization, and tools like Excel, SQL, and Python, preparing you to
                                  analyze and interpret data for informed decision-making.</p>
                                <div class="mu-latest-course-single-contbottom">
                                  <a href="#" class="mu-course-details">Enroll</a>
                                  <span href="#" class="mu-course-price">15000 rs.</span>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-6">
                            <div class="mu-latest-course-single">
                              <figure class="mu-latest-course-img">
                                <a href="#"><img alt="img" src="assets/img/courses/core java.png"></a>
                                <figcaption class="mu-latest-course-imgcaption">
                                  <a href="#">Core Java</a>
                                  <span><i class="fa fa-clock-o"></i>30 Days</span>
                                </figcaption>
                              </figure>
                              <div class="mu-latest-course-single-content">
                                <h4><a href="#">MAsters In Core Java.!</a></h4>
                                <p>The Core Java course at Thinking Minds Institute teaches you the fundamentals of Java
                                  programming, including OOP concepts, data types, and control structures, to build a
                                  strong foundation for advanced Java development.</p>
                                <div class="mu-latest-course-single-contbottom">
                                  <a href="#" class="mu-course-details">Enroll</a>
                                  <span href="#" class="mu-course-price">6000 rs.</span>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- end start related course item -->
              </div>
              <div class="col-md-3">
                <!-- start sidebar -->
                <aside class="mu-sidebar">
                  <!-- start single sidebar -->
                  <div class="mu-single-sidebar">
                    <h3>Categories</h3>
                    <ul class="mu-sidebar-catg">
                      <li><a href="#">Web Design</a></li>
                      <li><a href="">Web Development</a></li>
                      <li><a href="">MEAN Stack</a></li>
                      <li><a href="">Python Full Stack</a></li>
                      <li><a href="">Cyber Security</a></li>
                      <li><a href="">SAP</a></li>
                    </ul>
                  </div>
                  <!-- end single sidebar -->
                  <!-- start single sidebar -->
                  <div class="mu-single-sidebar">
                    <h3>Popular Course</h3>
                    <div class="mu-sidebar-popular-courses">
                      <div class="media">
                        <div class="media-left">
                          <a href="#">
                            <img class="media-object" src="assets/img/courses/java.png" alt="img">
                          </a>
                        </div>
                        <div class="media-body">
                          <h4 class="media-heading"><a href="#">Java Full-Stack</a></h4>
                          <span class="popular-course-price">22000rs.</span>
                        </div>
                      </div>
                      <div class="media">
                        <div class="media-left">
                          <a href="#">
                            <img class="media-object" src="assets/img/courses/mean.png" alt="img">
                          </a>
                        </div>
                        <div class="media-body">
                          <h4 class="media-heading"><a href="#">MEAN Stack</a></h4>
                          <span class="popular-course-price">30000 rs.</span>
                        </div>
                      </div>
                      <div class="media">
                        <div class="media-left">
                          <a href="#">
                            <img class="media-object" src="assets/img/courses/python.png" alt="img">
                          </a>
                        </div>
                        <div class="media-body">
                          <h4 class="media-heading"><a href="#">Python Full-Stack</a></h4>
                          <span class="popular-course-price">25000rs.</span>
                        </div>
                      </div>
                    </div>
                  </div>
                  <!-- end single sidebar -->

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Start footer -->
  <footer id="mu-footer">
    <!-- start footer top -->
    <div class="mu-footer-top">
      <div class="container">
        <div class="mu-footer-top-area">
          <div class="row">
            <div class="col-lg-3 col-md-3 col-sm-3">
              <div class="mu-footer-widget">
                <h4>Information</h4>
                <ul>
                  <li><a href="#">About Us</a></li>
                  <li><a href="">Features</a></li>
                  <li><a href="">Course</a></li>
                  <li><a href="">Event</a></li>
                  <li><a href="">Sitemap</a></li>
                  <li><a href="">Term Of Use</a></li>
                </ul>
              </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-3">
              <div class="mu-footer-widget">
                <h4>Student Help</h4>
                <ul>
                  <li><a href="">Get Started</a></li>
                  <li><a href="#">My Questions</a></li>
                  <li><a href="">Download Files</a></li>
                  <li><a href="">Latest Course</a></li>
                  <li><a href="">Academic News</a></li>
                </ul>
              </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-3">
              <div class="mu-footer-widget">
                <h4>News letter</h4>
                <p>Get latest update, news & academic offers</p>
                <form class="mu-subscribe-form">
                  <input type="email" placeholder="Type your Email">
                  <button class="mu-subscribe-btn" type="submit">Subscribe!</button>
                </form>
              </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-3">
              <div class="mu-footer-widget">
                <h4>Contact</h4>
                <address>
                  <p>K.G road, Near Pathik Hotel,Akole 422-601, Ahilyanagar</p>
                  <p>Phone: +91
                    9552495373<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;+91
                    8412978749 </p>
                  <p>Website: www.thinkingminds.tech</p>
                  <p>Email: tminds2212@gmail.com</p>
                </address>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- end footer top -->
    <!-- start footer bottom -->
    <div class="mu-footer-bottom">
      <div class="container">
        <div class="mu-footer-bottom-area">
          <p>&copy; All Right Reserved. <a href="http://www.markups.io/" rel="nofollow">ThinkingMinds</a></p>
        </div>
      </div>
    </div>
    <!-- end footer bottom -->
  </footer>
  <!-- End footer -->



  <!-- jQuery library -->
  <script src="assets/js/jquery.min.js"></script>
  <!-- Include all compiled plugins (below), or include individual files as needed -->
  <script src="assets/js/bootstrap.js"></script>
  <!-- Slick slider -->
  <script type="text/javascript" src="assets/js/slick.js"></script>
  <!-- Counter -->
  <script type="text/javascript" src="assets/js/waypoints.js"></script>
  <script type="text/javascript" src="assets/js/jquery.counterup.js"></script>
  <!-- Mixit slider -->
  <script type="text/javascript" src="assets/js/jquery.mixitup.js"></script>
  <!-- Add fancyBox -->
  <script type="text/javascript" src="assets/js/jquery.fancybox.pack.js"></script>

  <!-- Custom js -->
  <script src="assets/js/custom.js"></script>

</body>

</html>