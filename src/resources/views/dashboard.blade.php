<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Menu with jQuery</title>
<!-- csrf token -->
<meta name="csrf-token" content="{{ csrf_token() }}">

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" 
integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="{{ asset('assest/css/my-style.css') }}">

<style>
body {
  font-family: Arial, sans-serif;
  margin: 0;
  background: #f9f9f9;
}

.top-menu-bar {
  background: white;
  border-bottom: 1px solid #ccc;
  display: flex;
  justify-content: space-between;
  align-items: center;
  height: 45px;
  padding: 0 10px; /* একটু কমানো হয়েছে */
}

.left-section {
  display: flex;
  align-items: center;
}

.logo {
  width: 28px;   /* সামান্য ছোট */
  height: 28px;
  margin-right: 6px;  /* কমানো হয়েছে */
  cursor: pointer;
}

.menu-items {
  display: flex;
  align-items: center;
}

.siteMenuTitle{
  padding: 0px 8px;   /* 👈 Gap কমানো হয়েছে */
  cursor: pointer;
  color: #444;
  font-size: 14px;
     margin-top: -13px;
    position: fixed;
}

.menu-item {
  position: relative;
  padding: 0px 8px;   /* 👈 Gap কমানো হয়েছে */
  cursor: pointer;
  color: #444;
  font-size: 14px;
  margin-top: 20px;
}

.menu-item:hover {
  background: #e8f0fe;
  border-radius: 10%;
  
  
  /* border: 2px solid #ccc; */
}

/* Dropdown */
.dropdown-menu {
  position: absolute;
  top: 100%;
  left: 0;
  background: white;
  border: 1px solid #ccc;
  min-width: 200px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.15);
  display: none;
  padding: 5px 0;
  margin: 0;
  border-radius: 6px;
}

.dropdown-menu li {
  list-style: none;
  padding: 8px 15px;
  cursor: pointer;
  color: #444;
}

.dropdown-menu li:hover {
  background: #e8f0fe;
  
}

.dropdown-menu li.disabled {
  color: #aaa;
  cursor: not-allowed;
}

.active-menu {
  background: #e8f0fe;
  border-radius: 10%;
}

.green-circle-right {
  width: 28px;
  height: 28px;
  background: #00c853;
  border-radius: 50%;
  border: 2px solid #ccc;
  box-shadow: 0 0 6px #00c853aa;
}
</style>

</head>

<body>

<div class="top-menu-bar">

  <div class="left-section">

    <img src="https://ssl.gstatic.com/docs/documents/images/kix-favicon7.ico" 
         class="logo" id="logoBtn">

    <div class="menu-items">

     <div class="siteMenuTitle">

   

   </div>


      <div class="menu-item"><a href="">Dashboard</a></div>

        <div class="menu-item" id="patients-menu">
             Medicines
            <ul class="dropdown-menu">
              <li><a href="{{ route('productcategory.index') }}">Product Category</a></li>
               <li><a href="{{ route('product.index') }}">Product</a></li>
               
              
              
            </ul>
        </div> 

        <!-- <div class="menu-item">Diagnostic</div> -->
        <div class="menu-item 
       
         id="settings-menu">
          Categories
         <ul class="dropdown-menu">
          <li><a href="">Add Category</a></li>
          <li><a href="">All Categories</a></li>
          </ul>
        </div>

        <div class="menu-item" id="supliers-menu">
          Suppliers
         <ul class="dropdown-menu">
           <li>Add Suppliers</li>
           <li><a href="{{ route('supplier.index') }}">Add Suppliers</a></li>
           <li>Suppliers List</li>
          </ul>
        </div>

         <div class="menu-item" id="purchases-menu">
          Purchase
         <ul class="dropdown-menu">
           <li>Add Purchase</li>
           <li>Purchase List</li>
          </ul>
        </div>  

         <div class="menu-item" id="sales-menu">
          Sales
         <ul class="dropdown-menu">
           <li>New Sale</li>
           <li>Sales List</li>
           <li>Invoice</li>
          </ul>
        </div> 

         <div class="menu-item" id="Reports-menu">
            Reports
         <ul class="dropdown-menu">
           <li>Daily Sales Report</li>
           <li>Monthly Profit</li>
           <li>Stock Report</li>
        </div> 

       
      <!-- <div class="menu-item">Settings & Security</div> -->
        <div class="menu-item 
       
         id="settings-menu">
          Settings & Security
         <ul class="dropdown-menu">
           <li><a href="">Configuration</a></li>
           <li>Hospital Profile</li>
           <li>Departments</li>
           <li>Roles & Permissions</li>
           <li>System Settings</li>
          </ul>
        </div>
        
    </div>
  </div>

  <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
    style="width:28px; height:28px; float:right">
    <i class="bi bi-person-fill fs-4"></i>
  </div>

<!-- <div class="green-circle-right"></div> -->
 <!-- ================= CONTENT SECTION ================= -->


</div>

<div class="container mt-4">
    @yield('content')
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<script src="{{ asset('assest/js/my-script.js') }}"></script>

<!-- 🔥🔥🔥 GLOBAL AJAX CSRF SETUP -->
<script>
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': document
            .querySelector('meta[name="csrf-token"]')
            .getAttribute('content')
    }
});

</script>

<script>

$(document).ready(function(){

  $("#patients-menu, #logoBtn").click(function(e){
    e.stopPropagation();
    $("#patients-menu .dropdown-menu").toggle();
  });

  $("#diagnostic-menu ").click(function(e){
    e.stopPropagation();
    $("#diagnostic-menu .dropdown-menu").toggle();
  });

   $("#accounts-menu ").click(function(e){
    e.stopPropagation();
    $("#accounts-menu .dropdown-menu").toggle();
  });

  $("#reports-menu ").click(function(e){
    e.stopPropagation();
    $("#reports-menu .dropdown-menu").toggle();
  });

  $("#settings-menu ").click(function(e){
    e.stopPropagation();
    $("#settings-menu .dropdown-menu").toggle();
  });

  $(document).click(function(){
    $(".dropdown-menu").hide();
  });


  $(".menu-item").hover(
  function(){ // hover in
    $(this).find(".dropdown-menu").stop(true,true).slideDown(150);
  },
  function(){ // hover out
    $(this).find(".dropdown-menu").stop(true,true).slideUp(150);
  }
);

});





</script>
@stack('scripts')
</body>
</html>