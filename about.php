<!DOCTYPE html>
<html lang="en">

<head>
    <?php include "include/head.php"; ?>
    <title>About Us – Alwin Lighting Pvt. Ltd. | Makers of ALWYS LED Lights</title>
    <meta name="description" content="Learn more about Alwin Lighting Pvt. Ltd., the company behind ALWYS LED lights, delivering innovative and sustainable lighting solutions across India.">

    <!-- Ensure base path for assets -->
    <base href="<?php echo (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]/"; ?>">
</head>

<body>

    <?php include "include/header.php" ?>
    <!-- Breadcroumb Area -->
    <div class="ttm-page-title-row">
        <div class="ttm-page-title-row-bg-layer ttm-bg-layer"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="title-box ttm-textcolor-white">
                        <div class="page-title-heading">
                            <h1 class="title">About</h1>
                        </div>
                        <div class="breadcrumb-wrapper"><span><a title="Homepage" href="index.php"><i class="ti ti-home"></i></a></span><span class="ttm-bread-sep">&nbsp; / &nbsp;</span><span><span>About</span></span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="about-area section-padding ttm-bgcolor-grey">
        <div class="container">
            <div class="row gx-5 align-items-center">
                <div class="col-lg-6 col-xl-6 wow fadeInUp" data-wow-delay=".2s">
                    <div class="about-content-wrap p-4 bg-white shadow-sm rounded">
                        <div class="section-title">
                            <p class="text-muted">Our Story</p>
                            <h2 class="mt-0 text-primary">Alwin Lighting Pvt. Ltd.</h2>
                        </div>
                        <div class="about-content">
                            <div class="row">
                                <div class="col-lg-12 col-xl-12">
                                    <div class="about-content-left">
                                        <?php
                                        $description = !empty($about['description']) ? $about['description'] : 'Alwin Lighting Pvt. Ltd. is a premier manufacturer of ALWYS LED lights, dedicated to illuminating spaces with innovation and sustainability. Learn more about our journey!';
                                        echo '<p><strong>Our Journey:</strong> ' . $description . '</p>';
                                        echo '<p class="text-success">With a focus on quality and eco-friendliness, we serve customers across India with cutting-edge lighting solutions.</p>';
                                        ?>
                                    </div>
                                    <div class="process-btn mt-3"><a href="contact.php" class="main-btn btn btn-success">Contact Us</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-6 wow fadeInLeft" data-wow-delay=".4s">
                    <div class="about-img position-relative" style="border:2px solid #00a139; border-radius: 10px; overflow: hidden;">
                        <img src="media/about/<?php echo !empty($about['image']) ? $about['image'] : 'images/placeholder.jpg'; ?>" alt="Alwin Lighting - ALWYS LED" class="img-fluid w-100" onerror="this.src='images/placeholder.jpg';">
                        <div class="about-counter position-absolute bottom-0 start-0 bg-light p-3 rounded-top" style="width: 100%; background-color: rgba(0, 161, 57, 0.8); color: white;">
                            <div class="counter-icon text-center mb-2">
                                <i class="ti ti-light-bulb" style="font-size: 2rem;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <section class="ttm-row row-top-section clearfix mt-60 mb-3">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="mt_40 mlr-30 res-767-mt-0">
                        <div class="row row-equal-height ttm-bgcolor-white box-shadow2">
                            <div class="col-lg-4 col-md-4 col-sm-12">
                                <div class="featured-icon-box style1 top-icon text-center" style="border:2px solid #ec212a">
                                    <div class="ttm-icon ttm-icon_element-fill ttm-icon_element-background-color-skincolor ttm-icon_element-size-md ttm-icon_element-style-square"><i class="ti ti-settings"></i></div>
                                    <div class="featured-content">
                                        <div class="featured-title">
                                            <h5>Our Mission</h5>
                                        </div>
                                        <div class="featured-desc">
                                            <p><?= $about['mission'] ?></p><a class="ttm-btn ttm-btn-size-sm ttm-icon-btn-right ttm-btn-color-skincolor btn-inline mb-15" href="contact.php">Know More<i class="ti ti-angle-double-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-12 box-shadow2">
                                <div class="featured-icon-box style1 top-icon text-center" style="border:2px solid #ec212a">
                                    <div class="ttm-icon ttm-icon_element-fill ttm-icon_element-background-color-skincolor ttm-icon_element-size-md ttm-icon_element-style-square"><i class="ti ti-settings"></i></div>
                                    <div class="featured-content">
                                        <div class="featured-title">
                                            <h5>Our Vision</h5>
                                        </div>
                                        <div class="featured-desc">
                                            <p><?= $about['vision'] ?></p><a class="ttm-btn ttm-btn-size-sm ttm-icon-btn-right ttm-btn-color-skincolor btn-inline mb-15" href="contact.php">Know More<i class="ti ti-angle-double-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-12">
                                <div class="featured-icon-box style1 top-icon text-center" style="border:2px solid #ec212a">
                                    <div class="ttm-icon ttm-icon_element-fill ttm-icon_element-background-color-skincolor ttm-icon_element-size-md ttm-icon_element-style-square"><i class="ti ti-settings"></i></div>
                                    <div class="featured-content">
                                        <div class="featured-title">
                                            <h5>Our Value</h5>
                                        </div>
                                        <div class="featured-desc">
                                            <p><?= $about['goal'] ?></p><a class="ttm-btn ttm-btn-size-sm ttm-icon-btn-right ttm-btn-color-skincolor btn-inline mb-15" href="contact.php">Know More<i class="ti ti-angle-double-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="choose-us section-padding bg-light">
        <div class="container">
            <div class="row align-items-center g-5">

                <!-- Left Image -->
                <div class="col-lg-6 wow fadeInLeft" data-wow-delay=".2s">
                    <div class="choose-us-img rounded-3 overflow-hidden shadow-sm">
                        <img src="images/bg-image/col-bgimage-1.jpg" alt="Alwin Lighting" class="img-fluid w-100">
                    </div>
                </div>

                <!-- Right Content -->
                <div class="col-lg-6 wow fadeInUp" data-wow-delay=".4s">
                    <div class="choose-us-content">
                        <div class="row">
                            <div class="col-lg-9 col-md-12">
                                <div class="section-title style2 clearfix">
                                    <div class="title-header">
                                        <h5>Why Choose Us</h5>
                                        <h2 class="fw-bold">Years of Lighting Expertise</h2>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Description -->
                        <p class="text-muted mb-4">
                            At Alwin Lighting Pvt. Ltd., we prioritize sustainability in all our operations.
                            Our products are designed with the environment in mind, utilizing eco-friendly
                            materials and processes. By choosing us, you're not just getting top-notch lighting
                            solutions; you're also supporting a company that values and actively promotes
                            environmental stewardship.
                        </p>

                        <!-- Points -->
                        <ul class="list-unstyled choose-us-points">
                            <li class="d-flex align-items-start mb-3">
                                <span class="icon text-success me-3 fs-4"><i class="las la-check-circle"></i></span>
                                <p class="mb-0">High-Quality LED Lighting</p>
                            </li>
                            <li class="d-flex align-items-start">
                                <span class="icon text-success me-3 fs-4"><i class="las la-check-circle"></i></span>
                                <p class="mb-0">Energy-Efficient Solutions</p>
                            </li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <div class="faq-section sky-bg section-padding pb-50">
        <div class="container mt-10">
            <div class="row">
                <div class="col-xl-12 col-lg-12">
                    <div class="section-title text-center">
                        <h6>FAQ</h6>
                        <h2>Frequently Asked Questions</h2>
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="accordion">
                                <?php
                                $sql = mysqli_query($con, "SELECT * FROM `faqs`");
                                while ($faqs = mysqli_fetch_assoc($sql)) {
                                ?>
                                    <div class="toggle ttm-style-classic ttm-toggle-title-border">
                                        <div class="toggle-title"><a data-toggle="collapse" data-parent="#accordion" href="#collapseThree"><?= $faqs['question'] ?></a></div>
                                        <div class="toggle-content">
                                            <p><?= $faqs['answer'] ?>
                                            </p>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="testimonial-area-2 section-padding mb-3">
        <div class="testimonial-map" style="background-image:url(assets/img/testimonial-map.png)"></div>
        <div class="container">
            <div class="section-title text-center">
                <h6>Testimonial For Us</h6>
                <h2>What Customers Say About Us</h2>
            </div>
            <div class="testimonial-section pt-55 pb-55 bg-img10 ttm-bg ttm-bgimage-yes ttm-bgcolor-skincolor">
                <div class="ttm-row-wrapper-bg-layer ttm-bg-layer"></div>
                <div class="container">
                    <div class="row">
                        <div class="testimonial-slide owl-carousel" data-item="1" data-nav="true" data-dots="false" data-auto="false">
                            <?php
                            $sql = mysqli_query($con, "SELECT * FROM `testimonial`");
                            while ($testimonial = mysqli_fetch_assoc($sql)) {
                            ?>
                                <div class="testimonials style2">
                                    <div class="testimonial-content">
                                        <div class="testimonial-avatar"></div>
                                        <div class="ttm-ratting-star">
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                        </div>
                                        <blockquote><?= $testimonial['comment'] ?></blockquote>
                                        <div class="testimonial-caption">
                                            <h6><?= $testimonial['name'] ?></h6>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include "include/footer.php" ?>
    <?php include "include/foot.php"; ?>
</body>

</html>