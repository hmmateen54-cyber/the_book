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

        <h1 class="text-center display-6">All Users</h1>
        <table class="table table-responsive table-bordered mt-4">
          <thead>
            <tr>
              <th>Id</th>
              <th>Name</th>
              <th>Email</th>
              <th>Phone</th>
              <th>Address</th>
              <th>Image</th>
              <th>Role</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            
              @foreach ($users as $u)
              <tr>
                <td>{{$u->id}}</td>
                <td>{{$u->name}}</td>
                <td>{{$u->email}}</td>
                <td>{{$u->phone}}</td>
                <td>{{$u->address}}</td>
                <td>
                  @if ($u->image == "")
                  <img style="height : 40px" class="" src="./admintheme/assets/images/profile/user-3.jpg" alt="image">
                  @else
                  <img style="height : 40px" class="" src="{{url('./authorimage' , $u->image)}}" alt="image">
                  @endif
                </td>
                <td>
                  @if ($u->usertype == "0")
                  User
                  @elseif($u->usertype == "1")
                  Author
                  @else
                  Admin
                  @endif
                </td>
                <td>
                  <a class="btn btn-sm btn-primary" href="{{url('./edit_user' , $u->id)}}">Edit</a>
                  <a onclick="return confirm('Are you sure to delete this ?')" class="btn btn-sm btn-primary" href="{{url('./delete_user' , $u->id)}}">Delete</a>
                </td>
              </tr>
              @endforeach
          </tbody>
        </table>
        {{ $users->links() }}

    </div>


  </div>

  @include('admin.script')
