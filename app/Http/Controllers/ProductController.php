<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Description;
use App\Models\Product;
use App\Models\ProductPdf;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function category(){
        $categories = Category::all();
        return view('admin.add_category',compact('categories'));
    }


    public function Category_Store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'category' => 'required|string|max:255',
        ]);

        $existingCategory = Category::where('name', $request->category)->first();

        if ($existingCategory) {
            return redirect()->back()->with('error', 'Category already exists');
        }
        Category::create([
            'name' => $request->category,
            'active' => $request->has('active') ? 1 : 0
        ]);

        return redirect()->back()->with('success', 'Category added successfully');
    }


    public function category_edit($id)
{
    $category = Category::findOrFail($id);
    $categories = Category::all();

    return view('admin.category_edit', compact('category','categories'));
}


public function Category_Update(Request $request, $id)
{
    $request->validate([
        'category' => 'required|string|max:255',
    ]);

    $category = Category::findOrFail($id);
    $category->update([
        'name' => $request->category,
        'active' => $request->has('active') ? 1 : 0,
    ]);

    return redirect()->route('category')->with('success','Category updated successfully');
}


public function Category_Delete($id)
{

    SubCategory::where('category_id', $id)->delete();

    Category::where('id', $id)->delete();

    return redirect()->back()->with('success','Category deleted successfully');
}



    public function SubCategory()
    {
        $categories = Category::where('active', 1)->get(); 

        $sub_categories = SubCategory::join('categories', 'sub_categories.category_id', '=', 'categories.id')
    ->select('sub_categories.*', 'categories.name as category_name') 
    ->get();
        return view('admin.add_sub_category', compact('categories','sub_categories'));
    }

    // Store Sub Category
    public function SubCategory_Store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
        ]);

        SubCategory::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'active' => $request->has('active') ? 1 : 0
        ]);

        return redirect()->back()->with('success', 'Sub Category added successfully');
    }

    public function sub_category_edit($id)
{
    $subcategory = SubCategory::findOrFail($id);
    $categories = Category::where('active', 1)->get();

    return view('admin.sub_category_edit', compact('subcategory', 'categories'));
}

public function sub_category_update(Request $request, $id)
{
    $subcategory = SubCategory::findOrFail($id);

    $subcategory->category_id = $request->category_id;
    $subcategory->name = $request->name;
    $subcategory->active = $request->has('active') ? 1 : 0;

    $subcategory->save();

    return redirect()->route('sub_category')->with('success', 'Sub Category Updated Successfully');
}

