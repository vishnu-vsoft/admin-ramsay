<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://kit.fontawesome.com/ad6a8911f5.js" crossorigin="anonymous"></script>
    <script src="https://code.iconify.design/2/2.2.1/iconify.min.js"></script>
    <title>Property Listing</title>
    <style>
body {  
  margin: 0;  
 }  
 a {  
  text-decoration: none;  
 }  
 a:hover{  
   color: rgb(179, 179, 179);  
 }  
 .site-header {   
  border-bottom: 1px solid #ccc;  
  padding: 0 .4em;  
  display: flex;  
  justify-content: space-between;  
  background-color: #12265E;
 }  
 .site-identity h1 {  
    font-family: 'Roboto', sans-serif;
    font-size: 3em;  
    font-weight: 300;
    margin: 1em 0; 
    margin-left: 1.5em; 
    display: inline-block; 
    color: white; 
 }
 .site-navigation ul,   
 .site-navigation li {  
  margin: 0;   
  padding: 0;  
 }  
 .site-navigation li {  
  display: inline-block;  
  margin: 2.5em 2.5em 1em 1em;  
 } 
 .site-navigation{
  width:30px;
  height:30px;
  float:right;
  width:50%
 }
 body {
   background-color: #fff;
 }
 
 /******************* card ******************/
 .wrapper {
   height: 300px;
   width: 80%;
   margin: 50px 30px 20px 50px;
   border-radius: 7px 7px 7px 7px;
   background-color: rgb(244, 243, 243);
 }
 .product-img {
   float: left;
   height: 300px;
   width: 40%;
 }
 .product-img img {
   border-radius: 7px 0 0 7px;
 }
 .product-info {
   float: right;
   height: 300px;
   width: 50%;
   border-radius: 7px 7px 10px 7px;
   background-color: rgb(244, 243, 243);
 }
 .product-text {
   height: 300px;
 }
 .product-text h1 {
   padding-top: 10px;
   font-size: 24px;
   font-weight: 200;
   color: #12265E;
 }
 .product-text h1,
 .product-price-btn p {
   font-family: 'Roboto', serif;
 }
 .product-text h2 {
   font-size: 13px;
   font-family: 'Roboto', sans-serif;
   font-weight: 400;
   text-transform: uppercase;
   letter-spacing: 0.2em;
 }
 .product-text p {
   font-family: 'Roboto', serif;
   font-size: 8px;
   font-weight: lighter;
   overflow: hidden;
 }
.product-text i, .product-text .iconify{
   color: #be9d00;
}

/************ footer *************/

.footer-distributed {
  background-color: rgb(244, 243, 243);
  box-shadow: 0 1px 1px 0 rgba(0, 0, 0, 0.12);
  box-sizing: border-box;
  width: 100%;
  text-align: left;
  font: normal 16px sans-serif;
  padding: 45px 50px;
}
.footer-distributed .footer-left p {
  color: #12265E;
  font-size: 14px;
  margin: 0;
}
/* Footer links */

.footer-distributed p.footer-links {
  font-size: 18px;
  /* font-weight: bold; */
  color: #12265E;
  margin: 0 0 10px;
  padding: 0;
  transition: ease .25s;
}
.footer-distributed p.footer-links a {
  display: inline-block;
  line-height: 1.8;
  text-decoration: none;
  color: inherit;
  transition: ease .25s;
}
.footer-distributed .footer-links a:before {
  content: "·";
  font-size: 20px;
  left: 0;
  color: #12265E;
  display: inline-block;
  padding-right: 5px;
}
.footer-distributed .footer-links .link-1:before {
  content: none;
}
.footer-distributed .footer-right {
  float: right;
  margin-top: 6px;
  max-width: 340px;
}
.footer-distributed .footer-right a {
  display: inline-block;
  width: 35px;
  height: 35px;
  background-color: rgb(244, 243, 243);
  border-radius: 2px;
  font-size: 20px;
  color: #12265E;
  text-align: center;
  line-height: 35px;
  margin-left: 3px;
  transition:all .25s;
}
.footer-distributed .footer-right span{
   color: #12265E;
   font-size: 30px;
}
.footer-distributed .footer-right i{
   padding-left: 40px;
   color: #be9d00;
   font-size: 25px;
}

.footer-distributed .footer-right a:hover{transform:scale(1.1); -webkit-transform:scale(1.1);}

.footer-distributed p.footer-links a:hover{text-decoration:underline;}

/* Media Queries */

