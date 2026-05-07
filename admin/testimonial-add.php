<!DOCTYPE html>
<html lang="en">

<head>
    <?php include('include/head_admin.php');

    $page_id = '17';

    $name = '';
    $comment = '';

    if (isset($_GET['id']) && $_GET['id'] != '') {
        $id = get_safe_value($con, $_GET['id']);
        $image_required = '';
        $res = mysqli_query($con, "select * from testimonial where id='$id'");
        $check = mysqli_num_rows($res);
        if ($check > 0) {
            $row = mysqli_fetch_assoc($res);
            $name = $row['name'];
            $comment = $row['comment'];
        } else {
            header('location:testimonial-all.php');
            die();
        }
    }

    if (isset($_POST['submit_testimonial'])) {
        // prx($_POST);
        $name = get_safe_value($con, $_POST['name']);
        $comment = get_safe_value($con, $_POST['comment']);



        $msg = "";

        if ($msg == '') {
            if (isset($_GET['id']) && $_GET['id'] != '') {

                $update_query = "UPDATE `testimonial` SET `name`='$name', `comment`='$comment' WHERE `id`='$id'";

                mysqli_query($con, $update_query);
            } else {
                $insert_query = "INSERT INTO `testimonial` ( `name`, `comment`)
                VALUES ( '$name', '$comment')";
                mysqli_query($con, $insert_query);
                print_r($insert_query);
            }

            header('location:testimonial-all.php');
            die();
        }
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

                        <!-- <li class="page-back"><a href="index.php"><i class="fa fa-backward" aria-hidden="true"></i> Back</a>
                        </li> -->
                    </ul>
                </div>
                <div class="sb2-2-add-about sb2-2-1">
                    <div class="box-inn-sp">
                        <div class="bor">
                            <form method="post" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="input-field col s12">
                                        <input id="name" type="text" name="name" class="validate" value="<?php echo $name ?>" required>
                                        <label for="name">Name</label>
                                    </div>
                                    <div class="input-field col s12">
                                        <input id="comment" type="text" name="comment" class="validate" value="<?php echo $comment ?>" required>
                                        <label for="comment">Comment</label>
                                    </div>

                                </div>
                              

                                <div class="row">
                                    <div class="input-field col s12">
                                        <input type="submit" name="submit_testimonial" class="waves-effect waves-light btn-large" value="Submit">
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