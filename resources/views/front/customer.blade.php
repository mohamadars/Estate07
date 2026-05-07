<base href="/public">
@include('front.header')

<main class="main">

    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
        <div class="heading">
            <div class="container">
                <div class="row d-flex justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1>صفحة السيد : {{Auth::user()->name}}</h1>

                    </div>
                </div>
            </div>
        </div>

    </div><!-- End Page Title -->
    <!-- Real Estate Section -->
    <section id="real-estate" class="real-estate section">

        <div class="container">
            <div class="row gy-2">
                @if(Auth::user()->usertype>2){
                <!-- customer info -->
                <div class="col-md-4">
                    <img src="de_images/add_office.jpg" alt="">

                </div>
                <!-- customer order -->
                <div class="col-md-8">
                    <table class="table table-striped">
                        <tr>

                            <th>office</th>
                            <th>Register</th>
                            <th>Start</th>
                            <th>End</th>
                            <th>Status</th>
                            <th>Paid</th>
<!--                             <th>Make payment</th>
 -->                            <th>Delete </th>
                        </tr>
                        @foreach($of_data as $order)
                        <tr>



                            <td>{{$order->o_name}}</td>

                            <td>{{$order->o_regtype}}</td>

                            <td>{{$order->o_start}}</td>
                            <td>{{$order->o_end}}</td>
                            <td>{{$order->o_status}}</td>
                            <td>{{$order->o_paid}}</td>


<!--                             <td><a href="{{ url('make_of_pay',$order->id) }}" class="btn btn-warning">Payment</a></td>
 -->                            <td><a href="{{ url('delete_of_order',$order->id) }}" class="btn btn-danger">Delete</a></td>
                        </tr>
                        @endforeach
                    </table>
                </div>

                }
                @endif
                <div class="row gy-4">

                    <div class="col-lg-12">


                        <div class="row gy-4">
                            <!-- customer info -->
                            <div class="col-md-4">
                                <table class="table table-striped">

                                    <tr>
                                        <th>اسم الزبون</th>
                                        <td>{{Auth::user()->name}}</td>

                                    </tr>
                                    <tr>
                                        <th> البريد</th>
                                        <td>{{Auth::user()->email}}</td>

                                    </tr>
                                    <tr>
                                        <img src="users_images\{{Auth::user()->user_image}}" alt=""
                                            style="width:150px;height:150px;border-radius:50%;display:block;margin:auto;padding:5px">

                                    </tr>

                                    <tr>
                                        <th> العنوان</th>
                                        <td>{{Auth::user()->address}}</td>

                                    </tr>
                                    <tr>
                                        <th> الهاتف</th>
                                        <td>{{Auth::user()->mobile}}</td>

                                    </tr>







                                </table>

                            </div>
                            <!-- customer order -->
                            <div class="col-md-8">
                                <table class="table table-striped">
                                    <tr>
                                        <th>Order</th>
                                        <th>Dealer</th>
                                        <th>Estate</th>
                                        <th>Type</th>
                                        <th>Contract</th>
                                        <th>Action</th>
                                        <th>Make Contract</th>
                                        <th>Delete </th>
                                    </tr>
                                    @foreach($user_order as $order)
                                    <tr>

                                        <td>{{$order->id}}</td>

                                        @foreach($dealer_data as $d)
                                        @if($d->id==$order->dealer_id)
                                        <td>{{$d->de_title}}</td>
                                        @endif
                                        @endforeach

                                        @foreach($estate_data as $es)
                                        @if($es->id==$order->estate_id)
                                        <td>{{$es->es_title}}</td>
                                        @endif
                                        @endforeach

                                        <td>{{$order->action_type}}</td>
                                        <td>{{$order->contract}}</td>
                                        <td>{{$order->valuable}}</td>
                                        @if($order->contract=="yes")
                                        <td><a href="{{ url('view_contract',$order->id) }}"
                                                class="btn btn-secondary disabled"> العقد موجود</a></td>
                                        <td><a href="{{ url('delete_user_order',$order->id) }}"
                                                class="btn btn-secondary disabled">لا يمكن الحذف</a></td>

                                        @else
                                        <td><a href="{{ url('make_contract',$order->id) }}"
                                                class="btn btn-warning">إنشاء عقد</a></td>
                                        <td><a href="{{ url('delete_user_order',$order->id) }}"
                                                class="btn btn-danger">حذف</a></td>

                                        @endif
                                    </tr>
                                    @endforeach
                                </table>
                            </div>







                        </div>

                    </div>
                </div>
    </section>
</main>
@include('front.footer')