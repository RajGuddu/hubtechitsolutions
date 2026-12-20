<!--=====================================-->
<!--=        Gallery Banner Start       =-->
<!--=====================================-->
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
                <li class="breadcrumb-item active" aria-current="page">Gallery</li>
            </ul>
        </div>
    </div>
</div>
<!--=====================================-->
<!--=         Gallery Area Start        =-->
<!--=====================================-->
<section class="edu-section-gap gallery-page-area">
    <div class="container">
        <!-- Section Heading -->
        <div class="gallery-section-heading text-center">
            <span>MEMORABLE MOMENTS</span>
            <h2>
                Explore Our <strong>Gallery</strong>
            </h2>
            <p>
                Take a look at some of our activities, events and
                memorable moments.
            </p>
        </div>
        <!-- Gallery -->
        <div class="gallery-grid">
            <!-- Gallery Item -->
            <?php if(!empty($galleries)){
            foreach($galleries as $list){ ?>
            <div class="gallery-item">
                <a href="<?=base_url('public/assets/upload/images/'.$list->image)?>"
                   class="gallery-image"
                   data-gallery="gallery">
                    <img src="<?=base_url('public/assets/upload/images/'.$list->image)?>"
                         alt="Gallery Image 1">
                    <div class="gallery-overlay">
                        <span>
                            <i class="icon-zoom-in"></i>
                        </span>
                    </div>
                </a>
            </div>
            <?php } } /*?>
            <div class="gallery-item">
                <a href="<?=base_url('public/assets/images/event/event-02.jpg')?>"
                   class="gallery-image"
                   data-gallery="gallery">
                    <img src="<?=base_url('public/assets/images/event/event-02.jpg')?>"
                         alt="Gallery Image 2">
                    <div class="gallery-overlay">
                        <span>
                            <i class="icon-zoom-in"></i>
                        </span>
                    </div>
                </a>
            </div>
            <div class="gallery-item">
                <a href="<?=base_url('public/assets/images/event/event-03.jpg')?>"
                   class="gallery-image"
                   data-gallery="gallery">
                    <img src="<?=base_url('public/assets/images/event/event-03.jpg')?>"
                         alt="Gallery Image 3">
                    <div class="gallery-overlay">
                        <span>
                            <i class="icon-zoom-in"></i>
                        </span>
                    </div>
                </a>
            </div>
            <div class="gallery-item">
                <a href="<?=base_url('public/assets/images/faq/faq-08.webp')?>"
                   class="gallery-image"
                   data-gallery="gallery">
                    <img src="<?=base_url('public/assets/images/faq/faq-08.webp')?>"
                         alt="Gallery Image 4">
                    <div class="gallery-overlay">
                        <span>
                            <i class="icon-zoom-in"></i>
                        </span>
                    </div>
                </a>
            </div>
            <div class="gallery-item">
                <a href="<?=base_url('public/assets/images/faq/faq-03.jpg')?>"
                   class="gallery-image"
                   data-gallery="gallery">
                    <img src="<?=base_url('public/assets/images/faq/faq-03.jpg')?>"
                         alt="Gallery Image 5">
                    <div class="gallery-overlay">
                        <span>
                            <i class="icon-zoom-in"></i>
                        </span>
                    </div>
                </a>
            </div>
            <div class="gallery-item">
                <a href="<?=base_url('public/assets/images/others/campus-01.webp')?>"
                   class="gallery-image"
                   data-gallery="gallery">
                    <img src="<?=base_url('public/assets/images/others/campus-01.webp')?>"
                         alt="Gallery Image 6">
                    <div class="gallery-overlay">
                        <span>
                            <i class="icon-zoom-in"></i>
                        </span>
                    </div>
                </a>
            </div>
            <div class="gallery-item">
                <a href="<?=base_url('public/assets/images/about/about-01.webp')?>"
                   class="gallery-image"
                   data-gallery="gallery">
                    <img src="<?=base_url('public/assets/images/about/about-01.webp')?>"
                         alt="Gallery Image 7">
                    <div class="gallery-overlay">
                        <span>
                            <i class="icon-zoom-in"></i>
                        </span>
                    </div>
                </a>
            </div>
            <div class="gallery-item">
                <a href="<?=base_url('public/assets/images/about/about-11.webp')?>"
                   class="gallery-image"
                   data-gallery="gallery">
                    <img src="<?=base_url('public/assets/images/about/about-11.webp')?>"
                         alt="Gallery Image 8">
                    <div class="gallery-overlay">
                        <span>
                            <i class="icon-zoom-in"></i>
                        </span>
                    </div>
                </a>
            </div>
            <div class="gallery-item">
                <a href="<?=base_url('public/assets/images/blog/blog-21.jpg')?>"
                   class="gallery-image"
                   data-gallery="gallery">
                    <img src="<?=base_url('public/assets/images/blog/blog-21.jpg')?>"
                         alt="Gallery Image 8">
                    <div class="gallery-overlay">
                        <span>
                            <i class="icon-zoom-in"></i>
                        </span>
                    </div>
                </a>
            </div>
            <div class="gallery-item">
                <a href="<?=base_url('public/assets/images/blog/blog-22.jpg')?>"
                   class="gallery-image"
                   data-gallery="gallery">
                    <img src="<?=base_url('public/assets/images/blog/blog-22.jpg')?>"
                         alt="Gallery Image 8">
                    <div class="gallery-overlay">
                        <span>
                            <i class="icon-zoom-in"></i>
                        </span>
                    </div>
                </a>
            </div> */ ?>
        </div>
    </div>
</section>
