$(".alert-dismissible").fadeOut(0); 

$('#login_form').submit(function(e)
{ 
  if($('#login_form').parsley().isValid()) 
  {    
    e.preventDefault();
    $.ajax({      
        url : BASEURL + 'check_auth',            
        type:"POST",
        data:new FormData(this), 
        processData:false,
        contentType:false,
        cache:false,
        async:false,
        dataType: "JSON", 
        success: function(returnData)
        { 
            if(returnData.status  == 'Success')
            {  
              window.location.href = BASEURL + 'welcome';  
            } 
            else
            { 
              $('#login_form')[0].reset();

              $(".alert-danger").show(); 
              $(".alert-danger-msg").html(returnData.message);                            
               setTimeout(function () 
              { 
                $(".parsley-errors-list").fadeOut(0); 
              $(".parsley-required").fadeOut(0);               
            }, 0);
              
              setTimeout(function () 
              { 
                $(".alert-danger").fadeOut(500); 
              }, 10000);
            } 
        }
    });
    return false;
  }  
});