
        <!--**********************************
            Sidebar start
        ***********************************-->
        <div class="deznav">
            <div class="deznav-scroll">
				<ul class="metismenu" id="menu">
                    <?php
                    //Dashboard menu//****
                        include "views/layout/menus/dashboard_menu.php";
                    ?>
                        <?php
                    // <!-- Order & Sales -->//****
                        include "views/layout/menus/order_&_sales.php";
                    ?>
                     <?php
                    // <!--products_&_production menu-->//****
                        include "views/layout/menus/product_&_production.php";
                    ?>
                    <?php
                    // <!-- Inventory Management -->//****
                        include "views/layout/menus/inventory_management.php";
                    ?>
                   
                   
                    <?php
                    // <!-- Menu Management -->//****
                        include "views/layout/menus/manu_management.php";
                    ?>
                      <?php
                    // <!-- Suppliers & Purchases -->//****
                        include "views/layout/menus/suppliers_&_puchases.php";
                    ?>
                 
                     <?php
                    //User Management//****
                        include "views/layout/menus/user_management.php";
                    ?>
                    <?php
                    //Customer Management//****
                        include "views/layout/menus/customer_management.php";
                    ?>
                    
                    <?php
                    // <!-- Reservations & Table -->//****
                        include "views/layout/menus/reservations _table.php";
                    ?>
                    <?php
                    // <!-- Billing & Payment -->//****
                        include "views/layout/menus/billing_&_payments.php";
                    ?>

                     <?php
                    // <!-- Security & Login -->//****
                        include "views/layout/menus/security.php";
                    ?>
                    
                   
                </ul>
            
				<div class="plus-box">
					<p class="fs-13 font-w300 mb-4">Organize your menus through button bellow</p>
					<a class="btn bg-white text-black btn-rounded d-block" href="javascript:;">+Add Menus</a>
				</div>
				<div class="copyright">
					<p class="fs-14 font-w200"><strong class="font-w400">Koki Restaurant Admin Dashboard</strong> © 2023 All Rights Reserved</p>
					<p>Made with <span class="heart"></span> by DexignZone</p>
				</div>
			</div>
        </div>
        <!--**********************************
            Sidebar end
        ***********************************-->