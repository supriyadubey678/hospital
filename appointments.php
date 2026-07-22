<!DOCTYPE html>
<html>

<head>
  <!-- Basic -->
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <!-- Mobile Metas -->
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <!-- Site Metas -->
  <meta name="keywords" content="" />
  <meta name="description" content="" />
  <meta name="author" content="" />
  <link rel="shortcut icon" href="images/ekana.png" type="">

  <title> Orthoc </title>
	
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- bootstrap core css -->
  <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />

  <!-- fonts style -->
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;900&display=swap" rel="stylesheet">

  <!--owl slider stylesheet -->
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />

  <!-- font awesome style -->
  <link href="css/font-awesome.min.css" rel="stylesheet" />

  <!-- Custom styles for this template -->
  <link href="css/style.css" rel="stylesheet" />
  <!-- responsive style -->
  <link href="css/responsive.css" rel="stylesheet" />

</head>

<body>

  <div class="hero_area">
   	  
	  <div class="hero_bg_box">
		
      <img src="images/Doctors.jpg" alt="" width="100%">
		
    </div>

		
   

    <?php include("include/header.php")?>
    <?php include("include/connect.php")?>
    <?php include("include/function.php")?>
	
<!--form-->
	
	<section class="contact-section">
        <div class="container ">
            <div class="row">
                <div class=" col-sm-8  m-auto">
                    <div class="contact-form">
                        <h2 style="color: navy;" class="text-center">BOOK THE APPOINTMENT</h2>
                        <form method="post">
                        
                            <div class="group-in">
                            <?php
                            $msg="";
