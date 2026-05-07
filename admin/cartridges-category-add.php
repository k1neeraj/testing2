<!DOCTYPE html>
<html lang="en">

<head>
    <?php include('include/head_admin.php');
    $page_id = '7';


    $name = '';
    $url = '';

    if (isset($_GET['id']) && $_GET['id'] != '') {
        $id = get_safe_value($con, $_GET['id']);
        $image_required = '';
        $res = mysqli_query($con, "select * from cartridges_category where id='$id'");
        $check = mysqli_num_rows($res);
        if ($check > 0) {
            $row = mysqli_fetch_assoc($res);
            $name = $row['name'];
            $url = $row['url'];
        } else {
            header('location:cartridges-category-all.php');
            die();
        }
    }

    if (isset($_POST['submit_cartridges_category'])) {
        // prx($_POST);
        echo  $name = get_safe_value($con, $_POST['name']);
        echo $url = generate_seo_friendly_title($name);



        $msg = "";

        if ($msg == '') {
            if (isset($_GET['id']) && $_GET['id'] != '') {

                $update_query = "UPDATE `cartridges_category` SET `name`='$name',`url`='$url' WHERE `id`='$id'";

                mysqli_query($con, $update_query);
            } else {
                $insert_query = "INSERT INTO `cartridges_category` (`name`, `url`) VALUES ('$name','$url')";
                mysqli_query($con, $insert_query);
                print_r($insert_query);
            }
            header('location:cartridges-category-all.php');
            die();
        }
    }
    function generate_seo_friendly_title($title)
    {
        // Convert the title to lowercase
        $title = strtolower($title);

        // Replace spaces with dashes
        $title = str_replace(' ', '-', $title);

        // Remove special characters
        $title = preg_replace('/[^A-Za-z0-9\-]/', '', $title);

        return $title;
    }
    ?>
</head>

<body>
    <!--== MAIN CONTRAINER ==-->
    <?php include('include/header_admin.php'); ?>

    <!--== BODY CONTNAINER ==-->
    <div class="container-fluid sb2">
        <div class="row">

            <?php include('include/sidebar_admin.php'); ?>

            <div class="sb2-2">
                <div class="sb2-2-2">
                    <ul>
                        <li><a href="index.php"><i class="fa fa-home" aria-hidden="true"></i> Home</a>
                        </li>
                        <li class="active-bre"><a href="#"> Add New Cartridges Category</a>
                        </li>
                        <!-- <li class="page-back"><a href="index.php"><i class="fa fa-backward" aria-hidden="true"></i> Back</a>
                        </li> -->
                    </ul>
                </div>
                <div class="sb2-2-add-blog sb2-2-1">
                    <div class="box-inn-sp">
                        <div class="inn-title">
                            <h4>Add New Cartridges Category</h4>
                            <!-- <p>Airtport Hotels The Right Way To Start A Short Break Holiday</p> -->
                        </div>
                        <div class="bor">
                            <form method="post" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="input-field col s12">
                                        <input id="name" type="text" name="name" class="validate" value="<?php echo $name ?>" required>
                                        <label for="name">Name</label>
                                    </div>
                                    <!-- <div class="input-field col s12">
                                        <input id="url" type="text" name="url" class="validate" value="<?php echo $url ?>" required>
                                        <label for="url">Url</label>
                                    </div> -->
                               
                                </div>
                                <div class="row">
                                    <div class="input-field col s12">
                                        <input type="submit" name="submit_cartridges_category" class="waves-effect waves-light btn-large" value="Submit">
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include('include/footer_admin.php'); ?>

    <?php include('include/foot_admin.php'); ?>


</body>

</html>