<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>


<style>
@import url('https://fonts.googleapis.com/css?family=Work+Sans:400,500,600,700&display=swap');

* {
  margin: 0;
  padding: 0;
  font-family: 'Work Sans', sans-serif;
  font-size: 18px;
}

.user-cart span {
  background-color: red;
  padding-right: 3px;
  padding-left: 3px;
  border-radius: 10px;
  font-size: 18px;
  margin-left: -1.2rem;
}

/*********** admin dashboard styling **********/
.card {
  background-color: #3B3131;
  padding: 20px;
  margin: 10px;
  border-radius: 10px;
  box-shadow: 8px 5px 5px #3B3131;
}

/************************** for sidebar ***********************************/

/* The sidebar menu */
.sidebar {
  height: 100%;
  /* 100% Full-height */
  width: 0;
  /* 0 width - change this with JavaScript */
  position: fixed;
  /* Stay in place */
  z-index: 1;
  /* Stay on top */
  top: 0;
  left: 0;
  background-color: #3B3131;
  /* Black*/
  overflow-x: hidden;
  /* Disable horizontal scroll */
  padding-top: 60px;
  /* Place content 60px from the top */
  transition: 0.5s;
  /* 0.5 second transition effect to slide in the sidebar */
}

/* The sidebar links */
.sidebar a {
  padding: 8px 8px 8px 32px;
  text-decoration: none;
  font-size: 22px;
  color: #fff;
  display: block;
  transition: 0.3s;
}

.sidebar .side-header {
  margin-left: 30px;
  margin-bottom: 8px;
  color: #fff;
}

/* When you mouse over the navigation links, change their color */
.sidebar a:hover {
  background-color: #584e46;
}

/* Position and style the close button (top right corner) */
.sidebar .closebtn {
  position: absolute;
  top: 0;
  right: 2px;
  font-size: 34px;
  margin-left: 50px;
}

/* The button used to open the sidebar */
.openbtn {
  font-size: 20px;
  cursor: pointer;
  padding: 10px 15px;
  border: none;
  color: #fff;
  background-color: #584e46;
}

.openbtn:hover {
  color: #ECDAC9;
}

/* Style page content - use this if you want to push the page content to the right when you open the side navigation */
#main {
  transition: margin-left .5s;
  /* If you want a transition effect */
  padding: 20px;
}

/* On smaller screens, where height is less than 450px, change the style of the sidenav (less padding and a smaller font size) */
@media screen and (max-height: 450px) {
  .sidebar {
    padding-top: 15px;
  }

  .sidebar a {
    font-size: 18px;
  }
}

/************************** product table styling *********************************/
#main-content{
  margin-left:270px;  
}
table {
  width: 100%;
  border-collapse: collapse;
  border-spacing: 0;
  box-shadow: 0 2px 15px rgba(64, 64, 64, .7);
  border-radius: 12px 12px 0 0;
  margin-bottom: 50px;
}

td,
th {
  padding: 10px 16px;
  text-align: center;
}

th {
  background-color: #584e46;
  color: #fafafa;
  font-family: 'Open Sans', Sans-serif;
  font-weight: bold;
}

tr {
  width: 100%;
  background-color: #fafafa;
  font-family: 'Montserrat', sans-serif;
}

tr:nth-child(even) {
  background-color: #eeeeee;
}


/************************ login and sign up styling  ******************************/

.card-container.card-account {
  max-width: 500px;
  padding: 30px 30px;
}

.btn {
  font-weight: 700;
  height: 36px;
  -moz-user-select: none;
  -webkit-user-select: none;
  user-select: none;
  cursor: default;
}

/*
* Card component
*/
.card-account {
  background-color: #ECDAC9;
  /* just in case there no content*/
  padding: 20px 25px 30px;
  margin: 0 auto 25px;
  margin-top: 40px;
  /* shadows and rounded borders */
  -moz-border-radius: 2px;
  -webkit-border-radius: 2px;
  border-radius: 2px;
  -moz-box-shadow: 0px 2px 2px rgba(0, 0, 0, 0.3);
  -webkit-box-shadow: 0px 2px 2px rgba(0, 0, 0, 0.3);
  box-shadow: 0px 2px 2px rgba(0, 0, 0, 0.3);
}

.profile-img-card {
  width: 96px;
  height: 96px;
  margin: 0 auto 10px;
  display: block;
  -moz-border-radius: 50%;
  -webkit-border-radius: 50%;
  border-radius: 50%;
}

/*
* Form styles
*/
.profile-name-card {
  font-size: 16px;
  font-weight: bold;
  text-align: center;
  margin: 10px 0 0;
  min-height: 1em;
}

.reauth-email {
  display: block;
  color: #404040;
  line-height: 2;
  margin-bottom: 10px;
  font-size: 14px;
  text-align: center;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
  -moz-box-sizing: border-box;
  -webkit-box-sizing: border-box;
  box-sizing: border-box;
}

