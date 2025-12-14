<!DOCTYPE html>
<html>
@include('admin.includes.head')
<style>
    fieldset 
    {
        border: 1px solid #ddd !important;
        margin: 0;
        xmin-width: 0;
        padding: 10px;       
        position: relative;
        border-radius:4px;
        background-color:#f5f5f5;
        padding-left:10px!important;
        margin-bottom: 10px
    }   
    
    legend
    {
        font-size:14px;
        font-weight:bold;
        margin-bottom: 0px; 
        width: 35%; 
        border: 1px solid #ddd;
        border-radius: 4px; 
        padding: 5px 5px 5px 10px; 
        background-color: #ffffff;
    }

    .form-group{
      margin:0 !important;
    }


  input[type=file] {
    position: relative !important;
    font-size: 12px !important; 
    opacity: 1 !important; 
    }
</style>

<body class="hold-transition register-page">
<div class="">
  <!-- Content Wrapper. Contains page content -->
  <div class="">
    <!-- Main content -->
    <section class="content">
  
      <!-- SELECT2 EXAMPLE -->
      <div class="box">
        <div class="text-center col-md-12 col-sm-8">
        <div class="header">
                        <div class="">
                            <div class="row">
                                <div class="col-md-2 col-sm-2">
                                    <img src="{{url('public/images/ico.png')}}" alt="Image" width="100px" style="padding-top: 15px" />
                            </div>
                            <div class="title-name col-md-8 col-sm-8">
                              <h4 class="text-center">INSTITUTE OF COMMUNITY OPHTHALMOLOGY,<br>
                                        CHITTAGONG EYE INFIRMARY AND TRAINING COMPLEX CAMPUS<br>
                                        PAHARTALI, CHITTAGONG – 4202</h4>     
                              
                            </div>
                                <div class="col-md-2 col-sm-2">
                                    <img src="{{url('public/images/Logo-CMU.png')}}" alt="Image" width="100px" />
                                </div>
                            </div>
                          </div>
                    </div>   
        
        </div>
        <!-- /.box-header -->
        <div class="box-body">
          <div class="row">
              <div class="register-box-body">
                  <form action="">
                  <div class="form-row">
                      <fieldset class="col-md-12">     
                          <legend>General Imformation</legend>  

                      <div class="col-md-6">
                        <label for="fullname">Applicants Full Name</label>
                        <input type="text" name="fullname" class="form-control" id="inputEmail4" placeholder="Full Name">
                      </div>                

                      <div class="col-md-6">
                        <label for="fullname">Email Address</label>
                        <input type="email" name="email" class="form-control" id="inputEmail4" placeholder="john@gmail.com">
                      </div>                        

                      <div class="form-group col-md-6">
                        <label for="fathername">Father's Name</label>
                        <input type="text" name="fathername" class="form-control" id="inputEmail4" placeholder="Father's Name">
                      </div>
                      <div class="form-group col-md-6">
                        <label for="mothername">Mother's Name</label>
                        <input type="text" name="mothername" class="form-control" id="inputEmail4" placeholder="Mother's Name">
                      </div>

                      <div class="form-group col-md-4">
                        <label for="inputGender">Gender</label>
                        <select id="inputState" class="form-control">
                          <option value="Female" selected>Female</option>
                          <option value="Male">Male</option>
                        </select>
                      </div>
                      <div class="form-group col-md-4">
                        <label for="inputState">Blood Group</label>
                        <select id="inputState" class="form-control">
                          <option value="A+" selected>A+</option>
                          <option value="A-">A-</option>
                          <option value="B+">B+</option>
                          <option value="B-">B-</option>
                          <option value="O+">O+</option>
                          <option value="O-">O-</option>
                          <option value="AB+">AB+</option>
                          <option value="AB-">AB-</option>
                        </select>
                      </div>
                      <div class="form-group col-md-4">
                        <label class="control-label" for="date">Date of Birth</label>
                        <input class="form-control" id="dob" name="dob" placeholder="DD/MM/YYY" type="text"/>
                      </div>

                      <div class="form-group col-md-6">
                      <label for="inputEmail4">Mobile No</label>
                      <input type="text" name="mobile" class="form-control" id="inputEmail4" placeholder="Mobile No">
                      </div>

                      <div class="form-group col-md-6">
                        <label for="inputGender">Marital Status</label>
                        <select id="inputState" class="form-control">
                          <option value="Married" selected>Married</option>
                          <option value="Unmarried">Unmarried</option>
                        </select>
                      </div>

                      <div class="form-group col-md-6">
                        <label for="inputEmail4">Place of Birth</label>
                        <input type="text" class="form-control" id="inputEmail4" placeholder="Birth Place">
                      </div>
                      <div class="form-group col-md-6">
                        <label for="inputGender">Religion</label>
                        <select id="inputState" class="form-control">
                          <option value="Muslim" selected>Muslim</option>
                          <option value="Hindu">Hindu</option>
                          <option value="Christian">Christian</option>
                          <option value="Other">Other</option>
                        </select>
                      </div>
                    </fieldset>   
                  </div>              


                  <div class="form-row">
                      <fieldset class="col-md-12">     
                          <legend>Address</legend>
                        <div class="form-group col-md-12">
                          <label for="inputAddress">PresentAddress</label>
                          <input type="text" name="pre-address" class="form-control" id="inputAddress" placeholder="1234 Main St">
                        </div>
                        <div class="form-group col-md-12">
                          <label for="inputAddress2">Permanent Address </label>
                          <input type="text" name="per-address" class="form-control" id="inputAddress2" placeholder="Apartment, studio, or floor">
                        </div>
                      </fieldset>  
                  </div>


                  <div class="form-row">
                      <fieldset class="col-md-12">     
                          <legend>Education Information</legend> 
                      <div class="form-group col-md-4">
                        <label for="inputGender">Name of Course</label>
                        <select id="inputState" class="form-control">
                          <option value="S.S.C" selected>S.S.C</option>
                          <option value="O Level">O Level</option>
                        </select>
                      </div>

                      <div class="form-group col-md-4">
                        <label for="inputEmail4">Name of Institution</label>
                        <input type="text" name="institute" class="form-control" id="inputEmail4" placeholder="ABC Institution">
                      </div>

                      <div class="form-group col-md-4">
                        <label for="inputGender">Education Board</label>
                        <select id="inputState" class="form-control">
                          <option value="Chittagong" selected>Chittagong</option>
                          <option value="Dhaka">Dhaka</option>
                          <option value="Khulna">Khulna</option>
                          <option value="Rajshahi">Rajshahi</option>
                          <option value="Barisal">Barisal</option>
                          <option value="Cumilla">Cumilla</option>
                          <option value="Other">Other</option>
                        </select>
                      </div>



                      <div class="form-group col-md-3">
                        <label for="inputEmail4">Roll</label>
                        <input type="text" name="roll" class="form-control" id="inputEmail4" placeholder="012565">
                      </div>

                      <div class="form-group col-md-3">
                        <label for="inputEmail4">Reg. No</label>
                        <input type="text" name="reg" class="form-control" id="inputEmail4" placeholder="0123598">
                      </div>               

                      <div class="form-group col-md-3">
                        <label for="inputEmail4">Year</label>                          
                        <input type="number" name="year"  class="form-control" min="1900" max="2099" step="1" value="2016" />
                      </div>               

                      <div class="form-group col-md-3">
                        <label for="inputEmail4">Total GPA</label>
                        <input type="text" name="gpa" class="form-control" id="inputEmail4" placeholder="4.50">
                      </div>


                      <div class="form-group col-md-4">
                        <label for="inputGender">Name of Course</label>
                        <select id="inputState" class="form-control">
                          <option value="H.S.C" selected>H.S.C</option>
                          <option value="A Level">A Level</option>
                        </select>
                      </div>

                      <div class="form-group col-md-4">
                        <label for="inputEmail4">Name of Institution</label>
                        <input type="text" name="institute2" class="form-control" id="inputEmail4" placeholder="ABC Institution">
                      </div>

                      <div class="form-group col-md-4">
                        <label for="inputGender">Education Board</label>
                        <select id="inputState" class="form-control">
                          <option value="Chittagong" selected>Chittagong</option>
                          <option value="Dhaka">Dhaka</option>
                          <option value="Khulna">Khulna</option>
                          <option value="Rajshahi">Rajshahi</option>
                          <option value="Barisal">Barisal</option>
                          <option value="Cumilla">Cumilla</option>
                          <option value="Other">Other</option>
                        </select>
                      </div>


                      <div class="form-group col-md-3">
                        <label for="inputEmail4">Roll</label>
                        <input type="text" name="roll2" class="form-control" id="inputEmail4" placeholder="012565">
                      </div>

                      <div class="form-group col-md-3">
                        <label for="inputEmail4">Reg. No</label>
                        <input type="text" name="reg2" class="form-control" id="inputEmail4" placeholder="0123598">
                      </div>               

                      <div class="form-group col-md-3">
                        <label for="inputEmail4">Year</label>
                        <input type="number" name="year2"  class="form-control" min="1900" max="2099" step="1" value="2016" />
                      </div>               

                      <div class="form-group col-md-3">
                        <label for="inputEmail4">Total GPA</label>
                        <input type="text" name="gpa2" class="form-control" id="inputEmail4" placeholder="4.50">
                      </div>

                        <div class="form-group col-md-6">
                          <label for="inputAddress">Version</label>
                          <label class="radio-inline"><input type="radio" name="version" value="english" checked>English Version</label>
                          <label class="radio-inline"><input type="radio" name="version" value="bengali">Bengali Version</label>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="inputAddress">Quota</label>
                          <label class="radio-inline"><input type="radio" name="quota" value="applied" checked>Applied</label>
                          <label class="radio-inline"><input type="radio" name="quota" value="n/a">N/A</label>
                        </div>
                      </fieldset>  
                  </div>

                  <div class="form-row">
                      <fieldset class="col-md-12">     
                          <legend>Gurdian Information</legend>
                      <div class="form-group col-md-4">
                        <label for="fathername">Gurdian Name</label>
                        <input type="text" name="gurdianname" class="form-control" id="inputEmail4" placeholder="Gurdian Name">
                      </div>
                      <div class="form-group col-md-4">
                        <label for="mothername">Relation</label>
                        <input type="text" name="relation" class="form-control" id="inputEmail4" placeholder="Relation with Applicant">
                      </div>                
                      <div class="form-group col-md-4">
                        <label for="mothername">Phone No</label>
                        <input type="text" name="gurdianphone" class="form-control" id="inputEmail4" placeholder="Gurdian Phone No">
                      </div>


                        <div class="form-group col-md-12">
                          <label for="inputAddress">Present Address</label>
                          <input type="text" name="gur-preaddress" class="form-control" id="inputAddress" placeholder="1234 Main St">
                        </div>
                        <div class="form-group col-md-12">
                          <label for="inputAddress2">Permanent Address </label>
                          <input type="text" name="gur-peraddress" class="form-control" id="inputAddress2" placeholder="Apartment, studio, or floor">
                        </div>
                      </fieldset>  
                  </div><br>
                  
                  <fieldset class="col-md-12">
                      <legend>File Upload</legend>
                  <div class="form-row">
                      <div class="form-group col-md-6">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text" id="inputGroupFileAddon01">Applicant Signature</span>
                            </div>
                            <div class="custom-file">
                              <input type="file" class="custom-file-input" id="inputGroupFile01"
                                aria-describedby="inputGroupFileAddon01">
                            </div>
                          </div>
                      </div>                

                      <div class="form-group col-md-6">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text" id="inputGroupFileAddon01">Bank Deposit Slip</span>
                            </div>
                            <div class="custom-file">
                              <input type="file" class="custom-file-input" id="inputGroupFile01"
                                aria-describedby="inputGroupFileAddon01">
                            </div>
                          </div>
                      </div>
                  </div>            

                  <div class="form-row">
                      <div class="form-group col-md-4">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text" id="inputGroupFileAddon01">S.S.C</span>
                            </div>
                            <div class="custom-file">
                              <input type="file" class="custom-file-input" id="inputGroupFile01"
                                aria-describedby="inputGroupFileAddon01" required>
                            </div>
                          </div>
                      </div>                

                      <div class="form-group col-md-4">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text" id="inputGroupFileAddon01">H.S.C</span>
                            </div>
                            <div class="custom-file">
                              <input type="file" class="custom-file-input" id="inputGroupFile01"
                                aria-describedby="inputGroupFileAddon01">
                            </div>
                          </div>
                      </div>                

                      <div class="col-md-4">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text" id="inputGroupFileAddon01">Others</span>
                            </div>
                            <div class="custom-file">
                              <input type="file" class="custom-file-input" id="inputGroupFile01"
                                aria-describedby="inputGroupFileAddon01">
                            </div>
                          </div>
                      </div>

                  </div>
                  </fieldset>    
                    <button type="submit" class="btn btn-primary text-center">Sign up</button>
                  </form>
                  <!-- Default form register -->
                  <br>
              </div>
                  <!-- /.form-box -->
              <!-- col-sm-8 -->  
          </div>
          <!-- /.row -->
        </div>
        <!-- /.box-body -->
      </div>
      <!-- /.box -->  
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

