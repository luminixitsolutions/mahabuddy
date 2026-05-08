<?php include 'headerin.php';include 'admin-css.php'; ?>

<style type="text/css">
 <style type="text/css">
    .password-tog-info {
        display: inline-block;
        cursor: pointer;
        font-size: 12px;
        font-weight: 600;
        position: absolute;
        right: 50px;
        top: 30px;
        text-transform: uppercase;
        z-index: 2;
    }

    fieldset legend {
        background: inherit;
        font-family: "Lato", sans-serif;
        color: #650812;
        font-size: 15px;
        left: 10px;
        padding: 0 10px;
        position: absolute;
        top: -12px;
        font-weight: 400;
        width: auto !important;
        border: none !important;
    }

    fieldset {
        background: #ffffff;
        border: 1px solid #4FAFB8;
        border-radius: 5px;
        margin: 20px 0 1px 0;
        padding: 20px;
        position: relative;
    }

    .h-100 {
    height: 10px !important; 
}

.form-control {
border: 1px solid rgba(24, 28, 33, 0.1);
}
    </style>
 <?php 
$id = $_GET['id'];
$sql7 = "SELECT * FROM tbl_users WHERE id='$userid'";
$row7 = getRecord($sql7);
//$row7['Options'] = explode(',', $row7['Options']);
?>


        <!-- main page content -->
        <div class="main-container container">
            
            <div class="layout-content">

<div class="container-fluid flex-grow-1 container-p-y">
                        <h4 class="font-weight-bold py-3 mb-0">Edit Profile</h4>

                        <div class="card mb-4">
                            <div class="card-body">
                                <div id="alert_message"></div>
                                <form id="validation-form" method="post" autocomplete="off" action="ajax_files/ajax_freelancer.php" enctype="multipart/form-data">
                                    <input type="hidden" name="id" value="<?php echo $userid; ?>" id="userid">
                                    <input type="hidden" name="action" value="Save" id="action">
                                  
                                    <div class="form-row">
                                       
                                                   
                                       <div class="form-group col-md-12">
                                            <label class="form-label">Business Partner Name <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="Fname" id="Fname" class="form-control"
                                                placeholder="" value="<?php echo $row7["Fname"]; ?>"
                                                autocomplete="off">
                                        </div>

                                        <!-- <div class="form-group col-md-4">
                                            <label class="form-label">Middle Name</label>
                                            <input type="text" name="Mname" id="Mname" class="form-control"
                                                placeholder="" value="<?php echo $row7["Mname"]; ?>"
                                                autocomplete="off">
                                        </div>

                                         <div class="form-group col-md-4">
                                            <label class="form-label">Last Name <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="Lname" id="Lname" class="form-control"
                                                placeholder="" value="<?php echo $row7["Lname"]; ?>"
                                                autocomplete="off">
                                        </div>-->

 <div class="form-group col-md-12">
                                            <label class="form-label">Permanent Address </label>
                                            <textarea name="Address" class="form-control" placeholder="Address"
                                                autocomplete="off"><?php echo $row7["Address"]; ?></textarea>
                                            <div class="clearfix"></div>
                                        </div>
                                        
                                        
                                       <!-- <div class="form-group col-md-6">
                                            <label class="form-label">Password <span
                                                    class="text-danger">*</span></label>
                                            <input type="password" name="Password" id="Password" class="form-control"
                                                placeholder="Password" value="<?php echo $row7["Password"]; ?>">
                                            <div class="clearfix"></div>
                                        </div>-->
                                       
                                        <div class="form-group col-md-4">
                                            <label class="form-label">Mobile No <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="Phone" id="Phone" class="form-control"
                                                placeholder="Mobile No" value="<?php echo $row7["Phone"]; ?>" disabled style="background-color: lightgrey;">
                                            <div class="clearfix"></div>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label class="form-label">Another Mobile No</label>
                                            <input type="text" name="Phone2" class="form-control"
                                                placeholder="Another Mobile No" value="<?php echo $row7["Phone2"]; ?>">
                                            <div class="clearfix"></div>
                                        </div>
                                        
                                        <!--<div class="form-group col-md-4">
                                            <label class="form-label">Another Father/Mother Contact No</label>
                                            <input type="text" name="FatherPhone" class="form-control"
                                                placeholder="" value="<?php echo $row7["FatherPhone"]; ?>">
                                            <div class="clearfix"></div>
                                        </div>
                                        
                                         <div class="form-group col-md-4">
                                            <label class="form-label">Designation</label>
                                            <input type="text" name="Designation" class="form-control"
                                                placeholder="" value="<?php echo $row7["Designation"]; ?>">
                                            <div class="clearfix"></div>
                                        </div>-->
                                        
                                        <div class="form-group col-md-4">
                                            <label class="form-label">Date Of Birth</label>
                                            <input type="date" name="Dob" class="form-control"
                                                placeholder="" value="<?php echo $row7["Dob"]; ?>">
                                            <div class="clearfix"></div>
                                        </div>
                                        
                                        <div class="form-group col-md-4">
                                            <label class="form-label">Aadhar Card No</label>
                                            <input type="text" name="AadharNo" class="form-control"
                                                placeholder="" value="<?php echo $row7["AadharNo"]; ?>">
                                            <div class="clearfix"></div>
                                        </div>
                                        
                                       
                                        <div class="form-group col-md-12">
                                            <label class="form-label">Email Id </label>
                                            <input type="email" name="EmailId" id="EmailId" class="form-control"
                                                placeholder="Email Id" value="<?php echo $row7["EmailId"]; ?>"
                                                autocomplete="off">
                                            <div class="clearfix"></div>
                                        </div>
                                        
                                        <!-- <div class="form-group col-md-4">
                                            <label class="form-label">Company Email Id </label>
                                            <input type="email" name="EmailId2" id="EmailId2" class="form-control"
                                                placeholder="Email Id" value="<?php echo $row7["EmailId2"]; ?>"
                                                autocomplete="off">
                                            <div class="clearfix"></div>
                                        </div>
 -->
                                        <div class="form-group col-lg-12">
