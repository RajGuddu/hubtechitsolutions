
<div class="edu-breadcrumb-area breadcrumb-style-2 ">
    <?php $image = $banner->brochure??''?>
    <img src="<?= base_url(IMAGE_PATH.$image) ?>" class="breadcrumb-bg" alt="">
    <div class="container breadcrumb-content">
        <div class="breadcrumb-inner">
            <div class="page-title">
                <h1 class="title"><?=$banner->main_title??''?></h1>
                <h3 class="text-white mt-3"><?=$banner->sub_title ?? ''?></h3>
            </div>
            <ul class="edu-breadcrumb">
                <li class="breadcrumb-item"><a href="<?=base_url(); ?>">Home</a></li>
                
                <li class="separator"><i class="icon-angle-right"></i></li>
                <li class="breadcrumb-item active" aria-current="page">About Us</li>
            </ul>
        </div>
    </div>
</div>

<!-- =========================================================
     ABOUT INTRO
========================================================= -->
<section class="edu-section-gap about-pro-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <!-- IMAGE -->
            <div class="col-lg-6">
                <div class="about-image-wrap">
                    <img src="<?= base_url('public/assets/images/about/about-12.webp') ?>"
                         class="about-main-image"
                         alt="About Us">
                    <div class="about-float-card">
                        <div class="d-flex align-items-center gap-3">
                            <div class="about-float-icon">
                                <div class="about-float-icon">
                                    <span>✓</span>
                                </div>
                            </div>
                            <div>
                                <strong class="d-block fs-5">Learn & Grow</strong>
                                <small class="text-muted">
                                    Build your future
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- CONTENT -->
            <div class="col-lg-6">
                <div class="about-label">
                    <span></span>
                    About Our Institution
                </div>
                <h2 class="about-pro-title">
                    Building Skills.
                    <span >Creating Opportunities.</span>
                </h2>
                <p class="about-pro-text">
                    We believe that education should do more than provide
                    information. It should build confidence, develop practical
                    skills and open doors to new opportunities.
                </p>
                <p class="about-pro-text">
                    Our learning programs are designed to provide students and
                    aspiring professionals with meaningful knowledge, practical
                    skills and the right guidance to move confidently toward
                    their goals.
                </p>
                <div class="about-check-list">
                    <div class="about-check-item">
                        <i class="ri-check-line"></i>
                        Practical Learning
                    </div>
                    <div class="about-check-item">
                        <i class="ri-check-line"></i>
                        Career Focused
                    </div>
                    <div class="about-check-item">
                        <i class="ri-check-line"></i>
                        Expert Guidance
                    </div>
                    <div class="about-check-item">
                        <i class="ri-check-line"></i>
                        Student Support
                    </div>
                </div>
                <a href="<?= base_url('courses') ?>" class="about-pro-btn">
                    Explore Courses
                    <i class="ri-arrow-right-line"></i>
                </a>
            </div>
        </div>
    </div>
</section>
<!-- =========================================================
     STATISTICS
========================================================= -->
<section class="about-stat-area">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-6">
                <div class="about-stat">
                    <h3>50+</h3>
                    <p>Courses & Programs</p>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="about-stat">
                    <h3>1000+</h3>
                    <p>Happy Learners</p>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="about-stat">
                    <h3>100+</h3>
                    <p>Certificates Issued</p>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="about-stat">
                    <h3>100%</h3>
                    <p>Learning Support</p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- =========================================================
     MISSION / VISION
========================================================= -->
<section class="edu-section-gap about-purpose">
    <div class="container">
        <div class="about-heading">
            <small>Our Purpose</small>
            <h2>
                Learning With a
                <span>Purpose</span>
            </h2>
            <p>
                Our focus is to create an environment where learning becomes
                practical, accessible and valuable for every student.
            </p>
        </div>
        <div class="row g-4">
            <!-- Mission -->
            <div class="col-lg-6">
                <div class="purpose-card">
                    <div class="purpose-icon">
                        <i class="ri-focus-3-line"></i>
                    </div>
                    <h4>Our Mission</h4>
                    <p>
                        To provide quality and practical education that helps
                        learners develop useful skills, improve their knowledge
                        and become confident in their personal and professional
                        journey.
                    </p>
                </div>
            </div>
            <!-- Vision -->
            <div class="col-lg-6">
                <div class="purpose-card">
                    <div class="purpose-icon">
                        <i class="ri-eye-line"></i>
                    </div>
                    <h4>Our Vision</h4>
                    <p>
                        To create a learning community where every individual
                        gets the opportunity to learn, grow and build a better
                        future through knowledge and skills.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- =========================================================
     WHY CHOOSE US
========================================================= -->
<section class="edu-section-gap why-area">
    <div class="container">
        <div class="about-heading">
            <small>Why Choose Us</small>
            <h2>
                More Than Just
                <span>Learning</span>
            </h2>
            <p>
                We focus on creating a complete learning experience that helps
                students gain knowledge, confidence and practical skills.
            </p>
        </div>
        <div class="row g-4">
            <!-- Card 1 -->
            <div class="col-lg-4 col-md-6">
                <div class="why-card">
                    <div class="why-icon">
                        <i class="ri-book-open-line"></i>
                    </div>
                    <h4>Quality Education</h4>
                    <p>
                        Structured learning programs designed to make concepts
                        easier to understand and skills easier to apply.
                    </p>
                </div>
            </div>
            <!-- Card 2 -->
            <div class="col-lg-4 col-md-6">
                <div class="why-card">
                    <div class="why-icon">
                        <i class="ri-user-star-line"></i>
                    </div>
                    <h4>Expert Guidance</h4>
                    <p>
                        Proper guidance and support to help learners understand
                        their path and move forward with confidence.
                    </p>
                </div>
            </div>
            <!-- Card 3 -->
            <div class="col-lg-4 col-md-6">
                <div class="why-card">
                    <div class="why-icon">
                        <i class="ri-briefcase-line"></i>
                    </div>
                    <h4>Career Oriented</h4>
                    <p>
                        Practical skills and knowledge that can help learners
                        prepare for future academic and career opportunities.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- =========================================================
     CTA
========================================================= -->
<section class="edu-section-gap">
    <div class="container">
        <div class="about-cta">
            <div class="about-cta-content">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <h2>
                            Your Learning Journey Starts Here
                        </h2>
                        <p>
                            Explore our courses, develop new skills and take
                            your next step toward a brighter future.
                        </p>
                    </div>
                    <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                        <a href="<?= base_url('courses') ?>"
                           class="about-cta-btn">
                            View Courses
                            <i class="ri-arrow-right-line"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
    