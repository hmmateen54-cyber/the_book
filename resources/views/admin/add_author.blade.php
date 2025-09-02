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

        <h1 class="text-center display-6">Add Author</h1>
        <form class="my-3" action="/upload_author" method="POST" enctype="multipart/form-data">
          @csrf
        <div class="my-3">
            <input type="text" name="author_name" placeholder="Author Name" class="form-control">
        </div>
        <div class="my-3">
            <input type="email" name="author_email" placeholder="Author Email" class="form-control">
        </div>
        <div class="my-3">
            <input type="tel" name="author_phone" placeholder="Author Phone" class="form-control">
        </div>
        <div class="my-3">
            <textarea name="address" rows="4" placeholder="Address" class="form-control"></textarea>
        </div>
        <div class="my-3">
            <label class="my-2" for="">Author Profile</label>
            <input type="file" name="image" class="form-control">
        </div>
        <div class="my-3">
            <button class="btn btn-primary">Add Author</button>
        </div>
    </form>
    </div>


  </div>

  @include('admin.script')