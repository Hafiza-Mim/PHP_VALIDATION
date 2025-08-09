<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            min-height: 100vh;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;

        }

        fieldset {
            width: 400px;
            display: flex;
            gap: 10px;
            flex-direction: column;
        }

        form {
            padding: 14px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.4);

        }

        .buttonsection {
            width: 100%;
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        button {
            padding: 10px 20px;
            border-radius: 10px;


        }

        button:hover {
            color: aquamarine;
            background-color: beige;


        }

        .error {
            color: red;
        }

        .success {
            color: green;
        }

        .gendersection {
            width: 100%;
            display: flex;
            justify-content: center;
            gap: 10px;
        }
    </style>
</head>

<body>
    <?php
    $name = $email = $password = $gender = $dateofbirth = $phn = "";
    $nameStatus = $emailStatus = $passwordStatus = $finalStatus = $genderStatus = $dateofbirthStatus = $phnStatus = "";
    $nameErr = $emailErr = $passwordErr = $finalErr = $genderErr = $dateofbirthErr = $phnErr = "";

    function test_input($data)
    {
        return htmlspecialchars(trim(stripslashes($data)));
    }


    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = test_input($_POST["name"]);
        $email = test_input($_POST["email"]);
        $password = test_input($_POST["password"]);
        $phn = test_input($_POST["phn"]);
        $dateofbirth = test_input($_POST["dateofbirth"]);
        $gender = isset($_POST["gender"]) ? test_input($_POST["gender"]) : "";
    }

    $isVaild = true;

    //name validation

    if (empty($name)) {
        $nameErr = "please enter your name!";
        $nameStatus = "error";
        $isVaild = false;
    } elseif (strlen($name) < 3) {
        $nameErr = "anme should be 3 corittoro!";
        $nameStatus = "error";
        $isVaild = false;
    } else {
        $nameErr = "SUCCESS!";
        $nameStatus = "success";
    }

    //emailvalidation

    if (empty($email)) {
        $emailErr = "please enter your email";
        $emailStatus = "error";
        $isVaild = false;
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailErr = "valid email write";
        $emailStatus = "error";
        $isVaild = false;
    } else {
        $emailErr = "SUCCESSE";
        $emailStatus = "success";
    }



    //password validation

    if (empty($password)) {
        $passwordErr = "plesw enter";
        $passwordStatus = "error";
        $isVaild = false;
    } elseif (!preg_match("/[A-Z]/", $password)) {
        $passwordErr = "pleasw upper class";
        $passwordStatus = "error";
        $isVaild = false;
    } elseif (!preg_match("/[a-z]/", $password)) {
        $passwordErr = "pleasw upper class";
        $passwordStatus = "error";
        $isVaild = false;
    } elseif (!preg_match("/[!@#$%^&1]/", $password)) {
        $passwordErr = "pleasw upper class";
        $passwordStatus = "error";
        $isVaild = false;
    } elseif (!preg_match("/[0-9]/", $password)) {
        $passwordErr = "pleasw upper class";
        $passwordStatus = "error";
        $isVaild = false;
    } else {
        $passwordErr = "success";
        $passwordStatus = "success";
    }

    //Phn error
    if (empty($phn)) {
        $phnErr = "please enter";
        $phnStatus = "error";
        $isVaild = false;
    } else if (strlen($phn) < 10) {
        $phnErr = "plese 10";
        $phnStatus = "error";
        $isVaild = "false";
    } else {
        $phnErr = "SUCCESS!!!!";
        $phnStatus = "success";
    }
    //date of birth validation
    if (empty($dateofbirth)) {
        $dateofbirthErr = "please enter!!!";
        $dateofbirthStatus = "error";
        $isValid = "false";
    } else {
        $dateofbirthErr = "SUCCESS!!";
        $dateofbirthStatus = "success";
    }

    //gender validtion
    if (empty($gender)) {
        $genderErr = "please enter!!!";
        $genderStatus = "error";
        $isValid = "false";
    } else {
        $genderErr = "SUCCESS!!";
        $genderStatus = "success";
    }







    //final validation
    if ($isVaild) {
        $finalErr = "submit suucessfuy";
        $finalStatus = "success";
    } else {
        $finalErr = "invalid input";
        $finalStatus = "error";
    }






    ?>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"])  ?> connect.php " method="post" class="myform">
        <fieldset>
            <legend>login form</legend>
            <label>name: </label>
            <input type="text" name="name" class="name input" value="<?php echo $name ?>">
            <span class="<?php echo $nameStatus ?>"><?php echo $nameErr ?></span>
            <label>email: </label>

            <input type="email" name="email" class="email input" value="<?php echo $email ?>">
            <span class="<?php echo $emailStatus ?>"><?php echo $emailErr ?></span>
            <label>password: </label>
            <input type="password" name="password" class="password input" value="<?php echo $password ?>">
            <span class="<?php echo $passwordStatus ?>"><?php echo $passwordErr ?></span>


            <label for="date">Date of birth: </label>
            <input type="date" name="dateofbirth" class="date input" value="<?php echo $date ?>">

            <span class="<?php echo $dateofbirthStatus ?>"><?php echo $dateofbirthErr ?></span>

            <div class="gendersection">

                <label for="gender">Gender: </label>
                <input type="radio" name="gender" value="male" <?php if ($gender == "male") echo "checked" ?>>Male
                <input type="radio" name="gender" value="female" <?php if ($gender == "female") echo "checked" ?>>Female
            </div>
            <span class="<?php echo $genderStatus ?>"> <?php echo $genderErr ?></span>

            <label for="phn">phn: </label>
            <input type="phn" name="phn" class="phn input" value="<?php echo $phn ?>">
            <span class="<?php echo $phnStatus ?>"><?php echo $phnErr ?></span>


            <div class="buttonsection">
                <button type="submit">Submit </button>
                <button type="reset">Reset</button>


            </div>
            <span class="<?php echo $finalStatus ?>"><?php echo $finalErr ?></span>






        </fieldset>
    </form>




   
</body>

</html>