<label class="form-label">Details </label>
<textarea name="Details" class="form-control" id="editor1" placeholder="Details"><?php echo $row7["Details"]; ?></textarea>
<div class="clearfix"></div>
</div>


                                        <div class="form-group col-md-12">
                                            <label class="form-label">Photo <span
                                                    class="text-danger">*</span></label>
                                            <label class="custom-file">
                                                <input type="file" class="custom-file-input" name="Photo"
                                                    style="opacity: 1;">
                                                <input type="hidden" name="OldPhoto"
                                                    value="<?php echo $row7['Photo'];?>" id="OldPhoto">
                                                <span class="custom-file-label"></span>
                                            </label>
                                            <?php if($row7['Photo']=='') {} else{?>
                                            <span id="show_photo">
                                                <div class="ui-feed-icon-container float-left pt-2 mr-3 mb-3"><a
                                                        href="javascript:void(0)"
                                                        class="ui-icon ui-feed-icon ion ion-md-close bg-secondary text-white"
                                                        id="delete_photo"></a><img
                                                        src="../uploads/<?php echo $row7['Photo'];?>" alt=""
                                                        class="img-fluid ticket-file-img"
                                                        style="width: 64px;height: 64px;"></div>
                                            </span>
                                            <?php } ?>
                                        </div>


                                     <div class="form-group col-md-12">
 <button type="submit" class="btn btn-default btn-lg shadow-sm w-100" id="submit" style="background-color: var(--finwallapp-theme-color);color: var(--finwallapp-theme-text);font-size: 16px;text-transform: capitalize;border-radius: calc(var(--finwallapp-rounded) - 5px);position: relative;">Save</button>
</div>
                                       

                                       
   

</div>

                                   
                                       
<!-- <input type="hidden" name="Roll" id="Roll" value="9"> -->
                                    
                                    <!-- </fieldset>


<fieldset>
 <legend>Bank Account Detail</legend>
<div class="form-row">               
                                    
                                       <div class="form-group col-md-6">
<label class="form-label">Bank Holder Name </label>
<input type="text" name="AccountName" id="AccountName" class="form-control" placeholder="" value="<?php echo $row7["AccountName"]; ?>">
<div class="clearfix"></div>
</div>

