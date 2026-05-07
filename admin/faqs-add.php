<!DOCTYPE html>
<html lang="en">

<head>
    <?php include('include/head_admin.php');
    $page_id = '15';

    $question = '';
    $answer = '';

    if (isset($_GET['id']) && $_GET['id'] != '') {
        $id = get_safe_value($con, $_GET['id']);
        $image_required = '';
        $res = mysqli_query($con, "select * from faqs where id='$id'");
        $check = mysqli_num_rows($res);
        if ($check > 0) {
            $row = mysqli_fetch_assoc($res);
            $question = $row['question'];
            $answer = $row['answer'];
        } else {
            header('location:faqs-all.php');
            die();
        }
    }

    if (isset($_POST['submit_faqs'])) {
        // prx($_POST);
        $question = get_safe_value($con, $_POST['question']);
        $answer = get_safe_value($con, $_POST['answer']);


        $msg = "";

        if ($msg == '') {
            if (isset($_GET['id']) && $_GET['id'] != '') {
                $update_query = "UPDATE `faqs` SET `question`='$question',`answer`='$answer' WHERE `id`='$id'";

                mysqli_query($con, $update_query);
            } else {
                $insert_query = "INSERT INTO `faqs`(`question`,`answer`) 
                VALUES ('$question','$answer')";
                mysqli_query($con, $insert_query);
                print_r($insert_query);
            }
            header('location:faqs-all.php');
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
                        <li class="active-bre"><a href="#"> Add FAQs</a>
                        </li>
                        <!-- <li class="page-back"><a href="index.php"><i class="fa fa-backward" aria-hidden="true"></i> Back</a>
                        </li> -->
                    </ul>
                </div>
                <div class="sb2-2-add-product sb2-2-1">
                    <div class="box-inn-sp">
                        <div class="inn-title">
                            <h4>Add FAQs</h4>
                            <!-- <p>Airtport Hotels The Right Way To Start A Short Break Holiday</p> -->
                        </div>
                        <div class="bor">
                            <form method="post" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="input-field col s12">
                                        <input id="question" type="text" name="question" class="validate" value="<?php echo $question ?>" required>
                                        <label for="question">Question</label>
                                    </div>
                                  
                                    <div class="input-field col s12">
                                        <input id="answer" type="text" name="answer" class="validate" value="<?php echo $answer ?>" required>
                                        <label for="answer">Answer</label>
                                    </div>


                                </div>
                              
                                <div class="row">


                                    <!-- <div class="input-field col s12">
                                        <select multiple>
                                            <option value="" disabled selected>Choose Category</option>
                                            <option value="1">Hotels</option>
                                            <option value="2">Educations</option>
                                            <option value="3">Medical</option>
                                            <option value="3">Health</option>
                                            <option value="3">Fitness</option>
                                            <option value="3">Tution</option>
                                            <option value="3">Software</option>
                                            <option value="3">Wedding</option>
                                            <option value="3">Party</option>
                                            <option value="3">Spa/Club</option>
                                        </select>
                                        <label>Select Sub Category</label>
                                    </div> -->
                                </div>
                                <div class="row">
                                    <div class="input-field col s12">
                                        <input type="submit" name="submit_faqs" class="waves-effect waves-light btn-large" value="Submit">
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
    <script>
        // Add JavaScript to show/hide the second dropdown based on the selected category
        document.getElementById('categorySelect').addEventListener('change', function() {
            var category = this.value;
            var subcategoryDiv = document.getElementById('subcategoryDiv');
            var subcategoryLabel = document.getElementById('subcategory_label');

            if (category === "Ring") {
                subcategoryDiv.style.display = 'block';
                subcategoryLabel.style.display = 'block';
            } else {
                subcategoryDiv.style.display = 'none';
                subcategoryLabel.style.display = 'none';
            }
        });
    </script>

</body>

</html>