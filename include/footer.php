</div>
<footer class="footer widget-footer clearfix bg-dark">
    <div class="second-footer ttm-textcolor-white">
        <div class="container">
            <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-3 widget-area">
                    <div class="widget clearfix">
                        <div class="footer-logo"><img id="footer-logo-img" class="img-center" src="images/footer-logo.png" alt=""></div>
                        <p><?= $contact['footer_about'] ?></p>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-3 widget-area">
                    <div class="widget widget_nav_menu clearfix">
                        <h3 class="widget-title">Quick Links</h3>
                        <ul id="menu-footer-services">
                            <li><a href="index.php">Home</a></li>
                            <li><a href="about.php">About Us</a></li>
                            <li><a href="gallery.php">Gallery</a></li>
                            <li><a href="alwys.pdf" target="_blank">Brochure</a></li>
                            <li><a href="contact.php">Contact Us</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-3 widget-area">
                    <div class="widget widget_text clearfix">
                        <h3 class="widget-title">Get Free Estimate</h3>
                        <div class="textwidget widget-text">
                            <h3 class="ttm-textcolor-skincolor"><?= $contact['phone'] ?></h3>
                            <a class="ttm-btn ttm-btn-size-md ttm-btn-shape-square ttm-btn-style-border ttm-btn-color-white mt-15 mb-20" href="contact.php">REQUEST A QUOTE</a>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-3 widget-area">
                    <div class="widget flicker_widget clearfix">
                        <h3 class="widget-title">Find Us</h3>
                        <iframe src="<?= $contact['map'] ?>" width="100%"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="bottom-footer-text ttm-textcolor-white">
        <div class="container">
            <div class="row copyright" style="justify-content:center; align-items:center; text-align:center;">
                <div class="col-md-8 ttm-footer2-left" style="justify-content:center; align-items:center; text-align:center;"><span>&copy; <?php echo date("Y"); ?> Alwin Lighting Pvt. Ltd. | Makers of ALWYS Brand Lights | Designed by Web4vyapar Solutions</span></div>
            </div>
        </div>
    </div>
</footer>
<a id="totop" href="#top"><i class="fa fa-angle-up"></i></a>
</div>
<script type="text/javascript">
    function googleTranslateElementInit() {
        new google.translate.TranslateElement({
            pageLanguage: "en",
            layout: google.translate.TranslateElement.InlineLayout.SIMPLE
        }, "google_translate_element")
    }
</script>
<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
<script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
<script type="text/javascript">
    ! function() {
        var t = {
                whatsapp: "+91 9568228721",
                email: "alwyslighting@gmail.com",
                call_to_action: "Need Help ?",
                button_color: "#ec212a",
                position: "left",
                order: "whatsapp,email"
            },
            e = document.location.protocol,
            o = "getbutton.io",
            n = e + "//static." + o,
            a = document.createElement("script");
        a.type = "text/javascript", a.async = !0, a.src = n + "/widget-send-button/js/init.js", a.onload = function() {
            WhWidgetSendButton.init(o, e, t)
        };
        var i = document.getElementsByTagName("script")[0];
        i.parentNode.insertBefore(a, i)
    }()
</script>