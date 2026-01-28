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
<!-- Menu End --------------->
</head>
<body>
<header>
  <div id="wrap">
       <div class="logo"><img src="{{ asset('images/logo.png') }}" border="0"></div>
    <div class="topmenu">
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
    <h1>Add Sub Category</h1>
    <br>

    <form action="{{ route('sub_category.store') }}" method="POST">
        @csrf

        <div class="form-raw">
            <div class="form-name">Select Category</div>
            <div class="form-txtfld">
                <select name="category_id" required>
                    <option value="">Select Option</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="clear"></div>

        <div class="form-raw">
            <div class="form-name">Sub Category Name</div>
            <div class="form-txtfld">
                <input type="text" name="name"  required>
            </div>
        </div>
        <div class="clear"></div>

        <div class="form-raw">
            <div class="form-name">Active</div>
            <div class="form-txtfld">
                <input type="checkbox" name="active" >
            </div>
        </div>
        <div class="clear"></div>

        <div class="form-raw">
            <div class="form-name">&nbsp;</div>
            <div class="form-txtfld" style="width:290px;">
                <input type="submit" class="btn" value="Submit">
            </div>
        </div>
    </form>
<div id="wrap3">
<table width="100%" border="0" cellspacing="0" cellpadding="5" class="admintable">
    <thead>
        <tr>
            <th width="59">Sr.No.</th>
            <th>Category Name</th>
            <th>Sub Category Name</th>
            <th width="77">Status</th>
            <th width="54">Edit</th>
            <th width="71">Remove</th>
        </tr>
    </thead>
    <tbody>
        @foreach($sub_categories as $index => $sub)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $sub->category_name }}</td>
            <td>{{ $sub->name }}</td>
            <td><strong>{{ $sub->active == 1 ? 'Active' : 'Inactive' }}</strong></td>
            <td>
            <a href="{{ route('sub_category.edit', $sub->id) }}">Edit</a>
            </td>
            <td align="center">
                
            <a href="{{ route('sub_category.delete', $sub->id) }}">Remove</a>
               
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
</body>
</html>