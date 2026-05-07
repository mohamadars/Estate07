<base href="/public">
@include('front.header')

<main class="main">

    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
        <div class="heading">
            <div class="container">
                <div class="row d-flex justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1> اضافة مكتب عقاري</h1>
                        <p class="mb-0">
                            منصة العقارات السوري يرحب بكم ، ويقدم لأصحاب المكاتب امكانية الاشتراك بالمنصة ضمن باقات
                            الاشنراك حسب التالي </p>
                        <h2>الاشتراك لمدة {{$regtype}} شهر</h2>
                    </div>


                </div>
                <form  action="{{ url('/add_office_data') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <!-- start  add office -->
                    <div class="row gy-5">
                        <div class="col-lg-3 col-md-4 m-5" data-aos="fade-up" data-aos-delay="100">
                          <h2>
                            يرجى تحديد بدء الاشتراك 
                          </h2>
                                <div class="form-group">
                        

                                    <input type="hidden" name="o_regtype" value={{$regtype}}>
                                    <label for="start_date">Start Date:</label>
                                    <input type="date" class="form-control" name="start_date"
                                        placeholder="Enter title" id="title">
                                </div>
<br>
                                <button type="submit" style="width:100%;" class="btn btn-primary mb-5">اشترك الان </button>

                            @if($regtype==3)
                            <img src="front/assets/img/moth3.png" class="img-fluid" alt="">
                            @elseif($regtype==6)
                            <img src="front/assets/img/moth2.png" class="img-fluid" alt="">

                            @else
                            <img src="front/assets/img/yearly.png" class="img-fluid" alt="">

                            @endif
                        </div>
                        <div class="col-lg-6 col-md-6" data-aos="fade-up" data-aos-delay="100">
                            <div class="member">
                                <h1>اضافة مكتب </h1>


                                <div class="form-group">
                                    <input type="hidden" name="de_type" value={{$regtype}}>
                                    <label for="title">الاسم:</label>
                                    <input type="text" class="form-control" name="de_title"
                                        placeholder="Enter title" id="title">
                                </div>
                                <div class="form-group">
                                    <label for="title">المالك:</label>
                                    <input type="text" class="form-control" name="de_owner"
                                        placeholder="Enter Owner" id="title">
                                </div>
                                <div class="form-group">
                                    <label for="title">الموبايل:</label>
                                    <input type="text" class="form-control" name="de_phone"
                                        placeholder="Enter Mobile" id="title">
                                </div>
                                <div class="form-group">
                                    <label for="title">البريد:</label>
                                    <input type="text" class="form-control" name="de_email"
                                        placeholder="Enter Email" id="title">
                                </div>


                                <div class="form-group">
                                    <label for="title">العنوان:</label>
                                    <input type="text" class="form-control" name="de_address"
                                        placeholder="Enter address" id="title">
                                </div>
                                <div class="form-group">
                                    <label for="title">وصف المكتب:</label>
                                    <input type="text" class="form-control" name="de_desc"
                                        placeholder="Enter Desc" id="title">
                                </div>

                               <div class="form-group">
                                    <label for="image">صورة :</label>
                                  <input type="file" name="de_image" class="form-control">
                                </div>





                                <br>
                                <br>



  </form>
                                <!-- end -->


                            </div>
                        </div>

                    </div><!-- End Page Title -->
              
                <!-- Agents Section -->
                <section id="agents" class="agents section">

                    <div class="container">

                        <div class="row gy-5">
                            <div class="col-lg-3 col-md-3" data-aos="fade-up" data-aos-delay="100">
                            </div>
                            <div class="col-lg-6 col-md-6" data-aos="fade-up" data-aos-delay="100">
                                <div class="member">


                                </div>
                            </div><!-- End Team Member -->



                        </div>

                    </div>

                </section><!-- /Agents Section -->


</main>
@include('front.footer')