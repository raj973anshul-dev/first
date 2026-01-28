<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
  <meta http-equiv="content-type" content="text/html; charset=UTF-8">
  <title>AKS Machine Test</title>
  <!-- slider start -->
  <!-- slider end -->
  <style>
    select[multiple] option:checked {
      background: #0d6efd;
      color: #fff;
    }
  </style>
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
      <div class="logo"><img src="images/logo.png" border="0"></div>
      <div class="topmenu">
        <ul>
          <li><a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></li>
          <li><a href="change-password.html">Change Password</a> |</li>
          <li>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
              @csrf
            </form>

            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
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
    <ul id="qm0" class="qmmc">
      <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>

      <li><a href="#" class="qmactive">Product</a>
        <ul>
          <li><a href="{{ route('category') }}">Add Category</a></li>
          <li><a href="{{ route('sub_category') }}">Add Sub Category</a></li>

          <li><a href="{{ route('product') }}">Add Product</a></li>
        </ul>
      </li>

      <!--    
      <li><a href="#">CCTV</a>
          <ul>
          	<li><a href="product-brand.html">Add Brand</a></li>
          	<li><a href="cctv.html">Add Product</a></li>
          </ul>
      </li> -->
    </ul>
  </nav>
  <form action="{{ route('product.update',$product->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div id="wrap">
      <div class="clear" style="height:5px;"></div>
      <div id="wrap2">
        <h1>Add Product</h1>
        <br>

        <div class="form-raw">
          <div class="form-name">Select Category</div>
          <div class="form-txtfld">
            <select name="category_id" required>
              <option value="">Select Category</option>
              @foreach($categories as $cat)
<option value="{{ $cat->id }}" {{ $product->category_id==$cat->id?'selected':'' }}>
{{ $cat->name }}
</option>
@endforeach
            </select>
          </div>
        </div>
        <div class="clear"></div>

@php
$selectedSubs = DB::table('product_sub_category')
->where('product_id',$product->id)
->pluck('sub_category_id')->toArray();
@endphp
        <div class="form-raw">
          <div class="form-name">Select Sub Category</div>
          <div class="form-txtfld">
            <select name="sub_category_id[]" multiple id="subCategory" style="height:120px;">
            @foreach($subcategories as $sub)
<option value="{{ $sub->id }}" {{ in_array($sub->id,$selectedSubs)?'selected':'' }}>
{{ $sub->name }}
</option>
@endforeach
            </select>
          </div>
        </div>
        <div class="clear"></div>



        <div class="form-raw">
          <div class="form-name">Product Name</div>
          <div class="form-txtfld">
          <input type="text" name="name" value="{{ $product->name }}">
          </div>
        </div>

        <div class="form-name">Product Image1</div>
        <div class="form-txtfld">
          <input type="file" name="image1">
          <div class="form-name"> Image Size ( Width=560px, Height=390px ) (Product page)</div>
          @if($product->image1)
<br><img src="{{ asset($product->image1) }}" width="100">
@endif
        </div>
      </div>
      <div class="form-raw" style="width:100%;">
        <div class="form-name">Short Description</div>
        <div class="form-txtfld">
        <textarea name="short_description">{{ $product->short_description }}</textarea>
        </div>
      </div>

      <div class="clear"></div>
      <h1 style="border-bottom: 1px solid #CCC; padding-bottom: 10px; margin: 20px 0 0px 0;">Description</h1>
      <br>
      <div class="form-raw">
    <div class="form-name">&nbsp;</div>
    <div class="form-txtfld" style="width: 320px; text-align: right;">
        <button type="button"  onclick="adddescrow()">Add More +</button>
    </div>
</div>

<!-- Wrapper for dynamic rows -->
<div id="description-wrapper">
    <!-- First row (template) -->
    @foreach($descriptions as $desc)
    <div id="description-row_0" class="descitem">
        <div class="form-raw">
            <div class="form-name">&nbsp;</div>
            <div class="form-txtfld">
                <input type="text" placeholder="Title" name="title[]" value="{{ $desc->title }}">
                <input type="hidden" placeholder="Title" name="desstatus[]" value="descupdate">
            </div>
        </div>
        <div class="form-raw">
            <div class="form-name">&nbsp;</div>
            <div class="form-txtfld txtfld50">
                <input type="text" name="heading[]" placeholder="Heading" value="{{ $desc->heading }}">
            </div>
            <div class="form-txtfld txtfld50">
                <input type="text" name="description[]" placeholder="Description" value="{{ $desc->content }}">
            </div>
            <a href="javascript:void(0);" class="delete-desc">
                <img src="images/delete.gif" alt="Delete">
            </a>
        </div>
    </div>
    @endforeach
