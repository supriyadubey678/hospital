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

  <title> About US </title>
	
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
		
      <img src="images/about.png" alt="" width="100%">
		
    </div>

		
   

 <?php 
 include("include/header.php");
 include("include/connect.php");
 include("include/function.php");
 ?>
	
	
	<div style="padding-top: 3%;" class="container mt-5 text-center">
	
		<div class="row">
			
			<div style="padding-bottom: 15%;"  class="col-12 col-sm-12 mb-5">
				
				<h1 style="color: #0A185E;" class="font-weight-bold"> ABOUT US </h1>
				
				<h4 class="mt-5 pt-5 text-white">We pride ourselves on our commitment to patient-centered care. We understand that each patient is unique, and we work closely with our patients to develop individualized treatment plans that meet their specific needs. We also believe in the importance of community outreach and are involved in a number of programs and initiatives aimed at improving the health and wellbeing of our community.</h4>
				
			
			</div>
			
			</div>

			 </div>

			 </div>
	
	
	
	
	
	
	
			 <div class="container mt-5 ">
	
	<div class="row">
		
		<div class="col-12 col-sm-6 m-auto">
			
			<a style="color: navy;" href="aboutus.php"><h2 class="text-center">Our Services</h2></a>
		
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
		  
		  
		  
		
  </section>
	
	
	
	
	<div class="container mt-5 mb-5 ">
		
		<div class="row">

		<?php
         $doctor="SELECT * FROM doctor WHERE team_status=0 ORDER BY team_id DESC";
         $doctor_run=mysqli_query($connect,$doctor);
          $doctor_num=mysqli_num_rows($doctor_run);
          if($doctor_num > 0){
          while($doctor_row=mysqli_fetch_assoc($doctor_run))
          {
          

        ?>


<div class="col-12 col-sm-3 mb-5">
				
				<div class="flip-card m-auto">
				  <div class="flip-card-inner">
					<div class="flip-card-front">
					  <img src="<?= 'public/slideimage/'.$doctor_row["image"] ?>" alt="" width="100%" height="300px;">
					</div>
					<div style="padding-top: 20%;"  class="flip-card-back">
					  <h1><?= $doctor_row["name"] ?></h1> 
					  <p><?= $doctor_row["spaciality"] ?></p> 
						
						<a href="appointments.php"><button class="btn btn-success ">BOOK APPOINTMENT</button></a>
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
		
		
	
	<div  class="container mt-5 mb-5">
		
		<div class="row">
			
			<div class="col-12 col-sm-6 mt-5 mb-5">
				
				<div class="col-12 col-sm-12 bg-light">
					
					<img src="images/about3.png" alt="" width="100%">
				
				</div>
				
				<div  class="col-12 col-sm-12 pt-5 bg-light">
					
					<h5>Staying Healthy: Tips and Resources from Our Hospital</h5>
					
					<p>We believe that prevention is key when it comes to maintaining good health. That's why we offer a range of resources and services to help our patients stay healthy and avoid illness. In this blog post, we'll share some tips and resources that you can use to stay healthy and take control of your well-being. <br>1. Get Regular Check-Ups
One of the best ways to stay healthy is to get regular check-ups with your doctor. By scheduling routine appointments, you can catch any potential health issues early on and prevent them from becoming more serious. Make sure to schedule an appointment with your doctor at least once a year, and more frequently if you have any ongoing health concerns.
					<br>
					<span id="dots1"></span><br><span id="more1">

				2.	Exercise Regularly
Exercise is another important factor in maintaining good health. Regular physical activity can help you maintain a healthy weight, improve your cardiovascular health, and even boost your mood. Find an exercise routine that you enjoy and try to incorporate it into your daily routine.<br>

3. Eat a Balanced Diet
Eating a balanced diet is essential for maintaining good health. Make sure to include plenty of fruits, vegetables, lean protein, and whole grains in your diet. Avoid processed foods and sugary drinks, and limit your intake of saturated and trans fats. <br>
4. Manage Stress
Stress can have a negative impact on your physical and mental health. To manage stress, try to incorporate relaxation techniques into your daily routine, such as meditation, deep breathing, or yoga. Make sure to take breaks throughout the day to do something you enjoy, like reading a book or going for a walk. <br>
5. Take Advantage of Our Resources
At our hospital, we offer a range of resources and services to help you stay healthy. From wellness programs to nutritional counseling, we're here to support you in your journey to better health. Check out our website to learn more about our services and resources, and don't hesitate to reach out to us if you need support or guidance.

				</span></p>
					
					<p class="pointer" onclick="myFunction1()" id="myBtn1">Read more</p>
				
				</div>
				
					
			
			</div>
			
			
			
			<div class="col-12 col-sm-6 mt-5 mb-5">
				
				<div class="col-12 col-sm-12 bg-light">
					
					<img src="images/B.png" alt="" width="100%">
				
				</div>
				
				<div  class="col-12 col-sm-12 pt-5 bg-light">
					
				<h4>The Importance of Hand Hygiene in Preventing Hospital-Acquired Infections</h4>
					
					<p>Hospital-acquired infections (HAIs) are a major concern for both patients and healthcare providers. They can lead to prolonged hospital stays, increased healthcare costs, and even death. However, there is a simple and effective way to prevent the spread of HAIs: hand hygiene.
					<span id="dots2"></span><br><span id="more2">				
Hand hygiene refers to the practice of cleaning your hands with soap and water or an alcohol-based hand sanitizer. It is the most important measure for preventing the spread of germs in healthcare settings. Here are some reasons why. 1. Germs can live on surfaces for hours or even days, and they can easily spread from person to person. Washing your hands regularly can help prevent the spread of germs from one patient to another. <br> 2. Healthcare providers come into contact with many different types of germs every day. By practicing good hand hygiene, they can protect themselves from infection and prevent the spread of germs to patients. <br> 3. Patients who are already sick or have weakened immune systems are at a higher risk of developing HAIs. By washing their hands regularly, healthcare providers can help protect these vulnerable patients from infection.</p>
				
					
					<h4>So, what can you do to help prevent the spread of HAIs? Here are some tips</h4>
					
					<p>1. Wash your hands regularly with soap and water for at least 20 seconds, especially before and after caring for a patient <br>2. 
Use an alcohol-based hand sanitizer when soap and water are not available.
 <br> 3. Make sure to clean your hands before and after putting on gloves. <br> 4. 
Avoid touching your face, especially your mouth, nose, and eyes. <br> 5. Encourage your healthcare providers to wash their hands before caring for you </p>

				</span></p>
					
					<p class="pointer" onclick="myFunction2()" id="myBtn2">Read more</p>
				
				</div>
			
			</div>
		
		
		</div>
	
	
	</div>
	
	
	
	
	<div class="container mt-5 mb-5">
	
		
				<div class="row">
					  <div class="col-12 col-sm-3 mb-2">
						<div class="carad">
						  <p><i class="fa fa-user"></i></p>
						  <h3>11+</h3>
						  <p>Surgeries</p>
						</div>
					  </div>

					  <div class="col-12 col-sm-3 mb-2">
						<div class="carad">
						  <p><i class="fa fa-check"></i></p>
						  <h3>55+</h3>
						  <p>Nurses</p>
						</div>
					  </div>

					  <div class="col-12 col-sm-3 mb-2">
						<div class="carad">
						  <p><i class="fa fa-smile-o"></i></p>
						  <h3>100+</h3>
						  <p>Doctors</p>
						</div>
					  </div>

					  <div class="col-12 col-sm-3 mb-2">
						<div class="carad">
						  <p><i class="fa fa-coffee"></i></p>
						  <h3>100+</h3>
						  <p>Success Rate</p>
						</div>
					  </div>
					</div>

	</div>
	
	
		



	<?php include("include/footer.php")?>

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