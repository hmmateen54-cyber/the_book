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

        <h1 class="text-center display-6">Edit User</h1>
        <form class="my-3" action="{{url('/update_user' , $user->id)}}" method="POST" enctype="multipart/form-data">
          @csrf
        <div class="my-3">
            <input value="{{$user->name}}" type="text" name="user_name" placeholder="Author Name" class="form-control">
        </div>
        <div class="my-3">
            <input value="{{$user->email}}" type="email" name="user_email" placeholder="Author Email" class="form-control">
        </div>
        <div class="my-3">
            <input value="{{$user->phone}}" type="tel" name="user_phone" placeholder="Author Phone" class="form-control">
        </div>
        <div class="my-3">
            <input value="{{$user->address}}" name="address" placeholder="Address" class="form-control">
        </div>

        <div class="my-3">
            <label class="my-2" for="">Old Profile Image</label>
            <img src="{{url('./authorimage' , $user->image)}}" alt="">
        </div>

        <div class="my-3">
            <label class="my-2" for="">New Author Profile</label>
            <input type="file" name="image" class="form-control">
        </div>
        <div class="my-3">
            <button class="btn btn-primary">Update User</button>
        </div>
    </form>
    </div>


  </div>

  @include('admin.script')
