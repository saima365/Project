        <!--**********************************
            Content body start
        ***********************************-->
        <?php
        $customer = Customer::find($order->customer_id);
        $order_details = OrderDetail::find_all_by_order_id($order->id);
        //   print_r($customer);
        //   print_r($order);

        ?>

        <div class="row page-titles mx-0">
            <div class="col-sm-6 p-md-0">
                <div class="welcome-text">
                    <h4>Hi, welcome back!</h4>
                    <p class="mb-0">Your business dashboard template</p>
                </div>
            </div>
            <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                <ol class="breadcrumb">
                    <!-- <li class="breadcrumb-item"><a href="javascript:void(0)">Layout</a></li> -->
                    <li class="breadcrumb-item active"><a href="javascript:void(0)">Print Invoice</a></li>
                </ol>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-header"> Invoice <strong></strong> <span class="float-end">
                            <strong>Status:</strong> Pending</span> </div>
                    <div class="card-body">
                        <div class="row mb-5">
                            <div class="mt-4 col-xl-3 col-lg-3 col-md-6 col-sm-12">
                                <h6>From:</h6>
                                <div> <strong>Webz Poland</strong> </div>
                                <div>Madalinskiego 8</div>
                                <div>71-101 Szczecin, Poland</div>
                                <div>Email: info@webz.com.pl</div>
                                <div>Phone: +48 444 666 3333</div>
                            </div>
                            <div class="mt-4 col-xl-3 col-lg-3 col-md-6 col-sm-12">
                                <h6>To:</h6>
                                <!-- Change -->
                                <div> <strong>Bob Mart</strong> </div>
                                <div><?= $customer->name ?></div>
                                <div><?= $order->delivery_address ?></div>
                                <div>Email: <?= $customer->email ?></div>
                                <div>Phone: <?= $customer->phone ?></div>
                            </div>
                            <div class="mt-4 col-xl-6 col-lg-6 col-md-12 col-sm-12 d-flex justify-content-lg-end justify-content-md-center justify-content-xs-start">
                                <div class="row align-items-center">
                                    <div class="col-sm-9">
                                        <div class="brand-logo mb-3">
                                            <img class="logo-abbr me-2" src="<?= $base_url ?>/assets/images/logo2.png" alt="">
                                            <img class="logo-compact" src="<?= $base_url ?>/assets/images/logo-text2.png" alt="">
                                        </div>
                                        <span>Please send exact amount: <strong class="d-block">0.15050000 BTC</strong>
                                            <strong>1DonateWffyhwAjskoEwXt83pHZxhLTr8H</strong></span><br>
                                        <small class="text-muted">Current exchange rate 1BTC = $6590 USD</small>
                                    </div>
                                    <div class="col-sm-3 mt-3"> <img src="<?= $base_url ?>/assets/images/qr.png" class="img-fluid width110" alt=""></div>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th class="center">#</th>
                                        <th>Item</th>
                                        <th>Description</th>
                                        <th class="right">Unit Cost</th>
                                        <th class="center">Qty</th>
                                        <th class="right">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    foreach ($order_details as $key => $value) {
                                        // print_r($value);
                                        $index = ++$key;
                                        $product = Product::find($value['product_id']);
                                        $order_details = OrderDetail::find($value['order_id']);
                                        echo "
                                                   
                                                     <tr>
                                                        <td class=\"center\"> $index</td>
                                                        <td class=\"left strong\">$product->name</td>
                                                        <td class=\"left\">$product->description</td>
                                                        <td class=\"right\">$product->price</td>
                                                        <td class=\"center\">$order_details->quantity</td>
                                                        <td class=\"right\">$order->order_total</td>
                                                     </tr>
                                                   
                                                   
                                                   ";
                                    }
                                    ?>


                                </tbody>
                            </table>
                        </div>
                        <div class="row">
                            <div class="col-lg-4 col-sm-5"> </div>
                            <div class="col-lg-4 col-sm-5 ms-auto">
                                <table class="table table-clear">
                                    <tbody>
                                        <tr>
                                            <td class="left"><strong class="text-black">Subtotal</strong></td>
                                            <td class="right">$8.497,00</td>
                                        </tr>
                                        <tr>
                                            <td class="left"><strong class="text-black">Discount (20%)</strong></td>
                                            <td class="right">$1,699,40</td>
                                        </tr>
                                        <tr>
                                            <td class="left"><strong class="text-black">VAT (10%)</strong></td>
                                            <td class="right">$679,76</td>
                                        </tr>
                                        <tr>
                                            <td class="left"><strong class="text-black">Total</strong></td>
                                            <td class="right"><strong class="text-black">$7.477,36</strong><br>
                                                <strong class="text-black">0.15050000 BTC</strong>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!--**********************************
            Content body end
        ***********************************-->