</div>











      <div class="clear"></div>
      <h1 style="border-bottom: 1px solid #CCC; padding-bottom: 10px; margin: 20px 0 0px 0;">Features</h1>
      <br>
      <div class="form-raw" style="width:100%;">
        <div class="form-name">Content</div>
        <div class="form-txtfld" style="width:780px;">
        <textarea name="long_description" id="long_description">
{{ $product->full_description }}
</textarea>
        </div>
      </div>
      <div class="clear"></div>
      <h1 style="border-bottom: 1px solid #CCC; padding-bottom: 10px; margin: 20px 0 0px 0;">Upload PDF</h1>
      <br>

      <div class="form-raw">
    <div class="form-name">&nbsp;</div>
    <div class="form-txtfld" style="width: 320px; text-align: right;">
        <button type="button" onclick="addPdfRow()">Add More +</button>
    </div>
</div>


      <div id="pdf-wrapper">
      @foreach($pdffile as $pdf)
    <div id="pdfrow_0" class="pdfitem">
        <div class="form-raw">
            <div class="form-name">&nbsp;</div>
            <div class="form-txtfld txtfld50">
                <input type="text" name="pdf_heading[]" placeholder="PDF heading" value="{{ $pdf->pdf_heading }}">
                <input type="hidden" placeholder="Title" name="pdfstatus[]" value="pdfupdate">
                <input type="hidden" name="pdf_id[]" value="{{ $pdf->id }}">
            </div>
            <div class="form-txtfld txtfld50">
                <input type="file" name="pdf_file[]" >
                <a href="{{ asset($pdf->pdf_file) }}" target="_blank">View</a>
            </div>
            <input type="hidden" name="pdf_delete[]" value="0">
            <a href="javascript:void(0);" class="delete-pdf">
                <img src="images/delete.gif" alt="Delete">
            </a>
        </div>
    
    </div>
    @endforeach
</div>


     




      <div class="clear"></div>
      <div class="form-raw">
        <div class="form-name">Active</div>
        <div class="form-txtfld">
        <input type="checkbox" name="active" {{ $product->active?'checked':'' }}>
        </div>
        <div class="clear"></div>
      </div>
      <div class="clear"></div>
      <div class="form-raw">
        <div class="form-name">&nbsp;</div>
        <div class="form-txtfld">
          <input type="submit" class="btn" value="Update">
        </div>
      </div>
    </div>

  </form>

  <div class="clear">&nbsp;</div>
  </div>
  <div id="wrap2">
   

    <div class="clear">&nbsp;</div>
  </div>
  <div class="clear"></div>
  <footer>
    <footer class="whitefoter">
      <div class="whitefooter-cont">
        <div style="float:left;">Copyright © AKS Machine Test. All Rights Reserved.</div>
        <a href="https://www.akswebsoft.com/" target="_blank" style="float:right;"> <img src="images/akslogo.png" alt="AKS Websoft Consulting Pvt. Ltd." title="AKS Websoft Consulting Pvt. Ltd."></a>
        <div class="clear"></div>
      </div>
    </footer>
  </footer>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>

  <script>
    CKEDITOR.replace('long_description');
  </script>

  <script>
    document.getElementById('subCategory').addEventListener('mousedown', function(e) {
      e.preventDefault();
      if (e.target.tagName === 'OPTION') {
        e.target.selected = !e.target.selected;
      }
    });
  </script>



  <script>
  // Make function global for onclick
  function adddescrow() {
      const rowindex = $('.descitem').length;

      const newrow = `
      <div id="description-row_${rowindex}" class="descitem">
          <div class="form-raw">
              <div class="form-name"> &nbsp;</div>
              <div class="form-txtfld">
                  <input type="text" placeholder="Title" name="title[]">
                  
              </div>
          </div>
          <div class="form-raw">
              <div class="form-name">&nbsp;</div>
              <div class="form-txtfld txtfld50"><input type="text" name="heading[]" placeholder="Heading"></div>
              <div class="form-txtfld txtfld50"><input type="text" name="description[]" placeholder="Description"></div>
              <a href="javascript:void(0);" class="delete-desc"><img src="images/delete.gif" alt="Delete"></a>
          </div>
      </div>
      `;

      // Append to wrapper
      $('#description-wrapper').append(newrow);
  }

  // Delete dynamically added rows
  $(document).on('click', '.delete-desc', function(){
      $(this).closest('.descitem').remove();
  });



function addPdfRow() {
  const index = $('.pdfitem').length;
    const newrow = `
    <div id="pdfrow_${index}" class="pdfitem">
        <div class="form-raw">
            <div class="form-name">&nbsp;</div>
            <div class="form-txtfld txtfld50">
                <input type="text" name="pdf_heading[]" placeholder="PDF heading">
            </div>
            <div class="form-txtfld txtfld50">
                <input type="file" name="pdf_file[]">
            </div>
            <a href="javascript:void(0);" class="delete-pdf">
                <img src="images/delete.gif" alt="Delete">
            </a>
        </div>
    </div>
    `;
    $('#pdf-wrapper').append(newrow);
}

// Delete PDF row
$(document).on('click', '.delete-pdf', function () {
    const row = $(this).closest('.pdfitem');
    const deleteInput = row.find('input[name="pdf_delete[]"]');
    
    // Agar existing PDF hai (pdf_id present)
    if (deleteInput.length) {
        deleteInput.val(1); // mark for deletion
        row.hide(); // hide row from user
    } else {
        row.remove(); // agar new added row, remove directly
    }
});

</script>
</body>

</html>