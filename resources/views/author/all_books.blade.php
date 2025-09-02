@include('author.header')
<!--  Body Wrapper -->
@include('author.sidebar')
  
    
<div class="body-wrapper">

@include('author.navbar')
      
    <div class="container-fluid bg-white">

<h1 class="text-center display-6">All Books</h1>
<div class="container my-3">
<table class="table table-bordered ">
    <thead>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Description</th>
            <th>Price</th>
            <th>Cover Image</th>
            <th>PDF FILE</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($books as $b)
        <tr>
            <td>{{$b->id}}</td>
            <td>{{$b->b_title}}</td>
            <td>{{$b->b_desc}}</td>
            <td>{{$b->price}}</td>
            <td><img style="height : 60px" src="{{url('./bookimage' , $b->b_image)}}" alt=""></td>
            <td><a target="_blank" href="{{url('./bookfile' , $b->b_file)}}" class="btn btn-primary btn-sm">Read Book</a></td>
            <td><a class="btn btn-primary btn-sm" href="">Edit</a> <a class="btn btn-primary btn-sm" href="">Delete</a> </td>
        </tr>
        @endforeach
    </tbody>
</table>
</div> 
        



@include('author.footer')
@include('author.script')