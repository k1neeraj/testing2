<?php isAdmin(); ?>
<div class="sb2-1">
    <!--== USER INFO ==-->
    <!-- <div class="sb2-12">
        <ul>
            <li><img src="images/placeholder.jpg" alt="">
            </li>
            <li>
                <h5>Victoria Baker <span> Santa Ana, CA</span></h5>
            </li>
            <li></li>
        </ul>
    </div> -->
    <!--== LEFT MENU ==-->
    <div class="sb2-13">
        <ul class="collapsible" data-collapsible="accordion">
            <li><a href="index.php" <?php if ($page_id == '1') { ?>class="menu-active" <?php } ?>><i class="fa fa-bar-chart" aria-hidden="true"></i> Dashboard</a>
            </li>
            <li><a href="javascript:void(0)" class="collapsible-header <?php if ($page_id == '2' || $page_id == '3' || $page_id == '4' || $page_id == '5' || $page_id == '6' || $page_id == '7') { ?>active<?php } ?>"><i class="fa fa-list-ul" aria-hidden="true"></i> Products</a>
                <div class="collapsible-body left-sub-menu">
                    <ul>
                        <li><a href="category-all.php" <?php if ($page_id == '2') { ?>class="menu-active" <?php } ?>>All Category</a>
                        </li>
                        <li><a href="category-add.php" <?php if ($page_id == '3') { ?>class="menu-active" <?php } ?>>Add Category</a>
                        </li>
                        <!-- <li><a href="subcategory-all.php" <?php if ($page_id == '6') { ?>class="menu-active" <?php } ?>>All Sub Category</a>
                        </li>
                        <li><a href="subcategory-add.php" <?php if ($page_id == '7') { ?>class="menu-active" <?php } ?>>Add Sub Category</a>
                        </li> -->
                        <li><a href="product-all.php" <?php if ($page_id == '4') { ?>class="menu-active" <?php } ?>>All Product</a>
                        </li>
                        <li><a href="product-add.php" <?php if ($page_id == '5') { ?>class="menu-active" <?php } ?>>Add Product</a>
                        </li>
                    </ul>
                </div>
            </li>
            <!-- <li><a href="javascript:void(0)" class="collapsible-header <?php if ($page_id == '6' || $page_id == '7') { ?>active<?php } ?>"><i class="fa fa-list-ul" aria-hidden="true"></i> Blogs</a>
                <div class="collapsible-body left-sub-menu">
                    <ul>
                        <li><a href="blog-all.php" <?php if ($page_id == '6') { ?>class="menu-active" <?php } ?>>All Blogs</a>
                        </li>
                        <li><a href="blog-add.php" <?php if ($page_id == '7') { ?>class="menu-active" <?php } ?>>Add Blog</a>
                        </li>

                    </ul>
                </div>
            </li> -->

            <li><a href="javascript:void(0)" class="collapsible-header <?php if ($page_id == '10' || $page_id == '11') { ?>active<?php } ?>"><i class="fa fa-list-ul" aria-hidden="true"></i> Gallery</a>
                <div class="collapsible-body left-sub-menu">
                    <ul>
                        <li><a href="gallery-all.php" <?php if ($page_id == '10') { ?>class="menu-active" <?php } ?>>All Gallery</a>
                        </li>
                        <li><a href="gallery-add.php" <?php if ($page_id == '11') { ?>class="menu-active" <?php } ?>>Add Gallery</a>
                        </li>
                    </ul>
                </div>
            </li>
            <!-- <li><a href="javascript:void(0)" class="collapsible-header <?php if ($page_id == '8' || $page_id == '9') { ?>active<?php } ?>"><i class="fa fa-list-ul" aria-hidden="true"></i> Gifting</a>
                <div class="collapsible-body left-sub-menu">
                    <ul>
                        <li><a href="gifting-all.php" <?php if ($page_id == '8') { ?>class="menu-active" <?php } ?>>All Gifting Product</a>
                        </li>
                        <li><a href="gifting-add.php" <?php if ($page_id == '9') { ?>class="menu-active" <?php } ?>>Add Gifting Product</a>
                        </li>
                    </ul>
                </div>
            </li> -->
            <li><a href="javascript:void(0)" class="collapsible-header <?php if ($page_id == '12' || $page_id == '13') { ?>active<?php } ?>"><i class="fa fa-list-ul" aria-hidden="true"></i> Banner</a>
                <div class="collapsible-body left-sub-menu">
                    <ul>
                        <li><a href="banner-all.php" <?php if ($page_id == '12') { ?>class="menu-active" <?php } ?>>All Banner</a>
                        </li>
                        <li><a href="banner-add.php" <?php if ($page_id == '13') { ?>class="menu-active" <?php } ?>>Add Banner</a>
                        </li>
                    </ul>
                </div>
            </li>
            <li><a href="javascript:void(0)" class="collapsible-header <?php if ($page_id == '14' || $page_id == '15') { ?>active<?php } ?>"><i class="fa fa-list-ul" aria-hidden="true"></i> FAQs</a>
                <div class="collapsible-body left-sub-menu">
                    <ul>
                        <li><a href="faqs-all.php" <?php if ($page_id == '14') { ?>class="menu-active" <?php } ?>>All FAQs</a>
                        </li>
                        <li><a href="faqs-add.php" <?php if ($page_id == '15') { ?>class="menu-active" <?php } ?>>Add FAQs</a>
                        </li>
                    </ul>
                </div>
            </li>
            <li><a href="javascript:void(0)" class="collapsible-header <?php if ($page_id == '16' || $page_id == '17') { ?>active<?php } ?>"><i class="fa fa-list-ul" aria-hidden="true"></i>Testimonials</a>
                <div class="collapsible-body left-sub-menu">
                    <ul>
                        <li><a href="testimonial-all.php" <?php if ($page_id == '16') { ?>class="menu-active" <?php } ?>>All Testimonial</a>
                        </li>
                        <li><a href="testimonial-add.php" <?php if ($page_id == '17') { ?>class="menu-active" <?php } ?>>Add Testimonial</a>
                        </li>
                    </ul>
                </div>
            </li>
            <li><a href="javascript:void(0)" class="collapsible-header <?php if ($page_id == '18' || $page_id == '19' || $page_id == '20') { ?>active<?php } ?>"><i class="fa fa-list-ul" aria-hidden="true"></i>Content Update</a>
                <div class="collapsible-body left-sub-menu">
                    <ul>
                        <li><a href="about.php" <?php if ($page_id == '18') { ?>class="menu-active" <?php } ?>>About Section</a>
                        </li>
                        <!-- <li><a href="rental.php" <?php if ($page_id == '19') { ?>class="menu-active" <?php } ?>>Rental Section</a>
                        </li> -->
                        <li><a href="contact.php" <?php if ($page_id == '20') { ?>class="menu-active" <?php } ?>>Contact Details</a>
                        </li>
                    </ul>
                </div>
            </li>
            <li><a href="javascript:void(0)" class="collapsible-header <?php if ($page_id == '21' || $page_id == '22' || $page_id == '23') { ?>active<?php } ?>"><i class="fa fa-list-ul" aria-hidden="true"></i>Enquiry</a>
                <div class="collapsible-body left-sub-menu">
                    <ul>
                        <li><a href="query.php" <?php if ($page_id == '21') { ?>class="menu-active" <?php } ?>> Query</a>
                        </li>
                        <!-- <li><a href="product-query.php" <?php if ($page_id == '22') { ?>class="menu-active" <?php } ?>>Product Query</a>
                        </li>
                        <li><a href="newsletter.php" <?php if ($page_id == '23') { ?>class="menu-active" <?php } ?>>Newsletter</a>
                        </li> -->
                    </ul>
                </div>
            </li>
            <li><a href="logout.php" target="_blank"><i class="fa fa-sign-in" aria-hidden="true"></i> Logout</a>
            </li>
        </ul>
    </div>
</div>