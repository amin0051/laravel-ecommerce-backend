function register(){
       //console.log("Register button clicked"); // ✅ Debug
    resetError();
    $.ajax({
        url: window.myRegisterRoute,
        type: "POST",
        data: $("#registerForm").serialize(),
        success: function (res) {
            if(res.status){
                localStorage.setItem("clinicErpSavedSuccess", res.msg);
                window.location.reload(); 
                
            }else{
                var inputError = res.err_field;
                if(res.err_msg){
                    var hasError = errorHandler(inputError);
                }else{
                    $(".commonErrorMsg").html(res.msg);
                }

                $('html, body').animate({ scrollTop: 0 }, 300);

            }
        },
    });

}


function register(){
    $.ajax({

        url: window

    });
}