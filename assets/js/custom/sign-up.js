$('#resetForm').click(function()
{
  document.getElementById("register_form").reset();
  $('#register_form').parsley().reset();
});

$(".alert-dismissible").fadeOut(0); 

$('#register_form').submit(function(e)
{ 
  if($('#register_form').parsley().isValid()) 
  { 
    $('#submit').attr('disabled',true);
    $('#submit').text('Please wait...');

    e.preventDefault();
    $.ajax({             
        url : BASEURL + 'register',            
        type:"POST",
        data:new FormData(this), 
        processData:false,
        contentType:false,
        cache:false,
        //async:false,
        dataType: "JSON", 
        success: function(returnData)
        { 
            if(returnData.status  == 'Success')
            {  
              $('#register_form')[0].reset(); 
              $('#submit').attr('disabled',false);
              $('#submit').text('Register Now');
              $('.address_div').fadeOut(0);
              $(".alert-success").show(); 
              $(".alert-success-msg").html(returnData.message);

              // window.location.href = BASEURL + 'profile';  
              setTimeout(function () 
              { 
                $(".alert-success").fadeOut(500); 
              }, 10000);
            } 
            else
            { 
              $('#register_form')[0].reset();
              $('#submit').attr('disabled',false);
              $('#submit').text('Register Now');
              $(".alert-danger").show(); 
              $(".alert-danger-msg").html(returnData.message);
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

var today = new Date();
$('#s_dob').datepicker({
  // format: 'mm-dd-yyyy',
  autoclose:true,
  endDate: "today",
  maxDate: today
}).on('changeDate', function (ev) 
{
  $(this).datepicker('hide');
}); 

    

$('#u_country').on('change',function() 
{
  u_country = $("#u_country").val(); 
  if(u_country)
  {
      $.ajax(
      {
          type:'POST',
          url: BASEURL + 'getStateList', 
          data:'country_id='+u_country,
          success:function(data)
          {
            $('#u_state').html('<option value="">Select State</option>'); 
            var dataObj = jQuery.parseJSON(data);
            if(dataObj)
            {
                $(dataObj).each(function()
                {
                    var option = $('<option />');
                    option.attr('value', this.id).text(this.state_name);           
                    $('#u_state').append(option); 
                });
                $('#u_city').html('<option value="">Select City</option>'); 
            }
            else
            {
                $('#u_state').html('<option value="">State Not available</option>');
            }
          }
      });
  }
  else
  {
      $('#u_state').html('<option value="">Select Country First</option>');
      $('#u_city').html('<option value="">Select State First</option>'); 
  }  
}); 

$('#u_state').on('change',function()
{
    var u_state = $(this).val();
    if(u_state)
    {
        $.ajax({
            type:'POST',
            url: BASEURL + 'getCityList',  
            data:'state_id='+u_state,
            success:function(data)
            {
                $('#u_city').html('<option value="">Select City</option>'); 
                var dataObj = jQuery.parseJSON(data);
                if(dataObj){
                    $(dataObj).each(function()
                    {
                        var option = $('<option />');
                        option.attr('value', this.id).text(this.city_name);           
                        $('#u_city').append(option);
                    });
                }
                else
                {
                    $('#u_city').html('<option value="">City Not available</option>');
                }
            }
        }); 
    }
    else
    {
        $('#u_city').html('<option value="">Select State First</option>'); 
    }
});

$('.s_gst_div').fadeOut(0);
$('#s_type').on('change',function()
{
    var s_type = $(this).val();
    if(s_type == "Supplier")
    {
      $('.s_gst_div').fadeIn(500);
      $('#s_gst').attr("required", true);
    }
    else
    { 
      $('.s_gst_div').fadeOut(500);
      $('#s_gst').attr("required", false);
    }
});

// $('.address_div').fadeOut(0);
// $('.pincode_div').fadeOut(0);
// $('#s_type').on('change',function()
// {
//     var s_type = $(this).val(); 
//     if(s_type == "User")
//     {
//       $('.address_div').fadeIn(500);
//       $('#s_address').attr("required", true);
//       $('.pincode_div').fadeIn(500);
//       $('#s_pincode').attr("required", true);
//     }
//     else
//     {
//       $('.address_div').fadeOut(500);
//       $('#s_address').attr("required", false);
//       $('.pincode_div').fadeOut(500);
//       $('#s_pincode').attr("required", false);
//     }
// });
