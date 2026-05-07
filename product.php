<!DOCTYPE html>
<html lang="en">

<head>
	  <?php include('include/connection.php');
    if (isset($_GET['url']) && $_GET['url'] != '') {
        $url = $_GET['url'];
        $product = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM `product` WHERE `url` = '$url'"));
    ?>
        <title><?= $product['meta_title'] ?></title>
        <meta name="description" content="<?= $product['meta_description'] ?>" />
        <meta name="keywords" content="<?= $product['keyword'] ?>" />
        <link rel="canonical" href="<?= $product['canonical_tag'] ?>" />
          <?php include('include/head.php'); ?>
	<style>
	      th,
        td {
            border: 2px solid black;
        }

        tr,
        th {
            text-align: center;
        }

        table {
            width: 100%;
            overflow-x: scroll;
        }
	</style>
</head>

<body>
    <?php include 'include/header.php';
    
    $url = $_GET['url'];
    $product = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM `product` WHERE `url` = '$url'"));
    $images = json_decode($product['image']);
    ?>
    <div class="ttm-page-title-row">
        <div class="ttm-page-title-row-bg-layer ttm-bg-layer"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="title-box ttm-textcolor-white">
                        <div class="page-title-heading">
                            <h1 class="title"><?= $product['name'] ?></h1>
                        </div>
                        <div class="breadcrumb-wrapper"><span><a title="Homepage" href="index.php"><i class="ti ti-home"></i></a></span><span class="ttm-bread-sep">&nbsp; / &nbsp;</span><span><span>Product</span></span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="site-main">
        <section class="ttm-row about-section ttm-bgcolor-white bg-img1 break-991-colum clearfix">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 col-sm-12">
                        <div class="ttm_single_image-wrapper mb-35"><img class="img-fluid" src="media/product/<?= $images[0] ?>" alt=""></div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class=" res-991-plr-0">
                            <div class="section-title clearfix">
                                <div class="title-header">
                                    <h5>ABOUT</h5>
                                    <h2 class="title"><?= $product['name'] ?></h2>
                                </div>
                            </div>
                            <?= $product['description'] ?>
                            <a class="ttm-btn ttm-btn-size-sm ttm-icon-btn-right ttm-btn-color-skincolor btn-inline mb-30" href="contact.php">Enquiry Now<i class="ti ti-angle-double-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <?php include 'include/footer.php' ?>
 <?php include('include/foot.php');
    } else {
        header('Location: index.php#products');
    }
?>
   
</body>

</html>