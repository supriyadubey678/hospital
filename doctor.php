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
		
      <img src="images/doctor.png" alt="" width="100px" height="100px">
		
    </div>

		
   

    <!-- header section strats -->
    <?php include("include/header.php")?>
    <?php include("include/connect.php")?>
    <?php include("include/function.php")?>
	
	
	
	
	
	
	
	<div style="padding-top: 3%;" class="container mt-5 mb-5">
	
		<div class="row">
			
			<div class="col-12 col-sm-12 mb-4  text-left">
				
				<h1 style="color: #0A185E;" class="font-weight-bold"> FIND THE DOCTOR </h1>
				
				<h2 style="color: #0A185E; padding: 10px;" class="font-weight-bold">The best doctors to address your health condition. <br>Pick the one that’s right for you</h2>
			
			</div>
			
			
			
	
			</div>


			 </div>

			</div>
	
	
	
	<div class="container mb-5 mt-5">
	
		<div class="row">
		
		<div class="col-12 col-sm-12 text-center">
			
			<h2>OUR SPECIALIST DOCTORS</h2>
			
			
			</div>
		
		</div>
	
	</div>
	
	

	<div class="container">
		
		<div class="row">
		<?php
         $doctor="SELECT * FROM doctor WHERE team_status=0 ORDER BY team_id DESC";
         $doctor_run=mysqli_query($connect,$doctor);
          $doctor_num=mysqli_num_rows($doctor_run);
          if($doctor_num > 0){
          while($doctor_row=mysqli_fetch_assoc($doctor_run))
          {
          

        ?>
                  
				  <div  class="col-12 col-sm-3 col-md-3 zoom mb-5">
				
				<div style="background-color: lightcyan; color: navy;" class="carda text-center">
					
				  <img src="<?= 'public/slideimage/'.$doctor_row["image"] ?>" alt="" style="width:100%">
					
				  <h2><?= $doctor_row["name"] ?></h2>
					
				  <p class="title"><?= $doctor_row["spaciality"] ?></p>
					
				  <p><?= $doctor_row["qualification"] ?></p>
 
					<a href="appointments.php" class="btn btn-sm btn-outline-success mb-2">Contact</a>
					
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