<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://kit.fontawesome.com/ad6a8911f5.js" crossorigin="anonymous"></script>

    <style>
*{
    font-family: 'Roboto', sans-serif;
}

a {  
    text-decoration: none;  
} 

a:hover{  
    color: rgb(179, 179, 179);  
} 

.site-header {     
    padding: 0 .4em;  
    display: flex;  
    justify-content: space-between;  
    background-color: #fff;
}  

.site-identity h1 {  
    font-family: 'Roboto', sans-serif;
    font-size: 3em;  
    font-weight: 300;
    margin: 1em 0; 
    margin-left: 1.5em; 
    display: inline-block; 
}

.site-identity h1 a{
    color: #12265E;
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

.detail{
    margin: 1em 0; 
    margin-left: 4em; 
}

.detail i{
    color: #be9d00;
    font-size: 30px;
}

.detail img{
    margin-top: 10px;
    /* margin-left: 3em; */
    border-radius: 20px;
}

.detail span{
    color: #be9d00;
    font-size: 30px;
    font-weight: 300;
    margin-top: 100px;
    margin-bottom: 10px;
}
.row {
    display: flex;
    /* margin-left: 4em; */
}

.column {
    flex: 50%;
}


.column .card1{
    margin-left: 4em;
    width:50%;
}

.column .card1 table .left{
    color: #12265E;
    font-size: 25px;
}

.column .card1 table .right{
    font-size: 25px;
    font-weight: 100;
}

.column .card{
    margin-top: 20px;
    background-color: #12265E;
    width: 400px;
    border-bottom-right-radius: 20px;
    border-top-right-radius: 20px;

}

.column .card table{
    margin-left: 4em;
    padding: 10px 0;
}

.column .card table tr i{
    color: #be9d00;
    font-size: 25px;
    margin-right: 25px;
}

.column .card table tr td{
    color: #fff;
    font-size: 25px;
    font-weight: 200;

}
vr{
    display: inline-block;
    background-color: #be9d00;
    width: 2px;
    margin: 50px 5px 0px 5px;
    height: 270px;
    vertical-align: top;
}

.column span{
    color: #12265E;
    font-size: 30px;
}

.column .contents{
    margin-top: 10px;
    margin-left: 25px;
    margin-right: 30px;
    font-weight: 300;
    line-height: 25px;
}

/* Create two unequal columns that floats next to each other */
.columns {
    float: left;
    padding: 10px;
}
  
.left {
    width: 55%;
    margin-left: 4em;
}

.right {
    width: 35%;
}

.rows{
 display: inline-flex;  
}

.vertical{
    width: 3px;
    border-color: #be9d00;
    margin-top: 5px;
    height:200px;
}
  /* Clear floats after the columns */

.rows:after {
    content: "";
    display: table;
    clear: both;
}

.rows .columns h2{
    color:#12265E;
    font-size: 30px;
}

.rows .columns .map_hr{
    float: left;
    width: 300px;
    height: 1.5px;
    background-color: #be9d00;
    border-color: #be9d00;
    margin-bottom: 5px;
}

.rows .columns .pro_hr{
    float: left;
    width: 300px;
    height: 1.5px;
    background-color: #be9d00;
}

.details2{
    margin-top: 25px;
    margin-left: 4em;
}

.details2 h2{
    color: #12265E;
    font-size: 30px;
}

.details2 .desc_hr{
    height: 1.5px;
    background-color: #be9d00;
    margin-bottom: 5px;
}

.row3{
    margin-top: 20px;
}

.column3 {
    float: left;
    width: 33.33%;
  }
  

.row3:after {
    content: "";
    display: table;
    clear: both;
}

.row3 .column3 h2{
    color: #be9d00;
    margin-bottom: 0;
}

.row3 .column3 span{
    font-size: 22px;
    font-weight: 200;
}

/*********** Footer **********/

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
    div.divFooter {
    position: fixed;
    bottom: 0;
    width:100%;
  }
    /* header.site-header{
 
    } */
    body {-webkit-print-color-adjust: exact;}
}
    
