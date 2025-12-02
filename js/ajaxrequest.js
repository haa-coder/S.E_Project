
$(document).ready(function(){
    //ajax call from already exists email

    $("#email").on("keyup blur", function(){

        let emailPattern = /^[a-zA-Z0-9._%+-]+@maju\.edu\.pk$/;
        var email= $("#email").val();
        $.ajax({
            url:'Student/addstudent.php',
            method: 'POST',
            data:{
                checkemail:"checkmail",
                email:email,
            },
            success:function(data){
                // console.log(data)
                  let count = parseInt(data);

            if (email.trim() === "") {
                $("#statusMsg2").html('<small style="color:red;">Enter email!</small>');
                $("#signup").attr("disabled", true);
                return;
            }

            if (!emailPattern.test(email)) {
                $("#statusMsg2").html('<small style="color:red;">Use MAJU email only</small>');
                $("#signup").attr("disabled", true);
                return;
            }

            if (count !== 0) {
                $("#statusMsg2").html('<small style="color:red;">Email already in use!</small>');
                $("#signup").attr("disabled", true);
            } else {
                $("#statusMsg2").html('<small style="color:green;">Email is valid!</small>');
                $("#signup").attr("disabled", false);
            }
        
            },
        });
    });
});


function addStu(){
     let emailPattern = /^[a-zA-Z0-9._%+-]+@maju\.edu\.pk$/;
    let fullname = $("#fullname").val();
    let email = $("#email").val();
    let password = $("#password").val();
    let confirmpassword = $("#confirmpassword").val();



    //Validations

    if(fullname.trim()==""){
        $("#statusMsg1").html('<small style="color:red;">Please Enter Name !</small>');
        $("#fullname").focus();
        return false;    
    } else if(email.trim()==""){
        $("#statusMsg2").html('<small style="color:red;">Please Enter Email !</small>');
        $("#email").focus();
        return false;  
    } else if(!emailPattern.test(email)){
        $("#statusMsg2").html('<small style="color:red;">Use MAJU email only (example: abc@maju.edu.pk)</small>');
        $("#email").focus();
        return false;
    }

    else if(password.trim()==""){
        $("#statusMsg3").html('<small style="color:red;">Please Enter Password !</small>');
        $("#password").focus();
        return false;  

    }  else if(confirmpassword.trim()==""){
        $("#statusMsg4").html('<small style="color:red;">Please Confirm Password !</small>');
        $("#confirmpassword").focus();
        return false;

    } else if(password !== confirmpassword){
        $("#statusMsg4").html('<small style="color:red;">Please Enter Correct Confirm Password !</small>');
        $("#confirmpassword").focus();
        return false; 
       }   else {
         $.ajax({
        url: 'Student/addstudent.php',
        method: 'POST',
        dataType: "json",
        data: {
            fullname: fullname,
            email: email,
            password: password,
            confirmpassword: confirmpassword,
        },
        success: function(data){
            console.log(data);

            if(data === "OK"){
                $("#successMsg").html("<span>Registration Successful!</span>");
                $("#registerForm")[0].reset();
                $("#statusMsg1, #statusMsg2, #statusMsg3, #statusMsg4").html("");
                setTimeout(() => {
                    $("#successMsg").fadeOut();
                }, 2500);

            } else if(data === "Failed"){
                $("#successMsg").html("<span>Unable to Register</span>");
            }
        }
    });
    }
   
}

function checkStuLogin(){
    // console.log("sds")
    let stuLogEmail=$("#email").val();
    let stuLogPass=$("#password").val();

    $.ajax({
        url: 'Student/addstudent.php',
        method: "POST",
        data:{
            checkLogemail:"checklogmail",
            stuLogEmail:stuLogEmail,
            stuLogPass:stuLogPass,
        },
        success:function(data){
            // console.log(data);
             data = $.trim(data);  // important

            if (data == "1") {
                $("#statusLogMsg").html('<small style="color:green;">Logging in...</small>');
                window.location.href = "student-dashboard.php";
            } else {
                $("#statusLogMsg").html('<small style="color:red;">Invalid Email or Password!</small>');
            }
        },
    });
}
