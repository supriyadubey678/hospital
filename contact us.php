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
	
	
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

    <body>

  <div class="hero_area">
	  
	  <div class="hero_bg_box">
		
      <img src="images/Contact.png" alt="" width="100px" height="100px">
		
    </div>

		
   

    <!-- header section strats -->
    <?php include("include/header.php")?>
    <?php include("include/function.php")?>
    <?php include("include/connect.php")?>
	
	
	
	
	
	
	
	<div style="padding-top: 3%;" class="container mt-5 text-center">
	
		<div class="row">
			
			<div style="padding-bottom: 15%;"  class="col-12 col-sm-12 mb-4">
				
				<h1 style="color: #0A185E;" class="font-weight-bold"> CONTACT US </h1>
			
			</div>
			
			
			<div  class="col-10 col-sm-5  m-auto text-center  zoom mb-5 p-4">
				
				<h2 style="color: #0A185E; background-color: whitesmoke; border-radius: 10px; padding: 10px;" class="font-weight-bold"> WE ARE OPEN 24 HOURS</h2>
			
			</div>
	
	</div>
	

	 </div>
	
	</div>
	

	
	<div  class="container mt-5  text-center">
		
		<div class="row">
			
			<div style="background-color: lightcyan; color: navy;" class="col-12 col-sm-4 border pt-4 pb-4">
				
				<h5>ADDRESS</h5>
				
				<p>Tower A, Unitech Business Park,
				Block - F, South City 1, Sector - 41,
				Gurgaon, Haryana - 122001</p>
			
			</div>
			
			<div style="background-color:lightcyan; color: navy;" class="col-12 col-sm-4  pt-4 pb-4 border">
				
				<h5>CALL US</h5>
				
				<p>+91 124 4141414</p>
				
				<p>+91 124 4141414</p>
			
			</div>
			
			<div style="background-color:lightcyan; color: navy;" class="col-12 col-sm-4  pt-4 pb-4 border">
				
				<h5>EMAIL</h5>
				
				<p>www.companylogo.org</p>
				
				<p>www.companylogo.org</p>
			
			</div>
		
		
		</div>
	
	</div>
	
	
	
	
	
	<section class="contact_section layout_padding">
    <div class="container">
      <div class="heading_container">
     
        <h2>

          <a style="color: navy;" href="contact us.php">Get In Touch</a>
        </h2>
      </div>
      <div class="row">
        <div class="col-md-6">
        <?php
      $msg="";
if(isset($_POST["add_contact"])){
    
    $c_name = mysqli_real_escape_string($connect, test_input($_POST['c_name']));
    $c_email = mysqli_real_escape_string($connect, test_input($_POST['c_email']));
    $c_phone = mysqli_real_escape_string($connect, test_input($_POST['c_phone']));
    $c_subject = mysqli_real_escape_string($connect, test_input($_POST['c_subject']));
    $c_message = mysqli_real_escape_string($connect, test_input($_POST['c_message']));
    
 if(!empty($c_name) && !empty($c_email) && !empty($c_phone) && !empty($c_subject) && !empty($c_message))
  {

    
          
       //generated value
       $contact_uniqueid=uniqid();
       date_default_timezone_set("Asia/Kolkata");
       $date= date("Y-m-d");    
       $query="INSERT INTO contact(contact_uniqueid,c_name,c_phone,c_email,c_subject,c_message,c_date,c_status) VALUES ('$contact_uniqueid','$c_name','$c_phone','$c_email','$c_subject','$c_message','$date','0')";  
     $run=mysqli_query($connect ,$query); 
     
       if($run)
       {
          
          $msg="<b> Contact Added Success !! </b>";
          ?>
     <div class="alert alert-success" role="alert" id="alert">
                       <?php echo $msg;?>
                             <button class="close bg-transparent p-0 " data-dismiss="alert"><h3 class="text-success">X</h3></button>
                          
                       </div>
                       <?php
       }
       else
       {
          
          $msg="<b> Error ! Contact Added Failed ! Try Again !! </b>";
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
          <div class="form_container contact-form">
            <form action="" method="post">
              <div class="form-row">
                <div class="col-lg-6">
                  <div>
                    <input style="background-color: lightcyan;" name="c_name" type="text" placeholder="Your Name" />
                  </div>
                </div>
                <div class="col-lg-6">
                  <div>
                    <input style="background-color: lightcyan;" name="c_phone" type="number" placeholder="Phone Number" />
                  </div>
                </div>
              </div>
              <div>
                <input style="background-color: lightcyan;" name="c_email" type="email" placeholder="Email" />
              </div>
              <div>
                <input style="background-color: lightcyan;" type="text" name="c_subject" placeholder="Subject" />
              </div>
              <div>
               <textarea name="c_message"  cols="30" rows="4" class="form-control mb-2" placeholder="Enter Massage" style="background-color: lightcyan;"></textarea>
              </div>
              <div class="btn_box col-4 col-sm-4 m-auto">
				  
                <button class="text-center" name="add_contact" style="background-color: navy;">SEND</button>
				  
              </div>
            </form>
          </div>
        </div>
        <div class="col-md-6">
          <div class="map_container">
            <div class="map">
              <div id="googleMap"></div>
            </div>
          </div>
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
	
	
</body>

</html>