.form-signin #inputEmail,
.form-signin #inputPassword {
  direction: ltr;
  height: 44px;
  font-size: 16px;
}

.form-signin input[type=email],
.form-signin input[type=password],
.form-signin input[type=text],
.form-signin button {
  width: 100%;
  display: block;
  margin-bottom: 10px;
  z-index: 1;
  position: relative;
  -moz-box-sizing: border-box;
  -webkit-box-sizing: border-box;
  box-sizing: border-box;
}

.form-signin .form-control:focus {
  border-color: #ab9787;
  outline: 0;
  -webkit-box-shadow: inset 0 1px 1px rgba(0, 0, 0, .075), 0 0 8px #8a7a6d;
  box-shadow: inset 0 1px 1px rgba(0, 0, 0, .075), 0 0 8px #8a7a6d;
}

.btn.btn-signin {

  background-color: #584e46;
  padding: 2px;
  font-weight: 700;
  font-size: 16px;
  height: 36px;
  -moz-border-radius: 3px;
  -webkit-border-radius: 3px;
  border-radius: 3px;
  border: none;
  -o-transition: all 0.218s;
  -moz-transition: all 0.218s;
  -webkit-transition: all 0.218s;
  transition: all 0.218s;
}

.btn.btn-signin:hover,
.btn.btn-signin:active,
.btn.btn-signin:focus {
  background-color: #a56a39;
}


.box {
  position: relative;
  background-color: #000;
}

.image {
  opacity: 1;
  display: block;
  max-width: 100%;
  height: auto;
  transition: .5s ease;
  backface-visibility: hidden;
  object-fit: contain;
}

.middle {
  transition: .5s ease;
  opacity: 0;
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  -ms-transform: translate(-50%, -50%);
  text-align: center;
}

.box:hover .image {
  opacity: 0.3;
}

.box:hover .middle {
  opacity: 1;
}

.text {
  background-color: #584e46;
  color: #fff;
  font-size: 16px;
  padding: 6px;
  border-radius: 5px;
}
/* *******************   cart to login icon styling   ********************* */
.cart-login-btn {
  margin: 5px;
  border-style: outset;
}

.cart-login-btn a i {
  padding: 10px;
  font-size: 30px;
  color: #584e46;
}

.cart-login-btn a i:hover {
  color: grey;
}


/* ****************************   footer  *************************** */
.footer-hover {
  color: #000;
}

.footer-hover:hover {
  color: #ECDAC9;
  text-decoration: none;
}
</style>
 <!-- nav -->
 <nav  class="navbar navbar-expand-lg navbar-light px-5" style="background-color: #3B3131;">
    
    <a class="navbar-brand ml-5" href="./index.php">
        <img src="{{ asset('storage/image/logo.png') }}" width="80" height="80" alt="Swiss Collection">
    </a>
    <p style="color:white;">Market Admin</p>
    <ul class="navbar-nav mr-auto mt-2 mt-lg-0"></ul>
    
    <div class="user-cart">  
          <a href="{{ asset('storage/image/logo.png') }}" style="text-decoration:none;">
            <i class="fa fa-user mr-5" style="font-size:30px; color:#fff;" aria-hidden="true"></i>
         </a>
            <a href="{{ asset('storage/image/logo.png') }}" style="text-decoration:none;">
                    <i class="fa fa-sign-in mr-5" style="font-size:30px; color:#fff;" aria-hidden="true"></i>
            </a>
    </div>  
</nav>

    <!-- Sidebar -->
<div class="sidebar" id="mySidebar">
<div class="side-header">
    <img src="{{ asset('storage/image/logo.png') }}" width="120" height="120" alt="Swiss Collection"> 
    <h5 style="margin-top:10px;">Market Admin</h5>
</div>

<hr style="border:1px solid; background-color:#8a7b6d; border-color:#3B3131;">
    <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">×</a>
    <a href="{{route('admin')}}" ><i class="fa fa-home"></i> Dashboard</a>
    <a href="{{route('viewCustomers')}}"><i class="fa fa-users"></i> Customers</a>
    <a href="{{route('viewCategories')}}" ><i class="fa fa-th-large"></i> Category</a>
    <a href="{{route('viewAllProduct')}}"><i class="fa fa-th"></i> Product</a>  
    <a href="{{route('viewAllRating')}}"><i class="fa fa-th"></i> Rating</a>
    <a href="{{route('viewAllOrders')}}"><i class="fa fa-list"></i> Orders</a>
  
  <!---->
</div>
 
<div id="main">
    <button class="openbtn" onclick="openNav()"><i class="fa fa-home"></i></button>
</div>

