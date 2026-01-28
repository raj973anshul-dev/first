<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="content-type" content="text/html; charset=UTF-8">
<title>AKS Machine Test</title>
<!-- slider start -->
<!-- slider end -->
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
<!--[if lt IE 9]>
<script type="text/javascript" src="html5.js"></script>
<![endif]-->
<!--[if lt IE 7.]>
<script defer type="text/javascript" src="pngfix1.js"></script>
<![endif]-->

<!-- Menu start --------------->
<link href="{{ asset('menu/quickmenu0.css') }}" rel="stylesheet" type="text/css" media="screen" />
<script type="text/javascript" src="{{ asset('menu/quickmenu0.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Menu End --------------->
</head>
<body>
<header>
  <div id="wrap">
       <div class="logo"><img src="{{ asset('images/logo.png') }}" border="0"></div>
      <ul>
        <li><a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></li>
        <li><a href="change-password.html">Change Password</a>&nbsp;|</li>
        <li>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <a href="{{ route('logout') }}"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
       <img src="{{ asset('images/logout.png') }}" width="16" height="16" style="vertical-align: middle;">
       &nbsp;&nbsp;Logout
    </a>
</li>
      </ul>
      <div class="clear"></div>
    </div>
    <div class="clear"></div>
  </div>
  <div class="clear"></div>
</header>
  <nav>
    <ul id="qm0" class="qmmc" >
    <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
      <li><a href="#">Product</a>
          <ul>
          <li><a href="{{ route('category') }}">Add Category</a></li>
            <li><a href="{{ route('sub_category') }}">Add  Sub Category</a></li>
          	
          	<li><a href="{{ route('product') }}">Add Product</a></li>
          </ul>
      </li>    
     <!--  <li><a href="#">CCTV</a>
          <ul>
          	<li><a href="product-brand.html">Add Brand</a></li>
          	<li><a href="cctv.html">Add Product</a></li>
          </ul>
      </li> -->
    </ul>
  </nav>
  
<div id="wrap">
  <div class="clear" style="height:5px;"></div>
  <div id="wrap2">
    <h1>Add Category</h1>
    <br>
    <form action="{{ route('category.store') }}" method="POST">
   @csrf
   <div class="form-raw">
      <div class="form-name">Category Name</div>
      <div class="form-txtfld">
        <input type="text" name="category">
      </div>
    </div>
      <div class="clear"></div>
    </div>
    <div class="clear"></div>    
    <div class="form-raw">
      <div class="form-name">Active</div>
      <div class="form-txtfld">
        <input type="checkbox" name="active">
      </div>      
      <div class="clear"></div>
    </div>
        
    <div class="form-raw">
      <div class="form-name">&nbsp;</div>
      <div class="form-txtfld" style="width:290px;">
        <input type="submit" class="btn" value="Submit">
      </div>
    </div>
   </form>
  </div>
  <div class="clear">&nbsp;</div>
</div>
<div id="wrap3">
<table width="100%" border="0" cellspacing="0" cellpadding="0" class="admintable">
    <thead>
        <tr>
            <th width="59" align="left" valign="middle">Sr.No.</th>
            <th width="752" align="left" valign="middle">Category Name</th>
            <th width="77" align="left" valign="middle">Status</th>
            <th width="54" align="left" valign="middle">Edit</th>
            <th width="71" align="left" valign="middle">Remove</th>
        </tr>
    </thead>
    <tbody>
        @foreach($categories as $index => $category)
        <tr>
            <td align="left" valign="top">{{ $index + 1 }}</td>
            <td align="left" valign="top">{{ $category->name }}</td>
            <td align="left" valign="top">
                <strong>{{ $category->active == 1 ? 'Active' : 'Inactive' }}</strong>
            </td>
            <td align="left" valign="top">
            <a href="{{ route('category.edit', $category->id) }}">Edit</a>
            </td>
            <td align="center" valign="top">
               
                  <a href="{{ route('category.delete',$category->id) }}">Remove</a>
              
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

  <div class="clear">&nbsp;</div>
</div>
<div class="clear"></div>
<footer>
  <footer class="whitefoter">
    <div class="whitefooter-cont">
      <div style="float:left;">Copyright © AKS Machine Test. All Rights Reserved.</div>      
           <a href="https://www.akswebsoft.com/" target="_blank" style="float:right;">
                <img src="images/akslogo.png" alt="AKS Websoft Consulting Pvt. Ltd." title="AKS Websoft Consulting Pvt. Ltd."></a>
      
      <div class="clear"></div>
    </div>
  </footer>
</footer>


@if(session('success') || session('error'))
<script>
    Swal.fire({
        icon: "{{ session('error') ? 'error' : 'success' }}",
        title: "{{ session('error') ? 'Error' : 'Success' }}",
        text: "{{ session('error') ?? session('success') }}",
        // showConfirmButton: false,
        timer: 5000
    });
</script>
@endif




</body>
</html>