<!DOCTYPE html>
<html lang="en">

<head>
    <title>Alwin Lighting Pvt. Ltd.</title>
    <?php
    include('include/head.php')
    ?>
</head>

<body>
    <?php include 'include/header.php' ?>
    <div class="ttm-page-title-row">
        <div class="ttm-page-title-row-bg-layer ttm-bg-layer"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="title-box ttm-textcolor-white">
                        <div class="page-title-heading">
                            <h1 class="title">Our Gallery</h1>
                        </div>
                        <div class="breadcrumb-wrapper"><span><a title="Homepage" href="index.php"><i class="ti ti-home"></i></a></span><span class="ttm-bread-sep">&nbsp; / &nbsp;</span><span><span>Gallery</span></span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="site-main">
        <section class=" bg-img2 clearfix">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="ttm-tabs">
                            <div class="content-tab width-100">
                                <div class="content-inner active">
                                    <div class="row multi-columns-row ttm-boxes-spacing-10px">

                                        <?php
                                        $sql = mysqli_query($con, "SELECT * FROM `gallery`");
                                        while ($gallery = mysqli_fetch_assoc($sql)) {
                                        ?>
                                            <div class="ttm-box-col-wrapper col-lg-4 col-md-6 col-sm-12">
                                                <div class="featured-imagebox featured-imagebox-portfolio" style="border:2px solid #ec212a">
                                                    <div class="featured-thumbnail"><a href="media/gallery/<?= $gallery['image'] ?>"><img class="img-fluid" src="media/gallery/<?= $gallery['image'] ?>" alt="image"></a></div>
                                                    <div class="ttm-box-view-overlay ttm-portfolio-box-view-overlay"></div>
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
        </section>
    </div>

    <?php include 'include/footer.php' ?>

    <?php
    include('include/foot.php')
    ?>
</body>

</html>