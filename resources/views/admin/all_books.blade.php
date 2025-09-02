@include('admin.header')


  <!--  Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">

    <!-- Sidebar Start -->
    @include('admin.sidebar')

    <!--  Sidebar End -->
    <!--  Main wrapper -->
    <div class="body-wrapper">
      <!--  Header Start -->
    @include('admin.navbar')
      <!--  Header End -->

      <div class="container-fluid bg-white">

        <h1 class="text-center display-6">All Books</h1>
        <div class="mt-3">
          <input id="inp" type="text" class="form-control" placeholder="Search Here">
        </div>
        <div class="table-responsive">
        <table class="table table-bordered mt-4">
          <thead>
            <tr>
              <th>Id</th>
              <th>Title</th>
              <th>Description</th>
              <th>Price</th>
              <th>Author</th>
              <th>Cover Image</th>
              <th>File</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($books as $b)
              <tr>
                <td>{{$b->id}}</td>
                <td>{{$b->b_title}}</td>
                <td>{{$b->b_desc}}</td>
                <td>{{$b->price}}</td>
                <td>{{$b->b_author}}</td>
                <td><img style="height : 60px" src="{{url('./bookimage' , $b->b_image )}}" alt=""></td>
                <td><a href="{{url('./bookfile' , $b->b_file)}}" target="_blank" class="btn btn-primary">Read Book</a></td>
                <td class="d-flex gap-1"><a href="" class="btn btn-sm btn-primary">Edit</a> <a href="" class="btn btn-sm btn-primary">Delete</a></td>
              </tr>
            @endforeach
          </tbody>
        </table>
        </div>

    </div>


  </div>

  @include('admin.script')

  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

  <script>
    $(document).ready(function() {
      $('#inp').on('keyup', function() {
        let inp = $('#inp').val().toUpperCase();
        //console.log(inp);
        $('table tbody tr').filter(function() {
          $(this).toggle($(this).text().toUpperCase().indexOf(inp) > -1)
        })
      })
    })
  </script>
