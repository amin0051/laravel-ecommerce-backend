

$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': document
            .querySelector('meta[name="csrf-token"]')
            .getAttribute('content')
    }
});

function resetError(){
    // Remove red border
    $('#registerForm .form-control').removeClass('is-invalid');

    // Remove error message
    $('#registerForm .invalid-feedback').remove();

    // Clear common error message
    $('.commonErrorMsg').html('');
}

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


function confirmDelete(){
    
    resetError();
    $.ajax({
        url: window.myDestroyRoute,
        type: "POST",
        data: $("#registerForm").serialize(),
        success: function (res) {
            if(res.status){
                localStorage.setItem("clinicErpSavedSuccess", res.msg);
                window.location.href = window.myIndexRoute;
            }else{
                var inputError = res.err_field;
                if(res.err_msg){
                    var hasError = errorHandler(inputError);
                }else{
                    $(".commonErrorMsg").html(res.msg);
                }

                $('#businessDrawer .erp-drawer-body').animate({ scrollTop: 0 }, 300);
            }
        },
    });    
    
}

function update(){
    resetError();
    var form = $("#registerForm")[0]; 
    var formData = new FormData(form);

    $.ajax({
        url: window.myUpdateRoute,
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function (res) {
            if(res.status){
                localStorage.setItem("clinicErpSavedSuccess", res.msg);
                window.location.href = window.myIndexRoute;
            }else{
                var inputError = res.err_field;
                if(res.err_msg){
                    var hasError = errorHandler(inputError);
                }else{
                    $(".commonErrorMsg").html(res.msg);
                }

                $('#businessDrawer .erp-drawer-body').animate({ scrollTop: 0 }, 300);
            }
        },
    });
}

function resetError(){
    $(".commonErrorMsg").html("");
    $("#successAlert").html("");
    errorHandler([]);
}


function errorHandler(inputError){
  const fields = window.myErrorHandlerFields;
  let errorMessages=[];
  let hasErrorFlag = 0;
 fields.forEach((fieldName, index) => {
    const $field = $(fieldName.selector); // define $field

    if (!Object.keys(inputError).includes(fieldName.name)) {
        // Remove invalid class
        $field.removeClass('is-invalid');

        // Remove the error div after the outlined-group wrapper
        $field.closest('.outlined-group').next('.myinvalid-feedback').remove();
    } else {
        hasErrorFlag++;
    }
 })

  // Highlight fields that have validation errors
    Object.keys(inputError).forEach(fieldName => {
    const errorField = fields.find(f => f.name === fieldName);
    if (errorField) {
         const $field = $(`[name="${fieldName}"]`);
          $field.addClass('is-invalid');
         // $field.css('background-color', '#ffe6ea');  
          let msg = inputError[fieldName];
        if (!$field.closest('.outlined-group').next('.myinvalid-feedback').length) {
            $field.closest('.outlined-group').after(
                `<div class="myinvalid-feedback">${msg}</div>`
            );
        } else {
            // Update existing error message
            $field.closest('.outlined-group').next('.myinvalid-feedback').text(msg);
        }
    }
  });
  return hasErrorFlag;
}


if(localStorage.getItem("clinicErpSavedSuccess")){
    let myLocalStorageVal = localStorage.getItem("clinicErpSavedSuccess");
    document.getElementById("successAlert").innerHTML = "<p>"+myLocalStorageVal+"</p>";
    localStorage.removeItem("clinicErpSavedSuccess");
}