public function sub_category_delete($id)
{
    SubCategory::where('id', $id)->delete();

    return redirect()->back()->with('success', 'Sub Category Deleted Successfully');
}



  public function get_subcategory(Request $request)
    {
        $category_id = $request->category_id;
        $subcategories = SubCategory::where('category_id', $category_id)->get();

        $options = '<option value="">Select Sub Category</option>';
         foreach ($subcategories as $subcategory) {
            $options.= '<option value="' . $subcategory->id . '">' . $subcategory->name . '</option>';          
         }
         return response()->json(['data' => $options]);
      
  }





    public function Product()
    {
      
        $categories = Category::where('active', 1)->get();
        $subcategories = SubCategory::where('active', 1)->get(); 
        $products = DB::table('products')
    ->join('categories', 'products.category_id', '=', 'categories.id')
    ->leftJoin('product_sub_category', 'products.id', '=', 'product_sub_category.product_id')
    ->leftJoin('sub_categories', 'product_sub_category.sub_category_id', '=', 'sub_categories.id')
    ->select(
        'products.id',
        'products.name as product_name',
        'products.short_description',
        'products.full_description',
        'products.active',
        'products.image1',
        'categories.name as category_name',
        DB::raw("GROUP_CONCAT(sub_categories.name, ', ') as sub_category_names")
    )
    ->groupBy(
        'products.id',
        'products.name',
        'products.short_description',
        'products.full_description',
        'products.active',
        'products.image1',
        'categories.name'
    )
    ->get();


        return view('admin.product', compact('categories', 'subcategories','products'));
    }



    
    public function Product_Store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'image1' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'short_description' => 'nullable|string',
            'long_description' => 'nullable|string',
        ]);

      
        $product = new Product();
        $product->category_id = $request->category_id;
        $product->name = $request->name;
        $product->short_description = $request->short_description;
        $product->full_description = $request->long_description;
        $product->active = $request->active;

        if ($request->hasFile('image1')) {
            $file = $request->file('image1');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('products'), $filename);
            $product->image1 = 'products/' . $filename;
        }

        $product->save();

        foreach ($request->sub_category_id as $subCatId) {
            DB::table('product_sub_category')->insert([
                'product_id' => $product->id,
                'sub_category_id' => $subCatId
            ]);
        }
        


        $titles = $request->title;
        $headings = $request->heading;
        $descriptions = $request->description;

        if ($titles) {
            foreach ($titles as $index => $title) {
                if (!empty($title)) {
                    Description::create([
                        'product_id' => $product->id,
                        'title' => $title,
                        'heading' => $headings[$index] ?? null,
                        'content' => $descriptions[$index] ?? null,
                    ]);
                }
            }
        }

        $pdf_headings = $request->pdf_heading;
        if ($request->pdf_file) {
            $pdf_files = $request->pdf_file;
            foreach ($pdf_files as $index => $pdf_file) {
                if ($pdf_file) {
                    $filename = time() . '_' . $pdf_file->getClientOriginalName();
                    $pdf_file->move(public_path('pdfs'), $filename);

                    ProductPdf::create([
                        'product_id' => $product->id,
                        'pdf_heading' => $pdf_headings[$index] ?? null,
                        'pdf_file' => 'pdfs/' . $filename,
                    ]);
                }
            }
        }

        

        return redirect()->back()->with('success', 'Product saved successfully!');
    }


    public function product_edit(Request $request,$id)
    {
        // dd($id);
        $product = Product::where('id',$id)->first();
        $categories = Category::all();
        $subcategories = SubCategory::all();

        $descriptions=Description::where('product_id',$product->id)->get();
        // dd($descriptions);
        
        $pdffile=ProductPdf::where('product_id',$product->id)->get();
        return view('admin.product_edit', compact('product', 'categories', 'subcategories','descriptions','pdffile'));
    }



    public function Product_Update(Request $request, $id)
{
    // dd($request->all());
    $request->validate([
        'category_id' => 'required|exists:categories,id',
        'name' => 'required|string|max:255',
        'image1' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'short_description' => 'nullable|string',
        'long_description' => 'nullable|string',
    ]);

    $product = Product::findOrFail($id);

    // Basic product update
    $product->category_id = $request->category_id;
    $product->name = $request->name;
    $product->short_description = $request->short_description;
    $product->full_description = $request->long_description;
    $product->active = $request->has('active') ? 1 : 0;

    // Image update
    if ($request->hasFile('image1')) {
        if ($product->image1 && file_exists(public_path($product->image1))) {
            unlink(public_path($product->image1));
        }
        $file = $request->file('image1');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('products'), $filename);
        $product->image1 = 'products/' . $filename;
    }

    $product->save();

    if ($request->sub_category_id) {
        DB::table('product_sub_category')->where('product_id', $product->id)->delete();
        foreach ($request->sub_category_id as $subCatId) {
            DB::table('product_sub_category')->insert([
                'product_id' => $product->id,
                'sub_category_id' => $subCatId
            ]);
        }
    }

    $titles = $request->title;
    $headings = $request->heading;
    $descriptions = $request->description;

    if ($titles) {
        Description::where('product_id', $product->id)->delete();

        foreach ($titles as $index => $title) {
            if (!empty($title)) {
                Description::create([
                    'product_id' => $product->id,
                    'title' => $title,
                    'heading' => $headings[$index] ?? null,
                    'content' => $descriptions[$index] ?? null,
                ]);
            }
        }
    }

  

    $pdf_headings = $request->pdf_heading ?? [];
    $pdf_files = $request->file('pdf_file') ?? [];
    $pdf_ids = $request->pdf_id ?? [];
    $pdf_delete = $request->pdf_delete ?? [];
    
    foreach ($pdf_headings as $index => $heading) {
        // Check if row is marked for deletion
        if (isset($pdf_delete[$index]) && $pdf_delete[$index] == 1 && isset($pdf_ids[$index])) {
            $pdf = ProductPdf::find($pdf_ids[$index]);
            if ($pdf) {
                // delete file
                if ($pdf->pdf_file && file_exists(public_path($pdf->pdf_file))) {
                    unlink(public_path($pdf->pdf_file));
                }
                $pdf->delete();
            }
            continue; // skip update/create
        }
    
        // update or create logic here...
        if (isset($pdf_ids[$index]) && $pdf_ids[$index]) {
            $pdf = ProductPdf::find($pdf_ids[$index]);
            $data = ['pdf_heading' => $heading];
            if (isset($pdf_files[$index]) && $pdf_files[$index]) {
                if ($pdf->pdf_file && file_exists(public_path($pdf->pdf_file))) {
                    unlink(public_path($pdf->pdf_file));
                }
                $file = $pdf_files[$index];
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('pdfs'), $filename);
                $data['pdf_file'] = 'pdfs/' . $filename;
            }
            $pdf->update($data);
        } else {
            // new file create
            if (isset($pdf_files[$index]) && $pdf_files[$index]) {
                $file = $pdf_files[$index];
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('pdfs'), $filename);
                ProductPdf::create([
                    'product_id' => $product->id,
                    'pdf_heading' => $heading,
                    'pdf_file' => 'pdfs/' . $filename,
                ]);
            }
        }
    }
    

    return redirect()->back()->with('success', 'Product updated successfully!');
}


public function product_delete($id)
{
    // dd('ll');
    $product = Product::findOrFail($id);


    if ($product->image1 && file_exists(public_path($product->image1))) {
        unlink(public_path($product->image1));
    }

  
    $pdfs = ProductPdf::where('product_id', $product->id)->get();
    foreach ($pdfs as $pdf) {
        if ($pdf->pdf_file && file_exists(public_path($pdf->pdf_file))) {
            unlink(public_path($pdf->pdf_file));
        }
        $pdf->delete();
    }


    Description::where('product_id', $product->id)->delete();


    DB::table('product_sub_category')
    ->where('product_id', $product->id)
        ->delete();

    // delete product
    $product->delete();

    return redirect()->back()->with('success', 'Product deleted successfully');
}



}
