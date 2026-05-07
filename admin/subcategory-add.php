<!DOCTYPE html>
<html lang="en">

<head>
    <?php include('include/head_admin.php');
    $page_id = '7';


    $name = '';
    $category = '';
    // $image = '';
    // $imagebg = '';
    $url = '';
    // $description = '';


    if (isset($_GET['id']) && $_GET['id'] != '') {
        $id = get_safe_value($con, $_GET['id']);
        $image_required = '';
        $res = mysqli_query($con, "select * from subcategory where id='$id'");
        $check = mysqli_num_rows($res);
        if ($check > 0) {
            $row = mysqli_fetch_assoc($res);
            $url = $row['url'];
            $name = $row['name'];
            $category = $row['category'];
            // $image = $row['image'];
            // $imagebg = $row['imagebg'];
            // $description = $row['description'];
        } else {
            header('location:subcategory-all.php');
            die();
        }
    }

    if (isset($_POST['submit_subcategory'])) {
        // prx($_POST);
        $name = get_safe_value($con, $_POST['name']);
        $category = get_safe_value($con, $_POST['category']);
        $url = generate_seo_friendly_title($name);
        // $description = get_safe_value($con, $_POST['description']);

        // if (isset($_GET['id']) && $_GET['id'] == 0) {
        //     if ($_FILES['image']['type'] != 'image/png' && $_FILES['image']['type'] != 'image/jpg' && $_FILES['image']['type'] != 'image/jpeg' && $_FILES['image']['type'] != 'image/webp') {
        //         $msg = "Please select only png, jpg, webp and jpeg image format";
        //     }
        // } else {
        //     if ($_FILES['image']['type'] != '') {
        //         if ($_FILES['image']['type'] != 'image/png' && $_FILES['image']['type'] != 'image/jpg' && $_FILES['image']['type'] != 'image/jpeg' && $_FILES['image']['type'] != 'image/jpeg') {
        //             $msg = "Please select only png, jpg, webp and jpeg image format";
        //         }
        //     }
        // }

        $msg = "";

        if ($msg == '') {
            if (isset($_GET['id']) && $_GET['id'] != '') {
                // if ($_FILES['image']['name'] != '' || $_FILES['imagebg']['name'] != '') {
                //     $image =  $_FILES['image']['name'];
                //     move_uploaded_file($_FILES['image']['tmp_name'], "../media/subcategory/" . $image);
                //     $imagebg =  $_FILES['imagebg']['name'];
                //     move_uploaded_file($_FILES['imagebg']['tmp_name'], "../media/subcategorybg/" . $imagebg);
                //     mysqli_query($con, "UPDATE `subcategory` SET `url`='$url', `name`='$name', `image`='$image',`imagebg`='$imagebg',`description`='$description' WHERE `id`='$id'");
                // } else {
                $update_query = "UPDATE `subcategory` SET `url`='$url',`category`='$category',`name`='$name' WHERE `id`='$id'";

                mysqli_query($con, $update_query);
                // }
            } else {
                // $image = rand(111111111, 999999999) . '_' . $_FILES['image']['name'];
                // move_uploaded_file($_FILES['image']['tmp_name'], "../media/subcategory/" . $image);
                // $imagebg = rand(111111111, 999999999) . '_' . $_FILES['imagebg']['name'];
                // move_uploaded_file($_FILES['imagebg']['tmp_name'], "../media/subcategorybg/" . $imagebg);
                echo $insert_query = "INSERT INTO `subcategory`(`url`,`category`, `name`) 
                VALUES ('$url','$category','$name')";
                mysqli_query($con, $insert_query);
                // print_r($insert_query);
            }
            header('location:subcategory-all.php');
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
                        <li class="active-bre"><a href="#"> Add New Subcategory</a>
                        </li>
                        <!-- <li class="page-back"><a href="index.php"><i class="fa fa-backward" aria-hidden="true"></i> Back</a>
                        </li> -->
                    </ul>
                </div>
                <div class="sb2-2-add-blog sb2-2-1">
                    <div class="box-inn-sp">
                        <div class="inn-title">
                            <h4>Add New Subcategory</h4>
                            <!-- <p>Airtport Hotels The Right Way To Start A Short Break Holiday</p> -->
                        </div>
                        <div class="bor">
                            <form method="post" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="input-field col s12">
                                        <select name="category" required>
                                            <?php
                                            if ($category) {
                                                $sql1 = "SELECT * FROM `category` WHERE `status` = '1' AND `id` = '$category'";
                                                $res1 = mysqli_query($con, $sql1);
                                                $row1 = mysqli_fetch_assoc($res1);
                                                echo '<option value="' . $category . '" selected>' . $row1['name'] . '</option>';
                                            } else {
                                                echo '<option value="" selected>Choose Category</option>';
                                            }

                                            $sql = "SELECT * FROM `category` WHERE `status` = '1'";
                                            $res = mysqli_query($con, $sql);
                                            while ($row = mysqli_fetch_assoc($res)) {
                                                echo '<option value="' . $row['id'] . '">' . $row['name'] . '</option>';
                                            }
                                            ?>
                                        </select>
                                        <label>Select Category</label>
                                    </div>
                                    <div class="input-field col s12">
                                        <input id="name" type="text" name="name" class="validate" value="<?php echo $name ?>" required>
                                        <label for="name">Name</label>
                                    </div>
                                    <!-- <div class="input-field col s12">
                                        <input id="url" type="text" name="url" class="validate" value="<?php echo $url ?>" required>
                                        <label for="url">Url</label>
                                    </div> -->
                                    <!-- <div class="input-field col s12">
                                        <div class="file-field">
                                            <div class="btn">
                                                <span>File</span>
                                                <input type="file" name="image" value="<?php echo $image ?>">
                                            </div>
                                            <div class="file-path-wrapper">
                                                <input class="file-path validate" type="text" name="image" placeholder="Upload subcategory Image" value="<?php echo $image ?>">
                                            </div>
                                        </div>
                                        <?php
                                        if ($image != '') {
                                            echo "<a target='_blank' href='" . "../media/subcategory/" . $image . "'><img width='150px' src='" . "../media/subcategory/" . $image . "'/></a>";
                                        }
                                        ?>
                                    </div> -->
                                    <!-- <div class="input-field col s12">
                                        <div class="file-field">
                                            <div class="btn">
                                                <span>File</span>
                                                <input type="file" name="imagebg" value="<?php echo $imagebg ?>">
                                            </div>
                                            <div class="file-path-wrapper">
                                                <input class="file-path validate" type="text" name="imagebg" placeholder="Upload subcategory Banner" value="<?php echo $imagebg ?>">
                                            </div>
                                        </div>
                                        <?php
                                        if ($image != '') {
                                            echo "<a target='_blank' href='" . "../media/subcategorybg/" . $imagebg . "'><img width='150px' src='" . "../media/subcategorybg/" . $imagebg . "'/></a>";
                                        }
                                        ?>
                                    </div> -->
                                </div>
                                <!-- <div class="row">
                                    <div class="input-field col s12">
                                        <textarea id="editor" name="description"><?php echo $description ?></textarea>
                                        <label>Blog Descriptions:</label>
                                    </div>
                                </div> -->
                                <div class="row">
                                    <div class="input-field col s12">
                                        <input type="submit" name="submit_subcategory" class="waves-effect waves-light btn-large" value="Submit">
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