<div class="form-group col-md-6">
<label class="form-label">Bank Name </label>
<input type="text" name="BankName" id="BankName" class="form-control" placeholder="" value="<?php echo $row7["BankName"]; ?>">
<div class="clearfix"></div>
</div>

<div class="form-group col-md-4">
<label class="form-label">Account No </label>
<input type="text" name="AccountNo" id="AccountNo" class="form-control" placeholder="" value="<?php echo $row7["AccountNo"]; ?>">
<div class="clearfix"></div>
</div>

<div class="form-group col-md-4">
<label class="form-label">Branch </label>
<input type="text" name="Branch" id="Branch" class="form-control" placeholder="" value="<?php echo $row7["Branch"]; ?>">
<div class="clearfix"></div>
</div>

<div class="form-group col-md-4">
<label class="form-label">IFSC Code </label>
<input type="text" name="IfscCode" id="IfscCode" class="form-control" placeholder="" value="<?php echo $row7["IfscCode"]; ?>">
<div class="clearfix"></div>
</div>

<div class="form-group col-md-6">
<label class="form-label">UPI ID </label>
<input type="text" name="UpiNo" id="UpiNo" class="form-control" placeholder="" value="<?php echo $row7["UpiNo"]; ?>">
<div class="clearfix"></div>
</div>

 


                                    </div> 
                                     </fieldset> -->
                                     <br><br>
                                    <!-- <button id="growl-default" class="btn btn-default">Default</button> -->
                                   
                                </form>
                            </div>
                        </div>






                    </div>

</div>
       
        </div>
     
    </main>
    <!-- Page ends-->

   <?php include 'footer.php' ?>


    <!-- Required jquery and libraries -->
    <script src="assets/js/jquery-3.3.1.min.js"></script>
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/vendor/bootstrap-5/js/bootstrap.bundle.min.js"></script>

    <!-- Customized jquery file  -->
    <script src="assets/js/main.js"></script>
    <script src="assets/js/color-scheme.js"></script>

    <!-- PWA app service registration and works -->
    <script src="assets/js/pwa-services.js"></script>

    <!-- Chart js script -->
    <script src="assets/vendor/chart-js-3.3.1/chart.min.js"></script>

    <!-- Progress circle js script -->
    <script src="assets/vendor/progressbar-js/progressbar.min.js"></script>

    <!-- swiper js script -->
    <script src="assets/vendor/swiperjs-6.6.2/swiper-bundle.min.js"></script>

    <!-- page level custom script -->
    <script src="assets/js/app.js"></script>
    <?php include 'admin-js.php';?>
 
 <script type="text/javascript">
  function isNumberKey(evt){ 
    var charCode = (evt.which) ? evt.which : evt.keyCode
        if (charCode != 46 && charCode > 31 && (charCode < 48 || charCode > 57))
        return false;
    return true;
}
function myFunction2() {

  var x = document.getElementById("Password");
  if (x.type === "password") {
    x.type = "text";
      $('.show2').html('<i class="fa fa-eye-slash" aria-hidden="true"></i>');
  } else {
    x.type = "password";
      $('.show2').html('<i class="fa fa-eye" aria-hidden="true"></i>');
  }
}
  function error_toast(){
    var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
   $.growl.error({
      title:    'Error',
      message:  'Email Id / Phone No Already Exists',
      location: isRtl ? 'tl' : 'tr'
    });
  }
    function success_toast(){
    var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
   $.growl.success({
      title:    'Success',
      message:  'Saved Successfully...',
      location: isRtl ? 'tl' : 'tr'
    });
  }

  function getBatch(val){
    var action = "getBatch";
    $.ajax({
    url:"ajax_files/ajax_dropdown.php",
    method:"POST",
    data : {action:action,id:val},
    success:function(data)
    {
      $('#BatchId').html(data);
    }
    });
  }
  
    function showProdImages(pid){
  var action = "showProdImages";
    $.ajax({
    url:"ajax_files/ajax_employees.php",
    method:"POST",
    data : {action:action,id:pid},
    success:function(data)
    {
      $('#show_photo3').html(data);
    }
    });
}