</div>
<!-- ./wrapper -->

<!-- jQuery 3 -->
<script src="{{ asset("/public/bower_components/jquery/dist/jquery.min.js") }}"></script>
<!-- jQuery 3 -->
<script src="{{ asset("/public/bower_components/jquery/dist/jquery.min.js") }}"></script>
<!-- Bootstrap 3.3.7 -->
<script src="{{ asset("/public/bower_components/bootstrap/dist/js/bootstrap.min.js") }}"></script>
<!-- DataTables -->
<script src="{{ asset("/public/bower_components/datatables.net/js/jquery.dataTables.min.js") }}"></script>
<script src="{{ asset("/public/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js") }}"></script>
<!-- SlimScroll -->
<script src="{{ asset("/public/bower_components/jquery-slimscroll/jquery.slimscroll.min.js") }}"></script>
<!-- FastClick -->
<script src="{{ asset("/public/bower_components/fastclick/lib/fastclick.js") }}"></script>
<!-- AdminLTE App -->
<script src="{{ asset("/public/dist/js/adminlte.min.js") }}"></script>
<!-- AdminLTE for demo purposes -->
<script src="{{ asset("/public/dist/js/demo.js") }}"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.4.1/js/bootstrap-datepicker.min.js"></script>
<script>
  $('#dob').datepicker({
    format: 'dd/mm/yyyy'
 });
</script>
</body>
</html>
