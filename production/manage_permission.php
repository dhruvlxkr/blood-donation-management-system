<div class="right_col" role="main">
    <div class="">
        <div class="page-title">
            <div class="title_left">
                <h3>Permission Management</h3>
            </div>
        </div>
        <div class="clearfix"></div>
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Permission Data</h2>
                        <a href="admin.php?action=add_permission" class="btn btn-info" id="permissionAddButton" style="float:right;" title="Add Permission">Add Permission</a>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <div class="table-responsive">
                            <table class="table display table-bordered" style="table-layout:fixed;">
                                <thead>
                                    <tr>
                                        <th>S.No.</th>
                                        <th>Role</th>
                                        <th>Access</th>
                                        <th>Action</th>
                                    </tr>
                                    <tr class="filters">
                                        <th>S.No.</th>
                                        <th>Role</th>
                                        <th>Access</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $counter = 1;
                                    $query = mysqli_query($conn, "SELECT p.id AS permission_id, r.role, GROUP_CONCAT(DISTINCT pg.page_name ORDER BY pg.page_name ASC SEPARATOR ', ') AS page_names FROM tbl_permission p JOIN tbl_role r ON p.role_id = r.id LEFT JOIN tbl_pages pg ON FIND_IN_SET(pg.id, p.page_ids) WHERE p.role_id!='1' GROUP BY p.id, r.role;");
                                    while ($row = mysqli_fetch_array($query)) {
                                        $arrPages = explode(", ",$row['page_names']);
                                    ?>
                                        <tr>
                                            <td><?= $counter; ?></td>
                                            <td><?= $row['role']; ?></td>
                                            <td>
                                                <?php
                                                foreach($arrPages as $page){
                                                    ?>
                                                    <button disabled="disabled" class="btn btn-sm btn-outline-secondary"><?=$page;?></button>
                                                    <?php
                                                }
                                                ?>
                                            </td>
                                            <td><a href="admin.php?action=editPermission&id=<?=$row['permission_id'];?>" class='btn btn-sm btn-outline-info' title="Edit Access of The Role"><i class="fa fa-edit" aria-hidden="true"></i></a></td>
                                        </tr>
                                    <?php
                                        $counter++;
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>