<div id="main-content">
  <h3>Variants Items</h3>
  <table class="table ">
    <thead>
      <tr>
        <th class="text-center">No</th>
        <th class="text-center">Image</th>
        <th class="text-center">Variant Size</th>
        <th class="text-center">Product Code</th>
        <th class="text-center">Stok</th>
        <th class="text-center">Price</th>
        <th class="text-center" colspan="2">Action</th>
      </tr>
    </thead>
    @php
   $i = 1;
   @endphp
    @foreach($variant as $variants)
    <tr>
      <td>{{$i}}</td>
      <td><img style="width:100px;height:100px" src="{{ asset('/storage/image/'.$variants->image) }}" alt="" srcset=""></td>
      <td>{{$variants->name}}</td>
      <td>{{$variants->sku}}</td>
      <td>{{$variants->stok}}</td>
      <td>Rp.{{number_format($variants->price)}}</td>
      <td>
        <button class="btn btn-primary"  data-toggle="modal" data-target="#myModal{{$variants->variant_id}}" >Edit</button>
      <!-- Modal -->
  <div class="modal fade" id="myModal{{$variants->variant_id}}" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Update Variants Item</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <form enctype='multipart/form-data' action="{{route('adminVariant.update')}}" method="POST">
            @csrf
            <div class="form-group">
              <label for="name">Size:</label>
              <input type="hidden" class="form-control" name="product_id" value="{{$variants->product_id}}">
              <input type="hidden" class="form-control" name="variant_id" value="{{$variants->variant_id}}">
              <input type="text" class="form-control" name="name" value="{{$variants->name}}" required>
            </div>
            <div class="form-group">
              <label for="sku">Product Code:</label>
              <input type="text" class="form-control" name="sku" value="{{$variants->sku}}" required>
            </div>
            <div class="form-group">
              <label for="price">Price:</label>
              <input type="number" class="form-control" name="price" value="{{$variants->price}}" required>
            </div>
            <div class="form-group">
              <label for="category_id">Stok:</label>
              <input type="number" class="form-control" name="stok" value="{{$variants->stok}}" required>
            </div>
            <div class="form-group">
              <label for="image">Image:</label>
              <input type="file" class="form-control" name="image">
            </div>
            <div class="form-group">
              <button type="submit" class="btn btn-secondary" name="upload" style="height:40px">Update Variant</button>
            </div>
          </form>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal" style="height:40px">Close</button>
        </div>
      </div>
      
    </div>
  </div>
      <a href="{{route('adminVariant.delete',$variants->variant_id)}}"><button class="btn btn-danger" style="height:40px">Delete</button></a></td>
      </tr>
      @php $i = $i+1 @endphp
    @endforeach
  </table>

  <!-- Trigger the modal with a button -->
  <button type="button" class="btn btn-secondary" style="height:40px" data-toggle="modal" data-target="#myModal">
    Add Variant
  </button>
  <a href="{{route('viewAllProduct')}}"><button class="btn btn-secondary" style="height:40px">Back To Products</button></a>

  <!-- Modal -->
  <div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">New Variants Item</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <form  enctype='multipart/form-data' action="{{route('adminVariant.add')}}" method="POST">
            @csrf
            <div class="form-group">
              <label for="name">Size:</label>
              @foreach($product as $products)
              <input type="hidden" class="form-control" name="product_id" value="{{$products->id}}">
              @endforeach
              <input type="text" class="form-control" name="name" value="" required>
            </div>
            <div class="form-group">
              <label for="sku">Product Code:</label>
              <input type="text" class="form-control" name="sku" value="" required>
            </div>
            <div class="form-group">
              <label for="price">Price:</label>
              <input type="number" class="form-control" name="price" value="" required>
            </div>
            <div class="form-group">
              <label for="category_id">Stok:</label>
              <input type="number" class="form-control" name="stok" value="" required>
            </div>
            <div class="form-group">
              <label for="image">Image:</label>
              <input type="file" class="form-control" name="image">
            </div>
            <div class="form-group">
              <button type="submit" class="btn btn-secondary" name="upload" style="height:40px">Add Variant</button>
            </div>
          </form>

        </div>
      </div>
      
    </div>
  </div>

  
</div>
<script src="https://code.jquery.com/jquery-3.1.1.min.js" ></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" ></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>
</body>
</html>
<script>

function openNav() {
  document.getElementById("mySidebar").style.width = "250px";
  document.getElementById("main").style.marginLeft = "250px";  
  document.getElementById("main-content").style.marginLeft = "270px";
  document.getElementById("main-content").style.marginTop = "50px";
  document.getElementById("main").style.display="none";
}

function closeNav() {
  document.getElementById("mySidebar").style.width = "0";
  document.getElementById("main").style.marginLeft= "0";  
  document.getElementById("main-content").style.marginLeft = "270px";
  document.getElementById("main").style.display="block";  
}
</script>

   