</style>
</head>
<body>
    @if(isset($properties))
    @foreach($properties as $property)
    <header class="site-header">  
        <div class="site-identity">  
            <h1><a href="#">FOR <span style="text-transform:uppercase;"> {{@$property->type}}</span></a><br><span style="font-weight: 300; color: #be9d00;"><b>{{@$property->category->name}}</b></span></h1>  
        </div>   
        <nav class="site-navigation">  
            <ul class="nav">  
                <li><a href="#"><img src="{{ url('assets/img/logo1.png') }}"/></a></li>    
            </ul>  
        </nav>  
    </header> 
    <div class="detail">
        <i class="fa-solid fa-location-dot"></i> <span style="font-size: 25px; color: #12265E; font-weight: 300;">{{@$property->name}}</span><br>
        @if($property->image_order!='')
        @php $arr = json_decode($property->image_order);
                        usort($arr, function($a, $b) { //Sort the array using a user defined function
                        return $a->order > $b->order ? 1 : -1; //Compare the orders
                        });
        @endphp
        <img src="{{trim($arr[0]->image)}}" height="500" width="60%"><br>
         @endif
        <span style="margin-top: 10px; font-weight: 400;">Price:{{@$property->currency->symbol}} {{@number_format($property->price)}}</span>
    </div>

    <div class="row">
        <div class="column">
            <div class="card1" style="display:inline-flex">
            <div class="column">
            <table>
                <tr>
                    <td width="300px" class="left">Property Type</td>
                    <td class="right">{{@$property->category->name}}</td>
                </tr>
                <tr>
                    <td width="250px" class="left">Land Gross</td>
                    <td class="right">{{@number_format($property->land_area_gross)}}</td>
                </tr>
                <tr>
                    <td width="250px" class="left">Land Net</td>
                    <td class="right">{{@number_format($property->land_area_net)}}</td>
                </tr>
            </table>
            </div>
            &nbsp;&nbsp;&nbsp;
            <div>
                <vr class="vertical"></vr> </div>
             <div class="column">   
                &nbsp;&nbsp;&nbsp;  <span>Description</span>
                {{-- <div class="contents"> --}}
                 <p>  {{@$property->description}} </p> </div>
                   
                {{-- </div> --}}
           
        </div>
        

            <div class="card">
                @if(@$property->category->name!='Land')
                <table>
                    <tr>
                        <td><i class="fa-solid fa-bed"></i></td>
                        <td width="150">Bedrooms</td>
                        <td>{{@$property->number_bedroom}}</td>
                    </tr>
                    <tr>
                        <td><i class="fa-solid fa-bath"></i></td>
                        <td width="150">Bathrooms</td>
                        <td>{{@$property->number_bathroom}}</td>
                    </tr>
                    <tr>
                        <td><i class="fa-solid fa-paintbrush"></i></td>
                        <td width="150">Powder Rooms</td>
                        <td>{{@$property->number_powder}}</td>
                    </tr>
                    <tr>
                        <td><i class="fa-solid fa-arrow-right-to-city"></i></td>
                        <td width="150">Floors</td>
                        <td>{{@$property->number_floor}}</td>
                    </tr>
                </table>
                @endif
            </div>
        </div> 
        
      
    </div>


    <div class="rows">
        <div class="columns left" style="width:50%">
            <h2>Map</h2>
            {{-- @if(isset($property->gmap_address)) --}}
            <hr class="map_hr"><br><br>
            {{-- <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d198740.83318762667!2d-77.15466023489327!3d38.89367081355639!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89b7c6de5af6e45b%3A0xc2524522d4885d2a!2sWashington%2C%20DC%2C%20USA!5e0!3m2!1sen!2sin!4v1656938685128!5m2!1sen!2sin" width="700" height="785" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe> --}}
            <img src="https://maps.googleapis.com/maps/api/staticmap?center={{@$property->address->latitude}},{{@$property->address->longitude}}&zoom=15&size=600x400&maptype=roadmap&markers=color:red%7Clabel:%7C{{@$property->address->latitude}},{{@$property->address->longitude}}&markers=color:red%7Clabel:G%7C{{@$property->address->latitude}},{{@$property->address->longitude}}&markers=color:red%7Clabel:C%7C{{@$property->address->latitude}},{{@$property->address->longitude}}&key=AIzaSyAHUdAPQxPuUCVtf47siqKkruTavMu8mT4" style="border:0;width:500px;height:500px">
            {{-- @endif --}}
            <!-- <img src="map.png" alt="map"> -->
        </div>
    
        <div class="columns right" style="width:50%">
            <h2>Property Photos</h2>
            <hr class="pro_hr">
            <table>
                @if($property->image_order !='')
                @php $arr = json_decode($property->image_order);
                                    usort($arr, function($a, $b) { //Sort the array using a user defined function
                                    return $a->order > $b->order ? 1 : -1; //Compare the scores
                                    });
                @endphp
                @for($i=0;$i<(count($arr)-1);$i=$i+2)
                <tr>
                    <td><img src="{{trim($arr[$i]->image)}}" alt="p1" width="300px"></td>
                    <td><img src="{{trim($arr[$i+1]->image)}}" alt="p2" width="300px"></td>
                </tr>
                @endfor
                @endif
            </table>
        </div>
    </div>
    <br><br><br>
    @php
    $results = DB::select( DB::raw("SELECT
    re_features.name as feature_name,re_features_option_groups.name as gp_name
    FROM
    `re_features`
    JOIN
    re_features_option_groups ON re_features_option_groups.id = re_features.re_feature_option_group_id
    JOIN
    re_property_features ON re_property_features.feature_id = re_features.id
    WHERE
    re_property_features.property_id = '$property->id'
    GROUP BY 
    re_features_option_groups.name"
    
));
    @endphp 
    <div class="details2">
        <h2>Description</h2>
        <hr class="desc_hr">
        <div class="row3">
            @foreach($results as $data)
            <div class="column3">
                <h2>{{$data->gp_name}}</h2>
                <span>{{ $data->feature_name }}</span>
                <br><br>
            </div>
            @endforeach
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
    <div class="divFooter">
    <footer class="footer-distributed">
        <div class="footer-right">
            <span>Visit Us on Social Media</span><br>
            <i class="fa-brands fa-facebook-f"></i>
            <i class="fa-brands fa-twitter"></i>
            <i class="fa-brands fa-youtube"></i>
            <i class="fa-brands fa-instagram"></i>

        </div>
        <div class="footer-left">
            <p class="footer-links">
                <span style="font-weight: bold;">Contact Us</span><br>
                <b>Ramsay Real Estate,</b> Suite #3 Welches, St. Thomas Barbados<br><b>Tel:</b> 1 (246) 628-1376 | <b>Web:</b>  www.ramsayrealestate.com
            </p>
        </div>
    </footer>
</div>

</body>
<script>
setTimeout(function(){
    window.print();
}, 1500);
</script>
</html>