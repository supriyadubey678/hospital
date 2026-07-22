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
		
      <img src="images/service2.png" alt="" width="100px" height="100px">
		
    </div>

		
   

    <!-- header section strats -->
	<?php include("include/header.php")?>
	<?php include("include/connect.php")?>
	<?php include("include/function.php")?>
	
	
	
	<div style="padding-top: 20%;" class="container mt-5 mb-5">
	
		<div class="row">
			
			<div class="col-12 col-sm-12 mb-4  text-left">
				
				<h1 style="color: navy;" class="font-weight-bold"> Best Medical Health Care centre </h1>
				
				<h2 style="color: navy; padding: 10px;" class="font-weight-bold">Caring for the growth needs our community. Our patient are at the centre of everything we do</h2>
			
			</div>
			
			
			
	
			</div>


			 </div>
	
	
	</div>
	
	
	
	
	

	
	
	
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

		  <!-- Left and right controls/icons -->
		  <button class="carousel-control-prev" type="button" data-bs-target="#cosmec" data-bs-slide="prev">

			<span class="carousel-control-prev-icon"></span>
		  </button>

		  <button class="carousel-control-next" type="button" data-bs-target="#cosmec" data-bs-slide="next">

			<span class="carousel-control-next-icon"></span>
		  </button>

		</div>

	
	<div class="container mt-5 mb-5">
	
		<div class="row">
		
			<div class="col-12 col-sm-6 col-md-6 mb-5 m-auto">
				
			<h2 style="color: navy;" class="text-center">OUR SERVICES GALLERY</h2>
			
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