function delete_photo2(id,pid){
  if(confirm("Are you sure you want to delete Photo?"))  
           {  
             var action = "deletePhoto3";
            
             var Photo = $('#OldMulImage'+id).val();
             $.ajax({
    url:"ajax_files/ajax_employees.php",
    method:"POST",
    data : {action:action,id:id,pid:pid,Photo:Photo},
    success:function(data)
    {
      
      $('#OldMulImage'+id).val('');
      showProdImages(pid);
      var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
   $.growl.success({
      title:    'Success',
      message:  data,
      location: isRtl ? 'tl' : 'tr'
    });

    }
    });
           }
}
   $(document).ready(function(){
   

$(document).on("click", "#delete_photo", function(event){
event.preventDefault();  
if(confirm("Are you sure you want to delete Profile Photo?"))  
           {  
             var action = "deletePhoto";
             var id = $('#userid').val();
             var Photo = $('#OldPhoto').val();
             $.ajax({
    url:"ajax_files/ajax_employees.php",
    method:"POST",
    data : {action:action,id:id,Photo:Photo},
    success:function(data)
    {

      $('#show_photo').hide();
      var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
   $.growl.success({
      title:    'Success',
      message:  data,
      location: isRtl ? 'tl' : 'tr'
    });

    }
    });
           }

   });

$(document).on("click", "#delete_photo2", function(event){
event.preventDefault();  
if(confirm("Are you sure you want to delete Document?"))  
           {  
             var action = "deleteDoc";
             var id = $('#userid').val();
             var Photo = $('#OldFile').val();
             $.ajax({
    url:"ajax_files/ajax_employees.php",
    method:"POST",
    data : {action:action,id:id,Photo:Photo},
    success:function(data)
    {

      $('#show_photo2').hide();
      var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
   $.growl.success({
      title:    'Success',
      message:  data,
      location: isRtl ? 'tl' : 'tr'
    });

    }
    });
           }

   });

$(document).on("click", "#delete_photo4", function(event){
event.preventDefault();  
if(confirm("Are you sure you want to delete Profile Cover Photo?"))  
           {  
             var action = "deletePhoto4";
             var id = $('#userid').val();
             var Photo = $('#OldPhoto3').val();
             $.ajax({
    url:"ajax_files/ajax_employees.php",
    method:"POST",
    data : {action:action,id:id,Photo:Photo},
    success:function(data)
    {

      $('#show_photo4').hide();
      var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
   $.growl.success({
      title:    'Success',
      message:  data,
      location: isRtl ? 'tl' : 'tr'
    });

    }
    });
           }

   });
   $(document).on("change", "#CountryId", function(event){
  var val = this.value;
   var action = "getState";
    $.ajax({
    url:"ajax_files/ajax_jobs.php",
    method:"POST",
    data : {action:action,id:val},
    success:function(data)
    {
      $('#StateId').html(data);
    }
    });

 });

         $(document).on("change", "#StateId", function(event){
  var val = this.value;
   var action = "getCity";
    $.ajax({
    url:"ajax_files/ajax_jobs.php",
    method:"POST",
    data : {action:action,id:val},
    success:function(data)
    {
      $('#CityId').html(data);
    }
    });
 });

      

         /*$(document).on("change", "#CatId", function(event){
  var val = this.value;
   var action = "getSkills";
    $.ajax({
    url:"ajax_files/ajax_jobs.php",
    method:"POST",
    data : {action:action,id:val}, 
    success:function(data)
    {
      $('#SkillId').html(data);
    }
    });

 });*/


             var i=1;  
          $('#add_more').click(function(){  
           i++;  
           var html = '';
           html+='<div class="form-row" id="row'+i+'">'; 
           html+='<div class="form-group col-md-4">'; 
           html+='<label class="form-label">Title </label>'; 
           html+='<input type="text" name="WeTitle[]" class="form-control" placeholder="e.g. Senior UI/UX Designer" value="" autocomplete="off">'; 
          html+='<div class="clearfix"></div><br>';
html+='<label class="form-label">Company </label>'; 
html+='<input type="text" name="WeCompany[]" class="form-control" placeholder="e.g. TCS" value="" autocomplete="off" >'; 
html+='<div class="clearfix"></div>'; 
          html+='</div>'; 
           html+='<div class="form-group col-md-1">'; 
          html+='<label class="form-label">Year From</label>'; 
          html+='<select class="form-control" name="WeYear[]">'; 
          html+='<option value="2022">2022</option><option value="2021">2021</option><option value="2020">2020</option><option value="2019">2019</option> <option value="2018">2018</option><option value="2017">2017</option><option value="2016">2016</option> <option value="2015">2015</option> <option value="2014">2014</option> <option value="2013">2013</option><option value="2012">2012</option><option value="2011">2011</option><option value="2010">2010</option><option value="2009">2009</option><option value="2008">2008</option><option value="2007">2007</option><option value="2006">2006</option><option value="2005">2005</option><option value="2004">2004</option><option value="2003">2003</option><option value="2002">2002</option> <option value="2001">2001</option> <option value="2000">2000</option><option value="1999">1999</option>  <option value="1998">1998</option>   <option value="1997">1997</option>   <option value="1996">1996</option>  <option value="1995">1995</option>  <option value="1994">1994</option> <option value="1993">1993</option>  <option value="1992">1992</option>  <option value="1991">1991</option> <option value="1990">1990</option>'; 
            html+='</select>'; 
          html+='<div class="clearfix"></div>'; 
          html+='</div>'; 
          html+='<div class="form-group col-md-1">'; 
          html+='<label class="form-label">&nbsp;To </label>'; 
          html+='<select class="form-control" name="WeYear2[]">'; 
          html+='<option value="Till Date" >Till Date</option><option value="2022">2022</option><option value="2021">2021</option><option value="2020">2020</option><option value="2019">2019</option> <option value="2018">2018</option><option value="2017">2017</option><option value="2016">2016</option> <option value="2015">2015</option> <option value="2014">2014</option> <option value="2013">2013</option><option value="2012">2012</option><option value="2011">2011</option><option value="2010">2010</option><option value="2009">2009</option><option value="2008">2008</option><option value="2007">2007</option><option value="2006">2006</option><option value="2005">2005</option><option value="2004">2004</option><option value="2003">2003</option><option value="2002">2002</option> <option value="2001">2001</option> <option value="2000">2000</option><option value="1999">1999</option>  <option value="1998">1998</option>   <option value="1997">1997</option>   <option value="1996">1996</option>  <option value="1995">1995</option>  <option value="1994">1994</option> <option value="1993">1993</option>  <option value="1992">1992</option>  <option value="1991">1991</option> <option value="1990">1990</option>'; 
            html+='</select>'; 
          html+='<div class="clearfix"></div>'; 
          html+='</div>'; 
          html+='<div class="form-group col-md-6">'; 
          html+='<label class="form-label">Details </label>'; 
          html+='<div class="input-group">'; 
          html+='<textarea name="WeDetails[]" class="form-control" placeholder="e.g. In publishing and graphic design," autocomplete="off" style="height: 108px;"></textarea>'; 
          html+='<span class="input-group-append">'; 
              html+='<button class="btn btn-danger btn_remove" type="button" id="'+i+'"><i class="fa fa-times"></i></button>'; 
            html+='</span>'; 
          html+='</div>'; 
          html+='<div class="clearfix"></div>'; 
          html+='</div>';
           html+='</div>';
           $('#dynamic_field').append(html);
        });  

      $(document).on('click', '.btn_remove', function(){  
           var button_id = $(this).attr("id");  
           if(confirm("Are you sure you want to delete?"))  
           { 
           $('#row'+button_id+'').remove();  
           }
      }); 


      var i2=1;  
          $('#add_more2').click(function(){  
           i2++;  
           var html = '';
           html+='<div class="form-row" id="row2'+i2+'">'; 
           html+='<div class="form-group col-md-4">'; 
           html+='<label class="form-label">Title </label>'; 
           html+='<input type="text" name="EtTitle[]" class="form-control" placeholder="e.g. Architecure" value="" autocomplete="off">'; 
          html+='<div class="clearfix"></div>'; 
           html+='<label class="form-label" style="padding-top: 7px;">Degree </label>'; 
 html+='<input type="text" name="EtDegree[]" class="form-control" placeholder="e.g. B.Tech" value="" autocomplete="off" >'; 
 html+='<div class="clearfix"></div>'; 
 html+='<label class="form-label" style="padding-top: 7px;">School/College Name </label>'; 
 html+='<input type="text" name="EtCollege[]" class="form-control" placeholder="e.g. YCCE" value="" autocomplete="off" >'; 
 html+='<div class="clearfix"></div>'; 
          html+='</div>'; 
          html+='<div class="form-group col-md-1">'; 
          html+='<label class="form-label">Year </label>'; 
          html+='<select class="form-control" name="EtYear[]">'; 
          html+='<option value="2022">2022</option><option value="2021">2021</option><option value="2020">2020</option><option value="2019">2019</option> <option value="2018">2018</option><option value="2017">2017</option><option value="2016">2016</option> <option value="2015">2015</option> <option value="2014">2014</option> <option value="2013">2013</option><option value="2012">2012</option><option value="2011">2011</option><option value="2010">2010</option><option value="2009">2009</option><option value="2008">2008</option><option value="2007">2007</option><option value="2006">2006</option><option value="2005">2005</option><option value="2004">2004</option><option value="2003">2003</option><option value="2002">2002</option> <option value="2001">2001</option> <option value="2000">2000</option><option value="1999">1999</option>  <option value="1998">1998</option>   <option value="1997">1997</option>   <option value="1996">1996</option>  <option value="1995">1995</option>  <option value="1994">1994</option> <option value="1993">1993</option>  <option value="1992">1992</option>  <option value="1991">1991</option> <option value="1990">1990</option>'; 
            html+='</select>'; 
          html+='<div class="clearfix"></div>'; 
          html+='</div>'; 
          html+='<div class="form-group col-md-1">'; 
          html+='<label class="form-label">&nbsp; </label>'; 
          html+='<select class="form-control" name="EtYear2[]">'; 
          html+='<option value="Till Date" >Till Date</option><option value="2022">2022</option><option value="2021">2021</option><option value="2020">2020</option><option value="2019">2019</option> <option value="2018">2018</option><option value="2017">2017</option><option value="2016">2016</option> <option value="2015">2015</option> <option value="2014">2014</option> <option value="2013">2013</option><option value="2012">2012</option><option value="2011">2011</option><option value="2010">2010</option><option value="2009">2009</option><option value="2008">2008</option><option value="2007">2007</option><option value="2006">2006</option><option value="2005">2005</option><option value="2004">2004</option><option value="2003">2003</option><option value="2002">2002</option> <option value="2001">2001</option> <option value="2000">2000</option><option value="1999">1999</option>  <option value="1998">1998</option>   <option value="1997">1997</option>   <option value="1996">1996</option>  <option value="1995">1995</option>  <option value="1994">1994</option> <option value="1993">1993</option>  <option value="1992">1992</option>  <option value="1991">1991</option> <option value="1990">1990</option>'; 
            html+='</select>'; 
          html+='<div class="clearfix"></div>'; 
          html+='</div>'; 
          html+='<div class="form-group col-md-6">'; 
          html+='<label class="form-label">Details </label>'; 
          html+='<div class="input-group">'; 
          html+='<textarea name="EtDetails[]" class="form-control" placeholder="e.g. In publishing and graphic design," autocomplete="off" style="height: 108px;"></textarea>'; 
          html+='<span class="input-group-append">'; 
              html+='<button class="btn btn-danger btn_remove2" type="button" id="'+i2+'"><i class="fa fa-times"></i></button>'; 
            html+='</span>'; 
          html+='</div>'; 
          html+='<div class="clearfix"></div>'; 
          html+='</div>';
           html+='</div>';
           $('#dynamic_field2').append(html);
        });  

      $(document).on('click', '.btn_remove2', function(){  
           var button_id = $(this).attr("id");  
           if(confirm("Are you sure you want to delete?"))  
           { 
           $('#row2'+button_id+'').remove();  
           }
      }); 


 var i3=1;  
          $('#add_more3').click(function(){  
           i3++;  
           var html = '';
           html+='<div class="form-row" id="row3'+i3+'">'; 
           html+='<div class="form-group col-md-4">'; 
           html+='<label class="form-label">Title </label>'; 
           html+='<input type="text" name="CtTitle[]" class="form-control" placeholder="e.g. Architecure" value="" autocomplete="off">'; 
          html+='<div class="clearfix"></div><br>'; 
          html+='<label class="form-label">Institute Name </label>'; 
          html+='<input type="text" name="CtCollege[]" class="form-control" placeholder="e.g. Pragmatic" value="" autocomplete="off" >'; 
          html+='<div class="clearfix"></div>'; 
          html+='</div>'; 
          html+='<div class="form-group col-md-1">'; 
          html+='<label class="form-label">Year </label>'; 
          html+='<select class="form-control" name="CtYear[]">'; 
          html+='<option value="2022">2022</option><option value="2021">2021</option><option value="2020">2020</option><option value="2019">2019</option> <option value="2018">2018</option><option value="2017">2017</option><option value="2016">2016</option> <option value="2015">2015</option> <option value="2014">2014</option> <option value="2013">2013</option><option value="2012">2012</option><option value="2011">2011</option><option value="2010">2010</option><option value="2009">2009</option><option value="2008">2008</option><option value="2007">2007</option><option value="2006">2006</option><option value="2005">2005</option><option value="2004">2004</option><option value="2003">2003</option><option value="2002">2002</option> <option value="2001">2001</option> <option value="2000">2000</option><option value="1999">1999</option>  <option value="1998">1998</option>   <option value="1997">1997</option>   <option value="1996">1996</option>  <option value="1995">1995</option>  <option value="1994">1994</option> <option value="1993">1993</option>  <option value="1992">1992</option>  <option value="1991">1991</option> <option value="1990">1990</option>'; 
            html+='</select>'; 
          html+='<div class="clearfix"></div>'; 
          html+='</div>'; 
          html+='<div class="form-group col-md-1">'; 
          html+='<label class="form-label">&nbsp; </label>'; 
          html+='<select class="form-control" name="CtYear2[]">'; 
          html+='<option value="Till Date" >Till Date</option><option value="2022">2022</option><option value="2021">2021</option><option value="2020">2020</option><option value="2019">2019</option> <option value="2018">2018</option><option value="2017">2017</option><option value="2016">2016</option> <option value="2015">2015</option> <option value="2014">2014</option> <option value="2013">2013</option><option value="2012">2012</option><option value="2011">2011</option><option value="2010">2010</option><option value="2009">2009</option><option value="2008">2008</option><option value="2007">2007</option><option value="2006">2006</option><option value="2005">2005</option><option value="2004">2004</option><option value="2003">2003</option><option value="2002">2002</option> <option value="2001">2001</option> <option value="2000">2000</option><option value="1999">1999</option>  <option value="1998">1998</option>   <option value="1997">1997</option>   <option value="1996">1996</option>  <option value="1995">1995</option>  <option value="1994">1994</option> <option value="1993">1993</option>  <option value="1992">1992</option>  <option value="1991">1991</option> <option value="1990">1990</option>'; 
            html+='</select>'; 
          html+='<div class="clearfix"></div>'; 
          html+='</div>'; 
          html+='<div class="form-group col-md-6">'; 
          html+='<label class="form-label">Details </label>'; 
          html+='<div class="input-group">'; 
          html+='<textarea name="CtDetails[]" class="form-control" placeholder="e.g. In publishing and graphic design," autocomplete="off" style="height: 108px;"></textarea>'; 
          html+='<span class="input-group-append">'; 
              html+='<button class="btn btn-danger btn_remove3" type="button" id="'+i3+'"><i class="fa fa-times"></i></button>'; 
            html+='</span>'; 
          html+='</div>'; 
          html+='<div class="clearfix"></div>'; 
          html+='</div>';
           html+='</div>';
           $('#dynamic_field3').append(html);
        });  

      $(document).on('click', '.btn_remove3', function(){  
           var button_id = $(this).attr("id");  
           if(confirm("Are you sure you want to delete?"))  
           { 
           $('#row3'+button_id+'').remove();  
           }
      }); 

});
</script>
</body>

</html>