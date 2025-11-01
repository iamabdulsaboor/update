<?php 
include 'include/header.php'; 
?>
            <div id="layoutSidenav_content">
                <main>
                    <!-- Main page content-->
                    <div class="container-xl px-4 mt-4">
                        <!-- Knowledge base main category card 1-->
                        <div class="card mb-4 mt-5">
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-md-12">
                                        <h4 class="mb-0 mt-2">Product List</h4>
                                    </div>
                                    
                                 </div>
                            </div>
                            <div class="card-body">
                                <table id="datatablesSimple">
                                    <thead>
                                        <tr>
                                            <th>Id</th>
                                            <th>Image</th>
                                            <th>Name</th>
                                            <th>Title</th>
                                            <th>Amount</th>
                                            <th>Variants</th>
                                            <th>Status </th>
                                            <th>Created At </th>
                                              <th>Export</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>Id</th>
                                            <th>Image</th>
                                            <th>Name</th>
                                            <th>Title</th>
                                            <th>Amount</th>
                                            <th>Variants</th>
                                            <th>Status </th>
                                            <th>Created At </th>
                                              <th>Export</th>
                                            <th>Action</th>
                                        </tr>
                                    </tfoot>
                                  <tbody>
                                    <tr>
                                        <td>1</td>
                                       <td><img src="./assets/img/asd.svg" width="50px" alt=""></td>
                                       <td>Lorem Ipsum</td>
                                       <td>Lorem Ipsum is simply dummy text</td>
                                       <td>$50</td>
                                       <td>varients</td>
                                       <td>Pending</td>
                                       <td>20-01-2025</td>
                                     <td><a href="" class="btn btn-primary">Export Pdf</a></td>
                                        <td ><a href=""><i class="fa-solid fa-edit text-dark"></i></a><a href=""><i class="fa-regular fa-trash-can ms-4 text-danger"></i></a>
                                        </td>

                                    </tr>
                                   
                                  </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </main>
                <?php 
include 'include/footer.php'; 
?>