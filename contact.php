<!DOCTYPE html>
<html lang="en">

<head>
    <title>Contact Us | Alwin Lighting Pvt. Ltd. – ALWYS LED & COB Solutions</title>
    <meta name="description" content="Get in touch with Alwin Lighting Pvt. Ltd. for premium LED and COB lighting solutions. Contact us for inquiries about bulbs, panels, and flood lights in India." />
    <meta name="keywords" content="contact Alwin Lighting, LED lights contact, COB lights inquiry, Alwin Lighting India, ALWYS contact" />
    <meta name="author" content="Alwin Lighting Pvt. Ltd." />
    <link rel="canonical" href="https://www.alwinlighting.com/contact" />
    <?php include('include/head.php'); ?>
</head>

<body>
    <?php include 'include/header.php'; ?>
    <div class="ttm-page-title-row">
        <div class="ttm-page-title-row-bg-layer ttm-bg-layer"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="title-box ttm-textcolor-white">
                        <div class="page-title-heading">
                            <h1 class="title">Contact Us</h1>
                        </div>
                        <div class="breadcrumb-wrapper"><span><a title="Homepage" href="index.php"><i class="ti ti-home"></i></a></span><span class="ttm-bread-sep">&nbsp; / &nbsp;</span><span><span>Contact</span></span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="site-main">
        <section class="ttm-row pb-160 res-991-pb-100 clearfix">
            <div class="container">
                <div class="row">
                    <div class="col-md-7 pr-60 res-767-pr-15">
                        <!-- section title -->
                        <div class="section-title with-desc clearfix">
                            <div class="title-header">
                                <h5>GET IN TOUCH</h5>
                                <h2 class="title">Contact Form</h2>
                            </div>
                        </div><!-- section title end -->
                        <form id="contact-form" class="ttm-contactform wrap-form clearfix" method="post" action="form.php">
                            <?php
                            // Success message if form submitted successfully
                            if (isset($_GET['success']) && $_GET['success'] == 1) {
                                echo '<p style="color: green;">Thank you for your message! We will get back to you soon.</p>';
                            }
                            ?>
                            <div class="row">
                                <div class="col-lg-6">
                                    <label>
                                        <span class="text-input"><i class="ttm-textcolor-skincolor ti-user"></i><input name="name" type="text" value="" placeholder="Your Name" required aria-label="Your Name"></span>
                                    </label>
                                </div>
                                <div class="col-lg-6">
                                    <label>
                                        <span class="text-input"><i class="ttm-textcolor-skincolor ti-mobile"></i><input name="phone" type="tel" value="" placeholder="Your Number" required aria-label="Your Number"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <label>
                                        <span class="text-input"><i class="ttm-textcolor-skincolor ti-email"></i><input name="email" type="email" value="" placeholder="Email" required aria-label="Your Email"></span>
                                    </label>
                                </div>
                                <div class="col-lg-6">
                                    <label>
                                        <span class="text-input"><i class="ttm-textcolor-skincolor ti-comment"></i><input name="subject" type="text" value="" placeholder="Your Subject" required aria-label="Your Subject"></span>
                                    </label>
                                </div>
                            </div>
                            <label>
                                <span class="text-input"><i class="ttm-textcolor-skincolor ti-comment"></i><textarea name="message" cols="40" rows="5" placeholder="Message" required aria-label="Your Message"></textarea></span>
                            </label>
                            <!-- Honeypot Field (MASPIK-inspired) -->
                            <div style="position: absolute; left: -9999px;">
                                <input type="text" name="website" value="" placeholder="Leave empty if human" />
                            </div>
                            <input type="submit" id="submit" name="enquiry" class="submit ttm-btn ttm-btn-size-md ttm-btn-shape-square ttm-btn-style-border ttm-btn-color-black" value="Send A Message">
                        </form>
                    </div>
                    <div class="col-md-5">
                        <div class="ttm-rounded-shadow-box pt-40 pr-50 pb-55 pl-50 box-shadow2 res-767-mt-40 clearfix">
                            <h4>Contact Info</h4>
                            <ul class="ttm_contact_widget_wrapper">
                                <li>
                                    <i class="ttm-textcolor-skincolor ti ti-mobile"></i>
                                    <?= htmlspecialchars($contact['phone'] ?? 'Not available') ?>
                                </li>
                                <li>
                                    <i class="ttm-textcolor-skincolor ti ti-world"></i>
                                    <a href="mailto:<?= htmlspecialchars($contact['email'] ?? '') ?>" style="color:#8d9297;"><?= htmlspecialchars($contact['email'] ?? 'Not available') ?></a>
                                </li>
                                <li>
                                    <i class="ttm-textcolor-skincolor ti ti-location-pin"></i>
                                    <?= htmlspecialchars($contact['address'] ?? 'Not available') ?>
                                </li>
                            </ul>

                            <div class="social-icons circle social-hover">
                                <ul class="list-inline">
                                    <li class="social-facebook"><a class="tooltip-top" target="_blank" href="https://www.facebook.com/alwinlighting" data-tooltip="Facebook"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
                                    <li class="social-linkedin"><a class="tooltip-top" target="_blank" href="https://www.linkedin.com/company/alwyslighting" data-tooltip="LinkedIn"><i class="fa fa-linkedin" aria-hidden="true"></i></a></li>
                                    <li class="social-instagram"><a class="tooltip-top" target="_blank" href="https://www.instagram.com/alwyslighting/" data-tooltip="Instagram"><i class="fa fa-instagram" aria-hidden="true"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div><!-- row end -->
            </div>
        </section>
        <div class="row">
            <iframe src="<?= htmlspecialchars($contact['map'] ?? '') ?>" height="500px" width="100%" loading="lazy" title="Alwin Lighting Location Map"></iframe>
        </div>
    </div>

    <?php include 'include/footer.php'; ?>

    <?php include('include/foot.php'); ?>
</body>

</html>