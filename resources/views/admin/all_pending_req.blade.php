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

        <h1 class="text-center display-6">All Pending Requests</h1>
        <table class="table table-bordered mt-4">
          <thead>
            <tr>
              <th>Id</th>
              <th>User Name</th>
              <th>Book Id</th>
              <th>Book Price</th>
              <th>Book Author</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($books_req as $br)
            <tr>
                <td>{{$br->id}}</td>
                <td>{{$br->username}}</td>
                <td>{{$br->book_id}}</td>
                <td>{{$br->book_price}}</td>
                <td>{{$br->book_author}}</td>
                <td>{{$br->req_status}}</td>
                <td><a href="{{url('/app_req' , $br->id)}}" class="btn btn-sm btn-primary">Approved</a> <a href="{{url('/can_req' , $br->id)}}" class="btn btn-sm btn-primary">Canceled</a></td>
              </tr>
            @endforeach
          </tbody>
        </table>
        

    </div>


  </div>

  @include('admin.script')