@media (max-width: 600px) {
  .footer-distributed .footer-left, .footer-distributed .footer-right {
    text-align: center;
  }
  .footer-distributed .footer-right {
    float: none;
    margin: 0 auto 20px;
  }
  .footer-distributed .footer-left p.footer-links {
    line-height: 1.8;
  }
}

@page {
   margin-left: 5px;
   margin-right: 5px;
   margin-top: 3px; margin-bottom: 2px; 
   @bottom-center { content:element(footer);}
}

@media print {
   html, body {
      width:100%;
      height:auto;
      margin:auto;
      padding:0;
      zoom: 100%;
   }
  body {-webkit-print-color-adjust: exact;}
}
</style>
</head>

<body>
  <div style="background-color:#1C4082;margin-left:0px;height:90px;text-align:center;">
    <span style="color:white;font-family:Trebuchet MS,sans-serif;font-size:30pt;margin-left:30px;margin-top:15px">Property Listing</span>
    <span style="float:right;background-color:white;margin-top:15px;margin-right:10px">
    <img src="{{ url('assets/img/vanguard-logo.png') }}">
    </span>
  </div>
    {{-- <div class="site-header" style="background-color:navy">  
        <div class="site-identity" style="width:50%">  
            <h1>Property Listing</h1>  
        </div>   
        <div class="site-navigation">  
            <img src="{{ url('assets/img/logo.png') }}"/>    
         </div>  
      </div>  --}}
    @if(isset($properties))
    @foreach($properties as $property)
    <div class="wrapper">
        @if(@$property->images_s3 !='')
        @foreach(json_decode($property->images_s3) as $image)
        <div class="product-img">
            <img src="{{$image}}" height="300" width="400">
        </div>
        @php
        break;
        @endphp
    @endforeach
    @endif
        <div class="product-info">
            <div class="product-text">
                <h1><img src="{{ url('assets/img/icons/location.png') }}" style="width:25px;height:25px">&nbsp;{{$property->name}},{{@$property->city->name}}</h1>&nbsp;&nbsp;<hr>
                <p><img src="{{ url('assets/img/icons/house-solid.png') }}" style="width:20px;height:20px">&nbsp;&nbsp;&nbsp;<span style="font-size: 15px; color: #12265E;">Property Type</span>&nbsp;<span style="font-size: 15px; color: #be9d00;">{{@$property->category->name}}</span></p>
                {{-- <p><span class="iconify" data-icon="mdi:floor-plan" style="font-size: 32px;"></span>&emsp;&emsp;<span style="font-size: 15px; color: #12265E;">Floor Area</span>&emsp;&emsp;&emsp;&nbsp;&nbsp;<span style="font-size: 15px; color: #be9d00;">{{@$property->floor_area}}</span></p> --}}
                <p><img src="{{ url('assets/img/icons/area.png') }}" style="width:20px;height:20px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span style="font-size: 15px; color: #12265E;">Floor Area</span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span style="font-size: 15px; color: #be9d00;">{{@$property->floor_area}}</span></p>
                <p><img src="{{ url('assets/img/icons/land.png') }}" style="width:20px;height:20px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span style="font-size: 15px; color: #12265E;">Land Area</span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span style="font-size: 15px; color: #be9d00;">{{@$property->land_area}} </span></p>
                <p style="font-size: 20px; color: #12265E">Price: <span style="color: #be9d00;">{{@$property->currency->symbol}} {{@number_format($property->price)}}</span></p>
            </div>
        </div>
   </div>
    @endforeach
    @endif
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <footer class="footer-distributed">
        <div class="footer-right">
            <span>Visit Us on Social Media</span><br>
            <img src="{{ url('assets/img/icons/facebook.png') }}" style="width:23px;height:23px">&nbsp;
            <img src="{{ url('assets/img/icons/twitter-brands.png') }}" style="width:23px;height:23px">&nbsp;
            <img src="{{ url('assets/img/icons/youtube-brands.png') }}" style="width:23px;height:23px;">&nbsp;
            <img src="{{ url('assets/img/icons/instagram.png') }}" style="width:23px;height:23px">

        </div>
        <div class="footer-left">
            <p class="footer-links">
                <span style="font-weight: bold;">Contact Us</span><br>
                <b>Ramsay Real Estate,</b> Suite #3 Welches, St. Thomas Barbados<br><b>Tel:</b> 1 (246) 628-1376 | <b>Web:</b>  www.ramsayrealestate.com
            </p>
        </div>
    </footer>

</body>

<script>
    window.onload = function () {
        window.print();
    }
</script>
</html>