$(".alert-dismissible").fadeOut(0);  
$('#form1').submit(function(e)
{
    if($('#form1').parsley().isValid()) 
    { 
        $('#submit').attr('disabled',true);
        url = BASEURL + 'profile/update_data';
        $('#submit').text('Updating...');
        
        e.preventDefault();
        $.ajax({             
            url : url,
            type:"POST",
            data:new FormData(this),  
            processData:false,
            contentType:false,
            cache:false, 
            dataType: "JSON", 
            success: function(result)
            {  
                if(result.status  == 'ok')
                { 
                  $('#submit').attr('disabled',false);
                  $('#submit').text('Update'); 
                  $(".alert-danger").hide(); 
                  $(".alert-success").show(); 
                  $(".alert-success-msg").html(result.message);
                  setTimeout(function () 
                  { 
                    $(".alert-success").fadeOut(500); 
                  }, 10000);   
                } 
                else
                { 
                  $('#submit').attr('disabled',false);
                  $('#submit').text('Update'); 
                  $(".alert-success").hide(); 
                  $(".alert-danger").show(); 
                  $(".alert-danger-msg").html(result.message);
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

$('#um_sm_id').on('change',function()
{
  var um_sm_id = $(this).val(); 
  $('[name="um_support"]').val(um_sm_id); 
});

 
$('#form3').submit(function(e)
{
    if($('#form3').parsley().isValid()) 
    { 
        $('#btn-submit3').attr('disabled',true);
        url = BASEURL + 'profile/update_password';
        $('#btn-submit3').text('Updating...');
        
        e.preventDefault();
        $.ajax({             
            url : url,
            type:"POST",
            data:new FormData(this),  
            processData:false,
            contentType:false,
            cache:false, 
            dataType: "JSON", 
            success: function(result)
            { 
                if(result.status  == 'ok')
                {   
                  $('#btn-submit3').attr('disabled',false);
                  $('#btn-submit3').text('Change Password');
                  $('#form3')[0].reset(); 
                  $(".alert-danger").hide(); 
                  $(".alert-success").show(); 
                  $(".alert-success-msg").html(result.message);
                  setTimeout(function () 
                  { 
                    $(".alert-success").fadeOut(500); 
                  }, 10000);
                } 
                else
                { 
                  $('#btn-submit3').attr('disabled',false);
                  $('#btn-submit3').text('Change Password');
                  $('#form3')[0].reset(); 
                  $(".alert-success").hide(); 
                  $(".alert-danger").show(); 
                  $(".alert-danger-msg").html(result.message);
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
 
  var get_u_country = $("#get_u_country").val();
  var get_u_state = $("#get_u_state").val();
  var get_u_city = $("#get_u_city").val(); 
  if(get_u_country)
  {  
    $.ajax(
    { 
        type:'POST',
        url: BASEURL + 'Profile/getStateList', 
        data:'country_id='+get_u_country,
        success:function(data)
        {
          $('#s_state').html('<option value="">Select State</option>'); 
          var dataObj = jQuery.parseJSON(data);
          if(dataObj)
          {
              $(dataObj).each(function(){
                  var option = $('<option />');
                  option.attr('value', this.id).text(this.state_name);           
                  $('#s_state').append(option); 
                  $(".s_state option[value='" + get_u_state + "'").prop("selected", true);
              });
              // The saved city list is loaded by the city request below; do not clear it here (it may finish first).
          }
          else
            {
                $('#s_state').html('<option value="">State Not available</option>');
            }
        }
    }); 
  }
  else
  {
      $('#s_state').html('<option value="">Select Country First</option>');
      $('#s_city').html('<option value="">Select State First</option>'); 
  }  
  if(get_u_state)
  {
    $.ajax(
    { 
        type:'POST',
        url: BASEURL + 'Profile/getCityList', 
        data:'state_id='+get_u_state,
        success:function(data)
        {
          $('#s_city').html('<option value="">Select City</option>'); 
          var dataObj = jQuery.parseJSON(data);
          if(dataObj)
          {
              $(dataObj).each(function(){
                  var option = $('<option />');
                  option.attr('value', this.id).text(this.city_name);           
                  $('#s_city').append(option); 
                  $(".s_city option[value='" + get_u_city + "'").prop("selected", true);
              });
          }
          else
          {
              $('#s_city').html('<option value="">City Not available</option>');
          }
        }
    }); 
  }  
  else
  {
      $('#s_city').html('<option value="">Select State First</option>'); 
  } 

$('#s_country').on('change',function() 
{
  s_country = $("#s_country").val(); 
  if(s_country)
  {
      $.ajax(
      {
          type:'POST',
          url: BASEURL + 'getStateList', 
          data:'country_id='+s_country,
          success:function(data)
          {
            $('#s_state').html('<option value="">Select State</option>'); 
            var dataObj = jQuery.parseJSON(data);
            if(dataObj)
            {
                $(dataObj).each(function()
                {
                    var option = $('<option />');
                    option.attr('value', this.id).text(this.state_name);           
                    $('#s_state').append(option); 
                });
                $('#s_city').html('<option value="">Select City</option>'); 
            }
            else
            {
                $('#s_state').html('<option value="">State Not available</option>');
            }
          }
      });
  }
  else
  {
      $('#s_state').html('<option value="">Select Country First</option>');
      $('#s_city').html('<option value="">Select State First</option>'); 
  }  
}); 

$('#s_state').on('change',function()
{
    var s_state = $(this).val();
    if(s_state)
    {
        $.ajax({
            type:'POST',
            url: BASEURL + 'getCityList',  
            data:'state_id='+s_state,
            success:function(data)
            {
                $('#s_city').html('<option value="">Select City</option>'); 
                var dataObj = jQuery.parseJSON(data);
                if(dataObj){
                    $(dataObj).each(function()
                    {
                        var option = $('<option />');
                        option.attr('value', this.id).text(this.city_name);           
                        $('#s_city').append(option);
                    });
                }
                else
                {
                    $('#s_city').html('<option value="">City Not available</option>');
                }
            }
        }); 
    }
    else
    {
        $('#s_city').html('<option value="">Select State First</option>'); 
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

// Good Service Tax is for Suppliers only (Q1 - Stakeholder). The page renders it visible for a Supplier.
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