if(isset($_POST["submit_appoint"])){
    
    $name = mysqli_real_escape_string($connect, test_input($_POST['name']));
    $age = mysqli_real_escape_string($connect, test_input($_POST['age']));
    $gender = mysqli_real_escape_string($connect, test_input($_POST['gender']));
    $mobile = mysqli_real_escape_string($connect, test_input($_POST['phone']));
    $email = mysqli_real_escape_string($connect, test_input($_POST['email']));
    $date = mysqli_real_escape_string($connect, test_input($_POST['ap_date']));
    $state = mysqli_real_escape_string($connect, test_input($_POST['state']));
    $city = mysqli_real_escape_string($connect, test_input($_POST['city']));
   
    
 if(!empty($name) && !empty($age) && !empty($gender)  && !empty($email) && !empty($date) && !empty($state) && !empty($city))
  {

    
    if(!$name = filter_var($name, FILTER_SANITIZE_STRING))
    {
      echo $_SESSION['error']="<b> Name not valid </b>";
      header("location:".$baseurl. "appointment?id=".$redirect_appointment);
    }
    if(!$age = filter_var($age, FILTER_SANITIZE_NUMBER_INT))
    {
      echo $_SESSION['error'] = '<b> Age is not valid </b>';
      header("location:".$baseurl. "appointment?id=".$redirect_appointment);
    } 
    if(!$gender = filter_var($gender, FILTER_SANITIZE_STRING))
    {
      echo $_SESSION['error'] = '<b> Gender is not valid </b>';
      header("location:".$baseurl. "appointment?id=".$redirect_appointment);
    } 
    if(!$mobile = filter_var($mobile, FILTER_SANITIZE_NUMBER_INT))
    {
      echo $_SESSION['error'] = '<b> Mobile Number is not valid </b>';
      header("location:".$baseurl. "appointment?id=".$redirect_appointment);
    } 
    if(!$email = filter_var($email, FILTER_SANITIZE_STRING))
    {
      echo $_SESSION['error'] = '<b> Email Address is not valid </b>';
      header("location:".$baseurl. "appointment?id=".$redirect_appointment);
    } 
    if(!$date = filter_var($date, FILTER_SANITIZE_STRING))
    {
      echo $_SESSION['error'] = '<b> Apointment Date is not valid </b>';
      header("location:".$baseurl. "appointment?id=".$redirect_appointment);
    } 
    if(!$state = filter_var($state, FILTER_SANITIZE_STRING))
    {
      echo $_SESSION['error'] = '<b> State is not valid </b>';
      header("location:".$baseurl. "appointment?id=".$redirect_appointment);
    } 
    if(!$city = filter_var($city, FILTER_SANITIZE_STRING))
    {
      echo $_SESSION['error'] = '<b> City is not valid </b>';
      header("location:".$baseurl. "appointment?id=".$redirect_appointment);
    } 
         
      //generated value
      $ap_uniqueid=uniqid();
      date_default_timezone_set("Asia/Kolkata");
      $date= date("Y-m-d");    
      $query="INSERT INTO appointment(uniqueid,name,age,gender,mobile,email,ap_date,state,city,date,status) VALUES ('$ap_uniqueid','$name','$age','$gender','$mobile','$email','$date','state','$city','$date','0')";  
    $run=mysqli_query($connect ,$query); 

       if($run)
       {
          
          $msg= "<b> Apointment Added Success !! </b>";
          ?>
          <div class="alert alert-success" role="alert" id="alert">
                            <?php echo $msg;?>
                                  <button class="close bg-transparent p-0" data-dismiss="alert"><h3 class="text-success">X</h3></button>
                               
                            </div>
                            <?php
       }
       else
       {
          
          $msg="<b> Error ! Appointment Added Failed ! Try Again !! </b>";
          ?>
          <div class="alert alert-danger" role="alert" id="alert">
                            <?php echo $msg;?>
                                  <button class="close bg-transparent p-0" data-dismiss="alert"><h3 class="text-danger">X</h3></button>
                               
                            </div>
                            <?php
          
       } 
   
  }
  else
  {
   
     $msg="<b> Error ! All Field Required </b>"; 
     ?>
     <div class="alert alert-danger" role="alert" id="alert">
                       <?php echo $msg;?>
                             <button class="close bg-transparent p-0" data-dismiss="alert"><h3 class="text-danger">X</h3></button>
                          
                       </div>
                       <?php
     
  }

}
?>
                            
                            <div class="group-in">
                                <label style="color: navy;" for="name">Name</label>
                                <input type="text" id="name" placeholder="Enter full name" name="name" >
                            </div>
							<div class="row">
							<div class="group-in col-6 col-sm-6">
                                <label style="color: navy;" for="Age">Age</label>
                                <input type="number" id="age" placeholder="Enter your age" name="age" >
                            </div>
								
							<div class="group-in col-6 col-sm-6">
								<div class="group-in">
								
                                <label style="color: navy;" for="sel1" class="form-label">Gender</label>
		   
   					 <select style="padding: 12px;" class="form-select w-100" id="sel1" name="gender" >
		
      					<option class="text-hide" selected  value="">Choose Gender</option>
                <option value="1">Male</option>
      						<option value="0">Female</option>
		
      						
						 
    				</select>
                            </div>
                            </div>
								
								</div>
							
							<div class="group-in">
                                <label style="color: navy;" for="city">Phone Number</label>

                                <input type="number" id="number" name="phone" placeholder="Enter number" >
                            </div>
							
							<div class="group-in">
                                <label style="color: navy;" for="email">Email</label>
                                <input type="email" id="email" name="email" placeholder="Enter your email id" >
                            </div>
							
							<div class="group-in">
                                <label style="color: navy;" for="email">Choose Appointment Date</label>
                                <input type="date" id="appoint" name="ap_date" placeholder="choose appointment date">
                            </div>
							
							
							
							
							<div class="row">
							<div class="group-in col-6">
                                <label style="color: navy;" for="state">State</label>
                                <input type="text" id="appoint" name="state" placeholder="Enter Your State" >
   					 
                            </div>
							<div class="group-in col-6">
                                <label style="color: navy;" for="city">City</label>

                                <input type="text" id="city" name="city" placeholder="Enter your city" >
                            </div>
								</div>
							
							
                            
                            <!-- <div class="form-check mb-3">
      <label class="form-check-label">
        <input class="form-check-input" type="checkbox" name="remember"> I accept terms & conditions
      </label>
    </div> -->
                            <button style="background-color: navy;" type="submit" name="submit_appoint">Submit Now</button>
                        </form>
                    </div>
                </div>
                
            </div>
        </div>
    </section>
	
	<!--form-->
	 </div>
	


  <!-- department section -->

  <section class="department_section layout_padding">
    <div class="department_container">
      <div class="container ">
        <div class="heading_container heading_center">
          <h2>
            <a style="color: navy; text-decoration: none;" href="services.html">Our Best Facilities</a>
          </h2>
          
        </div>
        <div class="row">
          <div class="col-md-4">
            <div class="box">
              <div>
                <img class="w-25 h-25 mb-3" src="images/doctor logo.png" alt="">
              </div>
              <div class="detail-box">
                <h5>
                  The Best Doctors
                </h5>
                <p>
                Our doctors work closely with our medical staff, nurses, and other healthcare professionals to provide comprehensive care to each patient. They are committed to staying up-to-date with the latest advances in medicine and technology, and are always looking for ways to improve the quality of care they provide.
                </p>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="box">
              <div>
                <img class="w-25 h-25 mb-3" src="images/care-logo.png" alt="">
              </div>
              <div class="detail-box">
                <h5>
                 Care About All Patients
                </h5>
                <p>
                Our team of doctors includes experts in a wide range of fields, including cardiology, neurology, oncology, pediatrics, and more. Each doctor is dedicated to providing personalized care and treatment to our patients, with a focus on their individual needs and concerns.
                </p>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="box">
              <div>
                <img class="w-25 h-25 mb-3" src="images/treatment-logo.png" alt="">
              </div>
              <div class="detail-box">
                <h5>
                  Affordable Treatment
                </h5>
                <p>
                Our team of experienced and compassionate healthcare professionals provides a wide range of medical services at a cost that won't break the bank. We understand that medical expenses can be a burden, and we're committed to working with our patients to find solutions that work for them
                </p>
              </div>
            </div>
          </div>
          
        </div>
        
      </div>
    </div>
  </section>

  <!-- end department section -->


  <!-- client section -->

  <section class="client_section layout_padding-bottom">
    <div class="container">
      <div class="heading_container heading_center ">
        <h2>
         <a style="color: navy; text-decoration: none;" href="doctor.html ">Our Specialist Doctors</a>
        </h2>
      </div>
      <div id="carouselExample2Controls" class="carousel slide" data-ride="carousel">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <div class="row">


            <?php
         $doctor="SELECT * FROM doctor WHERE team_status=0 ORDER BY team_id DESC";
         $doctor_run=mysqli_query($connect,$doctor);
          $doctor_num=mysqli_num_rows($doctor_run);
          if($doctor_num > 0){
          while($doctor_row=mysqli_fetch_assoc($doctor_run))
          {
          

        ?>
          <div class="col-6 col-md-3 col-lg-3 mx-auto">
                <div class="box">
                  <div class="img-box">
                    <img src="<?= 'public/slideimage/'.$doctor_row["image"] ?>" alt="" />
                  </div>
                  <div class="detail-box">
                    <div class="name">
                      <h6>
                       <?= $doctor_row["name"] ?>
                      </h6>
                    </div>
                    <p>
                    <?= $doctor_row["qualification"] ?>
                    </p>
					  <a href="appointments.php" class="btn btn-sm btn-outline-success">BOOK APPOINTMENT</a>
                  </div>
                </div>
              </div>
			
          <?php
          }
        }else {
            echo "data Not Fount";
        }
          ?>
            
             
				
				
				
				
				
				
			
				
            </div>
          </div>
			
			
			
          <div class="carousel-item">
            <div class="row">

             
				
            <?php
         $doctor="SELECT * FROM doctor WHERE team_status=0 ORDER BY team_id DESC";
         $doctor_run=mysqli_query($connect,$doctor);
          $doctor_num=mysqli_num_rows($doctor_run);
          if($doctor_num > 0){
          while($doctor_row=mysqli_fetch_assoc($doctor_run))
          {
          

        ?>
          <div class="col-6 col-md-3 col-lg-3 mx-auto">
                <div class="box">
                  <div class="img-box">
                    <img src="<?= 'public/slideimage/'.$doctor_row["image"] ?>" alt="" />
                  </div>
                  <div class="detail-box">
                    <div class="name">
                      <h6>
                       <?= $doctor_row["name"] ?>
                      </h6>
                    </div>
                    <p>
                    <?= $doctor_row["qualification"] ?>
                    </p>
					  <a href="appointments.php" class="btn btn-sm btn-outline-success">BOOK APPOINTMENT</a>
                  </div>
                </div>
              </div>
			
          <?php
          }
        }else {
            echo "data Not Fount";
        }
          ?>
				
				
				
				

            </div>
          </div>
			
			
          <div class="carousel-item">
            <div class="row">

            <?php
         $doctor="SELECT * FROM doctor WHERE team_status=0 ORDER BY team_id DESC";
         $doctor_run=mysqli_query($connect,$doctor);
          $doctor_num=mysqli_num_rows($doctor_run);
          if($doctor_num > 0){
          while($doctor_row=mysqli_fetch_assoc($doctor_run))
          {
          

        ?>
          <div class="col-6 col-md-3 col-lg-3 mx-auto">
                <div class="box">
                  <div class="img-box">
                    <img src="<?= 'public/slideimage/'.$doctor_row["image"] ?>" alt="" />
                  </div>
                  <div class="detail-box">
                    <div class="name">
                      <h6>
                       <?= $doctor_row["name"] ?>
                      </h6>
                    </div>
                    <p>
                    <?= $doctor_row["qualification"] ?>
                    </p>
					  <a href="appointments.php" class="btn btn-sm btn-outline-success">BOOK APPOINTMENT</a>
                  </div>
                </div>
              </div>
			
          <?php
          }
        }else {
            echo "data Not Fount";
        }
          ?>
            </div>
          </div>
        </div>
        <div class="carousel_btn-container">
          <a class="carousel-control-prev" href="#carouselExample2Controls" role="button" data-slide="prev">
            <i class="fa fa-long-arrow-left" aria-hidden="true"></i>
            <span class="sr-only">Previous</span>
          </a>
          <a class="carousel-control-next" href="#carouselExample2Controls" role="button" data-slide="next">
            <i class="fa fa-long-arrow-right" aria-hidden="true"></i>
            <span class="sr-only">Next</span>
          </a>
        </div>
      </div>
    </div>
  </section>
	
	
	
	
	
	
	

  <!-- end client section -->

  <!-- footer section -->
  <?php include("include/footer.php")?>
  <!-- footer section -->

  <!-- jQery -->
  <script type="text/javascript" src="js/jquery-3.4.1.min.js"></script>
  <!-- popper js -->
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous">
  </script>
  <!-- bootstrap js -->
  <script type="text/javascript" src="js/bootstrap.js"></script>
  <!-- owl slider -->
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js">
  </script>
  <!-- custom js -->
  <script type="text/javascript" src="js/custom.js"></script>
  <!-- Google Map -->
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCh39n5U-4IoWpsVGUHWdqB6puEkhRLdmI&callback=myMap">
  </script>
  <!-- End Google Map -->
	
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
	<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js" type="text/javascript"></script>

</body>

</html>