<!DOCTYPE html>
<html lang="en">


<head>
    <?php include('include/head_admin.php');
    $page_id = '';
    if(isset($_POST['change_details'])){
        $username = $_POST['username'];
        $password = $_POST['password'];

        $sql = mysqli_query($con,"UPDATE `admin_users` SET `username`='$username',`password`='$password' WHERE `id` = '1'");
        if($sql){
            echo "<script>alert('Details Updated Successfully.')</script>";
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
                        <li><a href="#"><i class="fa fa-home" aria-hidden="true"></i> Home</a>
                        </li>
                        <li class="active-bre"><a href="#"> User Details</a>
                        </li>
                    </ul>
                </div>
                <div class="sb2-2-3">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="box-inn-sp">
                                <div class="inn-title">
                                    <h4>Edit User Details</h4>
                                    <!-- <p>Airtport Hotels The Right Way To Start A Short Break Holiday</p> -->
                                </div>
                                <div class="tab-inn">
                                    <form method="post">
                                        <div class="row">
                                            <?php 
                                            $data = mysqli_fetch_assoc(mysqli_query($con,"SELECT * FROM `admin_users`"));
                                            ?>
                                            <div class="input-field col s6">
                                                <input id="username" type="text"  name="username" value="<?php echo $data['username'] ?>" class="validate" required>
                                                <label for="username">User Name</label>
                                            </div>
                                            <div class="input-field col s6">
                                                <input id="password" type="text" name="password" value="<?php echo $data['password'] ?>" class="validate" required>
                                                <label for="password">Password</label>
                                            </div>
                                        </div>
                                        <!-- <div class="row">
                                            <div class="input-field col s6">
                                                <input id="phone" type="text" value="+01 1234 4654" class="validate">
                                                <label for="phone">Mobile</label>
                                            </div>
                                            <div class="input-field col s6">
                                                <input id="cphone" type="text" value="+01 6541 32145" class="validate">
                                                <label for="cphone">Phone</label>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="input-field col s6">
                                                <input id="city" type="text" value="Illunois" class="validate">
                                                <label for="city">City</label>
                                            </div>
                                            <div class="input-field col s6">
                                                <input id="country" type="text" value="United States" class="validate">
                                                <label for="country">Country</label>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="input-field col s6">
                                                <input id="password" type="password" value="aksdjfhasdf" class="validate">
                                                <label for="password">Password</label>
                                            </div>
                                            <div class="input-field col s6">
                                                <input id="password1" type="password" value="asdfaefrerfg" class="validate">
                                                <label for="password1">Confirm Password</label>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="input-field col s12">
                                                <input id="email" type="email" value="marshahi@mail.com" class="validate">
                                                <label for="email">Email</label>
                                            </div>
                                            <div class="input-field col s12">
                                                <input id="email1" type="email" value="marshahi@mail.com" class="validate">
                                                <label for="email1">Alternate Email</label>
                                            </div>
                                        </div> -->
                                        <div class="row">
                                            <div class="input-field col s12">
                                                <input type="submit" name="change_details" class="waves-effect waves-light btn-large">
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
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