@include('author.header')
<!--  Body Wrapper -->
@include('author.sidebar')
  
    
<div class="body-wrapper">

@include('author.navbar')
      
    <div class="container-fluid bg-white">

<h1 class="text-center display-6">Add book</h1>

<form action="/upload_book" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="my-3">
        <input class="form-control " name="b_title" type="text" placeholder="Book Title">
    </div>
    <div class="my-3">
        <input class="form-control " name="b_desc" type="text" placeholder="Book Description">
    </div>
    <div class="my-3">
        <input class="form-control " name="b_price" type="text" placeholder="Book Price">
    </div>
    <div class="my-3">
        <label for="">Book Cover Photo</label>
        <input class="form-control " type="file" name="b_image">
    </div>
    <div class="my-3">
        <label for="">Book PDF File</label>
        <input class="form-control " type="file" name="b_file">
    </div>
    <div class="my-3">
        <button class="btn btn-primary">Add Book</button>
    </div>
</form> 
        



@include('author.footer')
@include('author.script')