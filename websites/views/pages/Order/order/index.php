<!--**********************************
            Content body start
        ***********************************-->
<?php
// if (isset($_GET['btn-delete'])) {

//     $id=$_GET['id'];
//     $id=$_GET['name'];
//     $id=$_GET['email'];
//     $id=$_GET['id'];
//     $id=$_GET['id'];
//     $id=$_GET['id'];

// }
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
            <!-- <li class="breadcrumb-item"><a href="javascript:void(0)">Shop</a></li> -->
            <li class="breadcrumb-item active"><a href="javascript:void(0)">Product Order</a></li>
        </ol>
    </div>
</div>
<a href="<?= $base_url ?>/order/create"><button class="btn btn-primary" id="downloadBtn"> 📝 Create Order</button></a>


  <div class="container mt-4 d-flex">
    <input class="form-control me-2 " type="search" placeholder="Search" aria-label="Search">
    <button class="btn btn-outline-primary" type="submit">Search</button>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead>
                            <tr>
                                <th class="align-middle">
                                    <div class="form-check custom-checkbox">
                                        <input type="checkbox" class="form-check-input" id="checkAll">
                                        <label class="form-check-label" for="checkAll"></label>
                                    </div>
                                </th>
                                <th class="align-middle">Order</th>
                                <th class="align-middle pe-7">Date</th>
                                <th class="align-middle" style="min-width: 12.5rem;">Ship to</th>
                                <th class="align-middle text-end">Status</th>
                                <th class="align-middle text-end">Amount</th>
                                <th class="align-middle text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody id="orders">
                            <?php
                            $html = "";
                            foreach ($data as $row) {
                                $email = Customer::find($row->customer_id)->email ?? "";
                                $customer = Customer::find($row->customer_id)->name ?? "";
                                $status = Statuse::find($row->status_id)->name ?? "";
                                $html .= "
                         
                                            <tr class=\"btn-reveal-trigger\">
                                                <td class=\"py-2\">
                                                    <div class=\"form-check custom-checkbox checkbox-success\">
														<input type=\"checkbox\" class=\"form-check-input\" id=\"checkbox\">
														<label class=\"form-check-label\" for=\"checkbox\"></label>
													</div>
                                                </td>
                                                <td class=\"py-2\">
                                                    <a href=\"#\">
                                                        <strong class=\"text-primary\" name:\"id\">$row->id</strong></a> by <strong class=\"text-primary\" name:\"name\">$customer</strong><br><a href=\"\" name:\"email\"> $email</a></td>
                                                <td class=\"py-2\" name:\"delivery_date\">$row->delivery_date</td>
                                                <td class=\"py-2\" name:\"delivery_address\">$row->delivery_address
                                                    <p class=\"mb-0 text-500\"></p>
                                                </td>
                                                <td class=\"py-2 text-end\"><span class=\"badge badge-success badge-sm light\" name:\"status\"> $status<span
                                                            class=\"ms-1 fa fa-check\"></span></span>
                                                </td>
                                                <td class=\"py-2 text-end\" name:\"order_total\">$row->order_total
                                                </td>
                                                <td class=\"py-2 text-end\">
                                                    <div class=\"dropdown text-sans-serif\"><button class=\"btn btn-primary tp-btn-light sharp\" type=\"button\" id=\"order-dropdown-0\" data-bs-toggle=\"dropdown\" data-boundary=\"viewport\" aria-haspopup=\"true\" aria-expanded=\"false\"><span><svg xmlns=\"http://www.w3.org/2000/svg\" xmlns:xlink=\"http://www.w3.org/1999/xlink\" width=\"18px\" height=\"18px\" viewBox=\"0 0 24 24\" version=\"1.1\"><g stroke=\"none\" stroke-width=\"1\" fill=\"none\" fill-rule=\"evenodd\"><rect x=\"0\" y=\"0\" width=\"24\" height=\"24\"></rect><circle fill=\"#000000\" cx=\"5\" cy=\"12\" r=\"2\"></circle><circle fill=\"#000000\" cx=\"12\" cy=\"12\" r=\"2\"></circle><circle fill=\"#000000\" cx=\"19\" cy=\"12\" r=\"2\"></circle></g></svg></span></button>
                                                        <div class=\"dropdown-menu dropdown-menu-end border py-0\" aria-labelledby=\"order-dropdown-0\">
                                                            <div class=\"py-2\"><a class=\"dropdown-item\" href=\"javascript:void(0);\">Completed</a><a class=\"dropdown-item\" href=\"javascript:void(0);\">Processing</a><a class=\"dropdown-item\" href=\"javascript:void(0);\">On Hold</a><a class=\"dropdown-item\" href=\"javascript:void(0);\">Pending</a>
                                                                <div class=\"dropdown-divider\"></div><a class=\"dropdown-item text-danger\" name=\"btn-delete\" href=\"<?= $base_url ?>/order/delete/<?= $row->id ?>\" onclick=\"return confirm('Are you sure you want to delete this order?')\">Delete</a>
                                                                <div class=\"dropdown-divider\"></div><a class=\"dropdown-item text-success\" href=\"$base_url/order/show/$row->id\">Show</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            
                                       
                                    ";
                            }

                            echo $html;
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


<!--**********************************
            Content body end
***********************************-->