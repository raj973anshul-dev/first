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
  <link rel="stylesheet" href="css/style.css">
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
  <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div id="wrap">
      <div class="clear" style="height:5px;"></div>
      <div id="wrap2">
        <h1>Add Product</h1>
        <br>

        <div class="form-raw">
          <div class="form-name">Select Category</div>
          <div class="form-txtfld">
            <select name="category_id" id="category_add" required>
              <option value="">Select Category</option>
              @foreach($categories as $cat)
              <option value="{{ $cat->id }}">{{ $cat->name }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="clear"></div>


        <div class="form-raw">
          <div class="form-name">Select Sub Category</div>
          <div class="form-txtfld">
            <select name="sub_category_id[]" multiple id="subCategory" style="height:120px;">
              @foreach($subcategories as $sub)
              <option value="{{ $sub->id }}">{{ $sub->name }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="clear"></div>



        <div class="form-raw">
          <div class="form-name">Product Name</div>
          <div class="form-txtfld">
            <input type="text" name="name">
          </div>
        </div>

        <div class="form-name">Product Image1</div>
        <div class="form-txtfld">
          <input type="file" name="image1">
          <div class="form-name"> Image Size ( Width=560px, Height=390px ) (Product page)</div>
        </div>
      </div>
      <div class="form-raw" style="width:100%;">
        <div class="form-name">Short Description</div>
        <div class="form-txtfld">
          <textarea name="short_description"></textarea>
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
    <div id="description-row_0" class="descitem">
        <div class="form-raw">
            <div class="form-name">&nbsp;</div>
            <div class="form-txtfld">
                <input type="text" placeholder="Title" name="title[]">
            </div>
        </div>
        <div class="form-raw">
            <div class="form-name">&nbsp;</div>
            <div class="form-txtfld txtfld50">
                <input type="text" name="heading[]" placeholder="Heading">
            </div>
            <div class="form-txtfld txtfld50">
                <input type="text" name="description[]" placeholder="Description">
            </div>
            <a href="javascript:void(0);" class="delete-desc">
                <img src="images/delete.gif" alt="Delete">
            </a>
        </div>
    </div>
</div>











      <div class="clear"></div>
      <h1 style="border-bottom: 1px solid #CCC; padding-bottom: 10px; margin: 20px 0 0px 0;">Features</h1>
      <br>
      <div class="form-raw" style="width:100%;">
        <div class="form-name">Content</div>
        <div class="form-txtfld" style="width:780px;">
          <textarea style="width:100%; height:500px;" name="long_description" id="long_description">CK</textarea>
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
    <div id="pdfrow_0" class="pdfitem">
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
</div>


     




      <div class="clear"></div>
      <div class="form-raw">
        <div class="form-name">Active</div>
        <div class="form-txtfld">
          <input type="checkbox" name="active">
        </div>
        <div class="clear"></div>
      </div>
      <div class="clear"></div>
      <div class="form-raw">
        <div class="form-name">&nbsp;</div>
        <div class="form-txtfld">
          <input type="submit" class="btn" value="Submit">
        </div>
      </div>
    </div>

  </form>

  <div class="clear">&nbsp;</div>
  </div>
  <div id="wrap2">
    <table width="100%" border="0" cellspacing="0" cellpadding="0" class="admintable">
      <tr>
        <th width="53">Sr.No.</th>
        <th width="153">Category</th>
        <th width="71">Sub Category</th>
        <th width="71">Product Name</th>
        <th width="408">Short Description</th>
        <th>Full Description</th>
        <th width="49">Status</th>
        <th>Image</th>
        <th width="49">Edit</th>
        <th width="61">Remove</th>
      </tr>

      @forelse($products as $index => $product)
      <tr>
        <td>{{ $index + 1 }}</td>
        <td>{{ $product->category_name }}</td>
        <td>
  {{ $product->sub_category_names ?? '—' }}
</td>
        <td>{{ $product->product_name }}</td>
        <td>{{ $product->short_description }}</td>
        <td>{{ $product->full_description }}</td>
        <td><strong>{{ $product->active == 1 ? 'Active' : 'Inactive' }}</strong></td>
        <td>

          <img src="{{ asset($product->image1) }}" alt="{{ $product->product_name }}" width="80">


        </td>

        <td><a href="{{ route('product.edit',$product->id) }}">Edit</a></td>
        <td>
        <a href="{{ route('product.delete',$product->id) }}">Remove</a>

        </td>
      </tr>
      @empty
      <tr>
        <td colspan="9" align="center">No products found</td>
      </tr>
      @endforelse
    </table>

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
    $.ajaxSetup({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
      
    })

    $('#category_add').on('change', function() {

      var category_id = $(this).val();

      $.ajax({
        url: "{{ route('get_subcategory') }}",
        type: "POST",
        data: {
          category_id: category_id,
          _token: "{{ csrf_token() }}"
        },
        success: function(response) {

          $('#subCategory').html(response.data);
        }
      });
      
    })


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
    $(this).closest('.pdfitem').remove();
});
</script>
</body>

</html>