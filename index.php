<!DOCTYPE php>
<php>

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
		
      <img src="images/indeximg2.png" alt="">
		
    </div>

    <?php 
    include("include/header.php");
    //include("include/connect.php");
    include("include/function.php");
    
    ?>
    
    <!-- slider section -->
    <section class="slider_section">
      <div id="customCarousel1" class="carousel slide" data-ride="carousel">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <div class="container ">
              <div class="row">
                <div class="col-md-7">
                  <div class="detail-box">
                    <h1 style="color: navy;">
                      We Provide Best Healthcare
                    </h1>
                    <p style="color: navy;">
                    Our hospital has a long history of providing exceptional healthcare services to our community. We offer a wide range of medical specialties, including cardiology, oncology, neurology, orthopedics, and many others. Our state-of-the-art facilities and advanced medical technologies enable us to provide the latest treatments and therapies to our patients.
                    </p>
                    <div class="btn-box">
                      <a href="services.php" class="btn1">
                        Read More
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="carousel-item ">
            <div class="container ">
              <div class="row">
                <div class="col-md-7">
                  <div class="detail-box">
                    <h1 style="color: navy;">
                      Take Charge Of Your Health
                    </h1>
                    <p style="color: navy;">
                    We are here to help you take charge of your health and well-being. At our hospital, we believe that the key to a healthy life is prevention and early detection. By taking charge of your health, you can ensure that you are living your best life possible.
                    </p>
                    <div class="btn-box">
                      <a href="services.php" class="btn1">
                        Read More
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <div class="carousel-item">
            <div class="container ">
              <div class="row">
                <div class="col-md-7">
                  <div class="detail-box">
                    <h1 style="color: navy;">
                      Post Covid Recovery Screening
                    </h1>
                    <p style="color: navy;">
                    Our post-COVID recovery screening program is designed to assess and address any lingering symptoms or health issues that may be affecting our patients.Our experienced medical team will work closely with you to develop a personalized care plan based on your unique needs and health goals. We offer a variety of treatment options, including medication management, physical therapy, and nutritional counseling, to help you regain your strength and vitality
                    </p>
                    <div class="btn-box">
                      <a href="services.php" class="btn1">
                        Read More
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
			
        </div>
        <ol class="carousel-indicators">
          <li data-target="#customCarousel1" data-slide-to="0" class="active"></li>
          <li data-target="#customCarousel1" data-slide-to="1"></li>
          <li data-target="#customCarousel1" data-slide-to="2"></li>
        </ol>
      </div>

    </section>
    <!-- end slider section -->
  </div>


  <!-- department section -->

		<div class="container mt-5 mb-5">
	
		
		<div class="row">
			
			<div class="col-12 col-sm-12 text-center">
				
				<a style="color: navy;" href="services.php"><h2>OUR DEPARTMENTS</h2></a>
			
			
			</div>
		
		</div>
	
	</div>
	


	<div id="cosmec" class="carousel slide" data-bs-ride="carousel">

		<div class="carousel-indicators">

			<button type="button" data-bs-target="#cosmec" data-bs-slide-to="0" class="active"></button>

			<button type="button" data-bs-target="#cosmec" data-bs-slide-to="1"></button>

			<button type="button" data-bs-target="#cosmec" data-bs-slide-to="2"></button>

		</div>        

     <div class="carousel-inner">
		 
          <div class="carousel-item active">
			  
              <div class="container">
			
			 <div class="row">

       <?php
         $dip="SELECT * FROM department WHERE status=0 ORDER BY id DESC";
         $dip_run=mysqli_query($connect,$dip);
          $dip_num=mysqli_num_rows($dip_run);
          if($dip_num > 0){
          while($dip_row=mysqli_fetch_assoc($dip_run))
          {
        
        ?>

<div class="col-6 col-md-3 col-sm-3  mb-5 boxes">

<div class="card img-fluid" >
 
         <img class="card-img-top" src="<?= 'public/department/'.$dip_row["image"] ?>" alt="" style="width:100%;">vv 
        
      <div class="card-body">
     
     
         <h5 class="text-center text-capitalize"><?= $dip_row["name"] ?></h5>
         <!-- <a href="<?= $dip_row["link"] ?>" class="text-center">See More</a> -->
         
 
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
		 
	  
     <div class="carousel-item">
		 
		 	<div class="container">
		 
                <div class="row">

				
                <?php
         $dip="SELECT * FROM department WHERE status=0 ORDER BY id DESC";
         $dip_run=mysqli_query($connect,$dip);
          $dip_num=mysqli_num_rows($dip_run);
          if($dip_num > 0){
          while($dip_row=mysqli_fetch_assoc($dip_run))
          {
          

        ?>

<div class="col-6 col-md-3 col-sm-3  mb-5 boxes">

<div class="card img-fluid" >

         <img class="card-img-top" src="<?= 'public/department/'.$dip_row["image"] ?>" alt="" style="width:100%;">
      
      <div class="card-body">
         <h5 class="text-center text-capitalize"><?= $dip_row["name"] ?></h5>
       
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
		 
	 </div>

		  <!-- Left and right controls/icons -->
		  <button class="carousel-control-prev" type="button" data-bs-target="#cosmec" data-bs-slide="prev">

			<span class="carousel-control-prev-icon"></span>
		  </button>

		  <button class="carousel-control-next" type="button" data-bs-target="#cosmec" data-bs-slide="next">

			<span class="carousel-control-next-icon"></span>
		  </button>

		</div>

	

  <!-- end department section -->
	
	
	
	
	
	
	
	
	

  <!-- about section -->
	
	
	<div class="container mt-5 ">
	
	<div class="row">
		
		<div class="col-12 col-sm-6 m-auto">
			
			<a style="color: navy;" href="aboutus.php"><h2 class="text-center">ABOUT US</h2></a>
		
		</div>
		
		</div>
	
	</div>
	
	<div class="container mt-5 ">
	
	<div class="row">
		
		<div class="col-12 col-sm-6 m-auto">
			
			<h5 class="text-center">HOSPITAL SERVICES </h5>
		
		</div>
		
		
		
		</div>
	
	</div>
	

  <section  class="about_section layout_margin-bottom">
	  
    <div  class="container">
		
      <div class="row">
		  
        <div class="col-sm-12 col-md-12">
			
          <div class="img-box">
	
	
  <article class="main">
    
    <div class="inner ">
      <div class="scroll-container">

      <?php
         $slide="SELECT * FROM slider_image WHERE slider_status=0 ORDER BY id DESC";
         $slide_run=mysqli_query($connect,$slide);
          $slide_num=mysqli_num_rows($slide_run);
          if($slide_num > 0){
          while($slide_row=mysqli_fetch_assoc($slide_run))
          {
          

        ?>
                  
                  <div class="wrap">
          <img style="opacity: 0.3;" class="scroll-section " src="<?= 'public/slideimage/'.$slide_row["image"] ?>" alt="">
		
			<h3 class="text-center" style="color: #1D1674;"><?= $slide_row["i_name"] ?> SERVICES</h3>
			
        </div>
			
          <?php
          }
        }else {
            echo "data Not Fount";
        }
          ?>

        

        


				  </div>
				</div>
			  </article>


			 </div>
			 
			 
	
        </div>
		  
		  
		  
		  <div style="padding-top: 10%;" class="container mt-5 ">
	
	<div class="row">
		
		<div class="col-12 col-sm-6 m-auto">
			
			<a href="doctor.php" style="color: navy;"><h3 class="text-center">OUR BEST DOCTORS</h3></a>
		
		</div>
		
		
		
		</div>
	
	</div>
		  
		  
        <div class="col-12 col-sm-12 col-md-12 mt-3 mb-5">
          <div class="detail-box">
         <div class="container mt-5 mb-5">
		
		<div class="row">

    <?php
         $doctor="SELECT * FROM doctor WHERE team_status=0 ORDER BY team_id DESC";
         $doctor_run=mysqli_query($connect,$doctor);
          $doctor_num=mysqli_num_rows($doctor_run);
          if($doctor_num > 0){
          while($doctor_row=mysqli_fetch_assoc($doctor_run))
          {
          

        ?>

<div class="col-12 col-sm-4 mb-5">
				
				<div class="flip-card m-auto">
				  <div class="flip-card-inner">
					<div class="flip-card-front">
					  <img src="<?= 'public/slideimage/'.$doctor_row["image"] ?>" alt="" width="100%" height="300px;">
					</div>
					<div style="padding-top: 20%;" class="flip-card-back">
					  <h1><?= $doctor_row["name"] ?></h1> 
					  <p><?= $doctor_row["spaciality"] ?></p> 
						
						<a href="appointments.php" class="btn">BOOK APPOINTMENT</a>
						
					</div>
				  </div>
				</div>
			</div>
          <?php
          }
        }else {
            echo "Data Not Found";
        }
          ?>
		
			
			
			
			
			
			
		
			</div>
	
		  </div>
			  
          </div>
			
        </div>
		  
      </div>
		
    </div>
	  
  </section>

  <!-- end about section -->
	
	
		<div class="container mt-5 mb-5">
	
		<div class="row">
			
			<div class="col-12 col-sm-12">
				
				<a style="color: navy;" href="insurance.php"><h3  class="text-center pb-5">Our TPAs and Insurance</h3></a>
				
				<a href="insurance.php"><img src="images/Hospital-Case.png" alt="" width="100%;" height="300px;"></a>
				
				
			
				<p class="pt-3">We partner with leading insurance providers to help patients in availing insurance benefits for their treatments and hospitalization expenses.

				Third-Party Assurers help you in making claims and settlements on behalf of insurance agencies. We work with prominent TPA providers to make it convenient for our patients to make claims and settlements.</p>
			
			</div>
		

		</div>
	
	</div>
	
	
	
	
	
	<div class="container mt-5 mb-5">
	
		<div class="row">
		
			<div class="col-6 col-sm-3 mb-5 bg-light zoom">
			
			<img  src="images/li.png" alt="" width="100%;">
				
			</div>
			
			<div class="col-6 col-sm-3 mb-5 bg-light zoom">
			
			<img  src="images/li.png" alt="" width="100%;">
				
			</div>
			
			<div class="col-6 col-sm-3 mb-5 bg-light zoom">
			
			<img  src="images/li.png" alt="" width="100%;">
				
			</div>
			
			<div class="col-6 col-sm-3 mb-5 bg-light zoom">
			
			<img  src="images/li.png" alt="" width="100%;">
				
			</div>
					
			<div class="col-6 col-sm-3 mb-5 bg-light zoom">
			
			<img  src="images/li.png" alt="" width="100%;">
				
			</div>
			
			<div class="col-6 col-sm-3 mb-5 bg-light zoom">
			
			<img  src="images/li.png" alt="" width="100%;">
				
			</div>
			
			<div class="col-6 col-sm-3 mb-5 bg-light zoom">
			
			<img  src="images/li.png" alt="" width="100%;">
				
			</div>
			
			<div class="col-6 col-sm-3 mb-5 bg-light zoom">
			
			<img  src="images/li.png" alt="" width="100%;">
				
			</div>
			
			
		
		</div>
	
	</div>
	
	
	
	
	

  <!-- contact section -->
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
  <!-- end contact section -->

  <!-- client section -->

  
  <section class="client_section layout_padding-bottom">
    <div class="container">
      <div class="heading_container heading_center ">
        <h2>
          Testimonial
        </h2>
      </div>
      <div id="carouselExample2Controls" class="carousel slide" data-ride="carousel">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <div class="row">
              <div class="col-md-11 col-lg-10 mx-auto">
                <div class="box">
                  <div class="img-box">
                    <img src="images/client.jpg" alt="" />
                  </div>
                  <div class="detail-box">
                    <div class="name">
                      <h6>
                        Alan Emerson
                      </h6>
                    </div>
                    <p>
                    I was nervous about my procedure, but the staff at [Hospital Name] made me feel at ease. From the moment I walked in, I felt like I was in good hands. The nurses were so kind and the doctors were very skilled. I'm so grateful for the care I received." - [Patient Name]
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="carousel-item">
            <div class="row">
              <div class="col-md-11 col-lg-10 mx-auto">
                <div class="box">
                  <div class="img-box">
                    <img src="images/client.jpg" alt="" />
                  </div>
                  <div class="detail-box">
                    <div class="name">
                      <h6>
                        Alan Emerson
                      </h6>
                    </div>
                    <p>
                    I was so impressed by the level of care I received at [Hospital Name]. The staff went above and beyond to make sure I was comfortable and well-cared for. I would recommend this hospital to anyone." - [Patient Name]
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="carousel-item">
            <div class="row">
              <div class="col-md-11 col-lg-10 mx-auto">
                <div class="box">
                  <div class="img-box">
                    <img src="images/client.jpg" alt="" />
                  </div>
                  <div class="detail-box">
                    <div class="name">
                      <h6>
                        Alan Emerson
                      </h6>
                    </div>
                    <p>
                    The doctors and nurses at [Hospital Name] saved my life. I was in a very serious accident and they were able to stabilize me and provide the care I needed to recover. I will always be grateful to them." - [Patient Name]
                    </p>
                  </div>
                </div>
              </div>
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

	
	<div class="container mt-5 mb-5">
	
		<div class="row">
		
			<div class="col-12 col-sm-6 col-md-6 mb-5 m-auto">
				
			<h2 class="text-center"><a style="color: navy;" href="services.php">OUR SERVICES GALLERY</a></h2>
			
			</div>
		
		</div>
	
	
	</div>
	
	
	
	<div class="container mt-5 mb-5 ">
	
		<div class="row ">


		<?php
         $slide="SELECT * FROM slider_image WHERE slider_status=0 ORDER BY id DESC";
         $slide_run=mysqli_query($connect,$slide);
          $slide_num=mysqli_num_rows($slide_run);
          if($slide_num > 0){
          while($slide_row=mysqli_fetch_assoc($slide_run))
          {
          

        ?>
                  
			<div class="col-12 col-sm-3 col-md-3 mb-5 ">
				<img class="zoom center1" src="<?= 'public/slideimage/'.$slide_row["image"] ?>" alt="" width="300px" height="250px;">
		    </div>
			
          <?php
          }
        }else {
            echo "data Not Fount";
        }
          ?>
		
			
		
		</div>
	
	
	</div>
	
	
	
	
	
	
	
  <?php
   include("include/footer.php");
   
   ?>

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

</php>