<?php
 $insert = false;
 $login_modal = false;   
if(isset($_POST['name'])){
$server = "localhost";
$username = "root";
$password = "";

$con = mysqli_connect($server, $username, $password);

// if(!$con){
//     die("Connected Failed");
//     }else{
//         echo "database Connected Successfully";
//         }

    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $others = $_POST['others'];


    // $sql = "INSERT INTO `test`.`students_registration` (`name`, `age`, `gender`, `email`, `phone`, `other`) VALUES 
    // ('$name', '$age', '$gender', '$email', '$phone', '$others', current_timestamp());";

    $sql = "INSERT INTO `test`.`students_registration` (`name`, `age`, `gender`, `email`, `phone`, `other`) 
    VALUES ('$name', '$age', '$gender', '$email', '$phone', '$others');";


    // echo $sql;

    if($con->query($sql) == true){
        $insert = true;
        }else{
        echo "Error: Occur";
    }
    $con->close();
}
?>  


<!doctype html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="./src/output.css" rel="stylesheet">
    <title>Student Registration Form</title>
</head>

<body>
    <!-- /////////////////  Student Registration /////////////////////// -->

    <div class="flex justify-center items-center p-2 gap-3 mt-3">
        <button class="btn bg-success text-black" onclick="my_modal_3.showModal()">Student Registration Form</button>
        <button class="btn bg-success text-black" onclick="my_modal_4.showModal()">Student Login</button>

    
    </div>
    <dialog id="my_modal_3" class="modal">
        <div class="modal-box relative overflow-hidden" >
           <!-- Submitting Loader [Start] -->
   <div id="internalLoader" class="hidden absolute inset-0 z-50 flex flex-col justify-center items-center bg-white/50 backdrop-blur-sm">
                <span class="loading loading-spinner loading-lg text-black scale-150"></span>
                <p class="text-black mt-4 animate-pulse tracking-widest">SUBMITTING...</p>
            </div>
    <!-- Submitting Loader [End] -->
            <form method="dialog">
                <button class="btn btn-sm btn-circle btn-ghost absolute right-2 top-2">✕</button>
            </form>
            <fieldset class="fieldset border-base-300 rounded-box">
                <h2 class="fieldset-legend text-[20px] sm:text-[30px] text-center mx-auto">Student Registration Form</h2>
                 <div id="success_msg" style="display: none;">
                    <p class="bg-success text-black w-full p-2 mb-4 text-[16px] text-center rounded-lg shadow fade-in">
                        <?php echo $name?> Thank You For Submitting Your Form.
                    </p>
                </div>
                <form action="<?php $_SERVER['PHP_SELF'];?>" method="post" onsubmit="return validateForm()">
                 <div class="flex gap-2">
                    <div> 
                        <label class="label">Fullname</label>
                        <input id="name" name="name" type="text" class="input w-full" placeholder="Full Name" oninput="validateName()" />
                        <span id="name_err" class="text-error text-xs ml-1"></span>
                    </div>
                    <div>
                        <label class="label">Age</label>
                        <input id="age" name="age" type="text" class="input w-full" placeholder="Your Age" oninput="validateAge()"/>
                        <span id="age_err" class="text-error text-xs ml-1"></span>
                    </div>
                </div>
                <div class="flex gap-2">
                    <div>
                        <label class="label">Gender</label>
                        <input id="gender" name="gender" type="text" class="input w-full" placeholder="Gender" oninput="validateGender()"/>
                        <span id="gender_err" class="text-error text-xs ml-1"></span>
                    </div>
                    <div>
                        <label class="label">Email</label>
                        <input id="email" name="email" type="email" class="input w-full" placeholder="Email" oninput="validateEmail()"/>
                        <span id="email_err" class="text-error text-xs ml-1"></span>
                    </div>
                </div>
                <label class="label">Phone</label>
                <input id="phone" name="phone" type="number" class="input w-full" placeholder="Phone Number" oninput="validatePhone()"/>
                <span id="phone_err" class="text-error text-xs ml-1"></span>
                    <label class="label">Write For us</label>
                    <textarea name="others" class="input w-full" rows="10" cols="10" name="" id="" placeholder="Write For us"></textarea>
                    <button id="submitBtn" class="btn btn-neutral mt-4 bg-success text-black w-full">Register Now</button>
                </form>
            </fieldset>
        </div>
    </dialog>

 <?php
        if($insert == true){
        echo "<script>
            window.onload = function(){
                // 1. Modal Open karein
                document.getElementById('my_modal_3').showModal();
                
                // 2. Internal Loader Dikhaen (Z-Index high hai, so ye top pe aayega)
                const loader = document.getElementById('internalLoader');
                loader.classList.remove('hidden');

                // 3. Pehla Timer (3 Seconds for Loader)
                setTimeout(function() {
                    // Loader Chupayen
                    loader.classList.add('hidden');
                    
                    // Success Msg Dikhayen
                    const msg = document.getElementById('success_msg');
                    if(msg) {
                        msg.style.display = 'block';
                        
                        // 4. Dusra Timer (3 Seconds for Message)
                        setTimeout(function(){
                            // Message ko bhi chupa dein (slide up effect ke liye jquery use hoti hai, magar yahan simple hide kar rahe hain)
                            msg.style.display = 'none';
                        }, 5000); // Message 3 second baad ghayab hoga
                    }
                }, 3000); // Loader 3 second baad ghayab hoga
            }
        </script>";
    }
    ?>
               <!-- /////////////////  Student Registration [End] /////////////////////// -->
               
               <!-- /////////////////  Student Login Form [Start] /////////////////////// -->
          
    <dialog id="my_modal_4" class="modal">
        <div class="modal-box relative overflow-hidden" >
           <!-- Submitting Loader [Start] -->
   <div id="internalLoader" class="hidden absolute inset-0 z-50 flex flex-col justify-center items-center bg-white/50 backdrop-blur-sm">
                <span class="loading loading-spinner loading-lg text-black scale-150"></span>
                <p class="text-black mt-4 animate-pulse tracking-widest">Processing...</p>
            </div>
    <!-- Submitting Loader [End] -->
            <form method="dialog">
                <button class="btn btn-sm btn-circle btn-ghost absolute right-2 top-2">✕</button>
            </form>
            <fieldset class="fieldset border-base-300 rounded-box">
            <?php     
             if($login_modal){
                echo '<h2 class="fieldset-legend text-[20px] sm:text-[30px] text-center mx-auto">Login</h2>';
                } else{
                  echo '<h2 class="fieldset-legend text-[20px] sm:text-[30px] text-center mx-auto">Login</h2>'; 
                }
                    ?>
                 <div id="success_msg" style="display: none;">
                    <p class="bg-success text-black w-full p-2 mb-4 text-[16px] text-center rounded-lg shadow fade-in">
                        <?php echo $name?> Thank You For Submitting Your Form.
                    </p>
                </div>
                <form action="<?php $_SERVER['PHP_SELF'];?>" method="post" onsubmit="return validateForm()">
                    <div>
                        <label class="label">Email</label>
                        <input id="email" name="email" type="email" class="input w-full" placeholder="Email" oninput="validateEmail()"/>
                        <span id="email_err" class="text-error text-xs ml-1"></span>
                    </div>
                    <div>
                        <label class="label">Password</label>
                        <input id="password" name="password" type="password" class="input w-full" placeholder=".........." oninput="validatePassword()"/>
                        <span id="password_err" class="text-error text-xs ml-1"></span>
                    </div>
                    <button id="submitBtn" class="btn btn-neutral mt-4 bg-success text-black w-full">Login</button>
                </p>
            </form>
            <p class="w-full text-[16px] p-2 text-center">Create An Account
            <!-- <button class="btn bg-success text-[gray]" onclick="my_modal_5.showModal()">Registration</button> -->
            <button id="registd" class="text-[gray] cursor-pointer">Register</button>
            </fieldset>
        </div>

       
    </dialog>          

        <!-- /////////////////  Student Login Form [End] /////////////////////// -->
    
    <script>
        // Name Validation
        function validateName() {
            let field = document.getElementById('name');
            let error = document.getElementById('name_err');
            // Check agar empty hai ya 3 characters se kam hai
            if (field.value.trim() == "" || field.value.length < 3) {
                field.classList.add('input-error');
                field.classList.remove('input-success');
                error.innerHTML = "Name must be at least 3 chars";
                return false;
            } else {
                field.classList.remove('input-error');
                field.classList.add('input-success');
                error.innerHTML = "";
                return true;
            }
        }

        // Age Validation
        function validateAge() {
            let field = document.getElementById('age');
            let error = document.getElementById('age_err');
            // Check agar number nahi hai ya 18 se kam hai
            if (field.value == "" || field.value < 10 || field.value > 100) {
                field.classList.add('input-error');
                field.classList.remove('input-success');
                error.innerHTML = "Valid Age (10-100)";
                return false;
            } else {
                field.classList.remove('input-error');
                field.classList.add('input-success');
                error.innerHTML = "";
                return true;
            }
        }

        // Email Validation (Regex Pattern)
        function validateEmail() {
            let field = document.getElementById('email');
            let error = document.getElementById('email_err');
            let pattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/; // Simple email regex
            
            if (!field.value.match(pattern)) {
                field.classList.add('input-error');
                field.classList.remove('input-success');
                error.innerHTML = "Invalid Email Address";
                return false;
            } else {
                field.classList.remove('input-error');
                field.classList.add('input-success');
                error.innerHTML = "";
                return true;
            }
        }

        // Phone Validation
        function validatePhone() {
            let field = document.getElementById('phone');
            let error = document.getElementById('phone_err');
            // Check length (Misaal ke tour par 11 digits)
            if (field.value.length < 11) {
                field.classList.add('input-error');
                field.classList.remove('input-success');
                error.innerHTML = "Phone must be 11 digits";
                return false;
            } else {
                field.classList.remove('input-error');
                field.classList.add('input-success');
                error.innerHTML = "";
                return true;
            }
        }

        // Gender Validation
        function validateGender() {
            let field = document.getElementById('gender');
            let error = document.getElementById('gender_err');
            if (field.value.trim() == "") {
                field.classList.add('input-error');
                error.innerHTML = "Required";
                return false;
            } else {
                field.classList.remove('input-error');
                field.classList.add('input-success');
                error.innerHTML = "";
                return true;
            }
        }

        function validateForm() {
            let v1 = validateName();
            let v2 = validateAge();
            let v3 = validateEmail();
            let v4 = validatePhone();
            
            if (v1 && v2 && v3 && v4) {
                return true;
            } else {
                alert("Invalid Form");
                return false;
            }
        }
    </script>


</body>

</html>



<!-- INSERT INTO `students_registration` (`s.no`, `name`, `age`, `gender`, `email`, `phone`, `other`, `dt`) VALUES (NULL, 'Hasnain', '24', 'Male', 'hasnain@gmail.com', '0316961368', 'checkbox can control the state of modal and labels can toggle the checkbox so we can open', current_timestamp()); -->
