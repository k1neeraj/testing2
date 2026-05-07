<?php
$about = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM `about`"));
$contact = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM `info_co`"));
?>

<div class="page">
    <div id="preloader">
        <div id="status">&nbsp;</div>
    </div>
    <header id="masthead" class="header ttm-header-style-classic">
        <div class="ttm-topbar-wrapper ttm-bgcolor-darkgrey ttm-textcolor-white clearfix">
            <div class="container">
                <div class="ttm-topbar-content">
                    <ul class="top-contact ttm-highlight-left text-left">
                        <li><strong>Welcome To Alwin Lighting Pvt Ltd</strong></li>
                    </ul>
                    <div class="topbar-right text-right">
                        <ul class="top-contact">
                            <li><i class="fa fa-envelope-o"></i><strong>Email: </strong><a href="mailto:<?= $contact['email'] ?>"><?= $contact['email'] ?></a></li>
                        </ul>
                        <div class="ttm-social-links-wrapper list-inline">
                            <ul class="social-icons">
                                <li><a href="<?= $contact['facebook'] ?>" target="_blank"><i class="fa fa-facebook"></i></a></li>
                                <li><a href="<?= $contact['twitter'] ?>" target="_blank"><i class="fa fa-twitter"></i></a></li>
                                <li><a href="<?= $contact['insta'] ?>" target="_blank"><i class="fa fa-instagram"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="ttm-header-wrap">
            <div id="ttm-stickable-header-w" class="ttm-stickable-header-w clearfix">
                <div id="site-header-menu" class="site-header-menu">
                    <div class="site-header-menu-inner ttm-stickable-header">
                        <div class="container">
                            <div class="site-branding"><a class="home-link" href="index.php" title="Alwin Lighting Pvt Ltd" rel="home"><img id="logo-img" class="img-center" src="images/logo-img.png" alt="ALWYS Logo"></a></div>
                            <div id="site-navigation" class="site-navigation">
                                <div class="header-btn"><a class="ttm-btn ttm-btn-size-md ttm-btn-shape-square ttm-btn-style-border ttm-btn-color-black" href="contact.php">Get A Quote</a></div>
                                <div class="ttm-header-icons">
                                    <div class="ttm-header-icon"><a href="#" id="google_translate_element"></a>
                                    </div>
                                </div>
                                <div class="ttm-menu-toggle"><input type="checkbox" id="menu-toggle-form"><label for="menu-toggle-form" class="ttm-menu-toggle-block"><span class="toggle-block toggle-blocks-1"></span><span class="toggle-block toggle-blocks-2"></span><span class="toggle-block toggle-blocks-3"></span></label></div>
                                <nav id="menu" class="menu">
                                    <ul class="dropdown">
                                        <li class="active"><a href="index.php">Home</a>
                                        </li>
                                        <li><a href="about.php">About Us</a></li>
                                   
                                        <li><a href="#">Products</a>
                                            <ul style="max-height:500px;overflow-x:scroll;">

                                            <?php
                                        $sql = mysqli_query($con, "SELECT * FROM `product`");
                                        while ($product = mysqli_fetch_assoc($sql)) {
                                           
                                        ?>
                                                <li><a href="products/<?= $product['url'] ?>"><?= $product['name'] ?></a></li>
                                                
                                               <?php } ?> 
                                            </ul>
                                        </li>
                                        <li><a href="gallery.php">Gallery</a></li>
                                        <li><a href="alwys.pdf" target="_blank">Brochure</a></li>
                                        <li><a href="contact.php">Contact Us</a></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>