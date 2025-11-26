<div class="col-md-12 col-sm-12" id="menu-div">
          <div id="menu-toggle" style="font-size:30px;background-color:maroon;color:white;">&#9776; Menu</div>
          <nav>
            <ul id='menu'>
              <li><a href="admin.php?action=dashboard"> Home </a></li>
              
              
              
              <!-- Admin Menu (Desktop View) START -->
              <?php 
          $getPages = mysqli_query($conn, "SELECT * FROM tbl_permission WHERE role_id='".$_SESSION['user_type']."'");
          $getPages = mysqli_fetch_assoc($getPages);
          $getPages1 = mysqli_query($conn, "SELECT * FROM tbl_pages WHERE id IN(".$getPages['page_ids'].") AND head='Admin' ORDER BY sort ASC");
          if(mysqli_num_rows($getPages1)>0){
            ?>
            <li><a> Admin <span class="fa fa-chevron-down"></span></a>
                <ul class='menus'>
                  <?php 
                      while(  $pages = mysqli_fetch_array($getPages1) ) {
                        ?>
                          <li><a href="admin.php?action=<?=$pages['page_url'];?>"><?=$pages['page_name'];?></a></li>
                        <?php
                      }
                   ?>
                </ul>
              </li>
            <?php
          }
          ?>
          <!-- Admin Menu (Desktop View) END -->




            <!-- Master Menu (Desktop View) START -->
              <?php 
          $getPages = mysqli_query($conn, "SELECT * FROM tbl_permission WHERE role_id='".$_SESSION['user_type']."'");
          $getPages = mysqli_fetch_assoc($getPages);
          $getPages1 = mysqli_query($conn, "SELECT * FROM tbl_pages WHERE id IN(".$getPages['page_ids'].") AND head='Master' ORDER BY sort ASC");
          if(mysqli_num_rows($getPages1)>0){
            ?>
            <li><a> Masters <span class="fa fa-chevron-down"></span></a>
                <ul class='menus'>
                  <?php 
                      while(  $pages = mysqli_fetch_array($getPages1) ) {
                        ?>
                          <li><a href="admin.php?action=<?=$pages['page_url'];?>"><?=$pages['page_name'];?></a></li>
                        <?php
                      }
                   ?>
                </ul>
              </li>
            <?php
          }
          ?>
          <!-- Master Menu (Desktop View) END -->




              <!-- Bill Menu (Desktop View) START -->
              <?php 
          $getPages = mysqli_query($conn, "SELECT * FROM tbl_permission WHERE role_id='".$_SESSION['user_type']."'");
          $getPages = mysqli_fetch_assoc($getPages);
          $getPages1 = mysqli_query($conn, "SELECT * FROM tbl_pages WHERE id IN(".$getPages['page_ids'].") AND head='Bill' ORDER BY sort ASC");
          if(mysqli_num_rows($getPages1)>0){
            ?>
            <li><a> Bills <span class="fa fa-chevron-down"></span></a>
                <ul class='menus'>
                  <?php 
                      while(  $pages = mysqli_fetch_array($getPages1) ) {
                        ?>
                          <li><a href="admin.php?action=<?=$pages['page_url'];?>"><?=$pages['page_name'];?></a></li>
                        <?php
                      }
                   ?>
                </ul>
              </li>
            <?php
          }
          ?>
          <!-- Bill Menu (Desktop View) END -->



              <li><a href="logout.php"> Log Out</a></li>
            </ul>
          </nav>
          <!-- Mobile Menu Items -->
          <ul class="menuMob">
          <li><a href="admin.php?action=dashboard"> Home </a></li>


          <!-- Admin Menu (Mobile View) START -->
          <?php 
          $getPages = mysqli_query($conn, "SELECT * FROM tbl_permission WHERE role_id='".$_SESSION['user_type']."'");
          $getPages = mysqli_fetch_assoc($getPages);
          $getPages1 = mysqli_query($conn, "SELECT * FROM tbl_pages WHERE id IN(".$getPages['page_ids'].") AND head='Admin' ORDER BY sort ASC");
          if(mysqli_num_rows($getPages1)>0){
            ?>
            <li><a> Admin <span class="fa fa-chevron-down"></span></a>
                <ul class='menus'>
                  <?php 
                      while(  $pages = mysqli_fetch_array($getPages1) ) {
                        ?>
                          <li><a href="admin.php?action=<?=$pages['page_url'];?>"><?=$pages['page_name'];?></a></li>
                        <?php
                      }
                   ?>
                </ul>
              </li>
            <?php
          }
          ?>
          <!-- Admin Menu (Mobile View) END -->



          <!-- Master Menu (Mobile View) START -->
          <?php 
          $getPages = mysqli_query($conn, "SELECT * FROM tbl_permission WHERE role_id='".$_SESSION['user_type']."'");
          $getPages = mysqli_fetch_assoc($getPages);
          $getPages1 = mysqli_query($conn, "SELECT * FROM tbl_pages WHERE id IN(".$getPages['page_ids'].") AND head='Master' ORDER BY sort ASC");
          if(mysqli_num_rows($getPages1)>0){
            ?>
            <li><a> Masters <span class="fa fa-chevron-down"></span></a>
                <ul class='menus'>
                  <?php 
                      while(  $pages = mysqli_fetch_array($getPages1) ) {
                        ?>
                          <li><a href="admin.php?action=<?=$pages['page_url'];?>"><?=$pages['page_name'];?></a></li>
                        <?php
                      }
                   ?>
                </ul>
              </li>
            <?php
          }
          ?>

          <!-- Master Menu (Mobile View) END -->




              
              <!-- Bill Menu (Mobile View) START -->
              <?php 
          $getPages = mysqli_query($conn, "SELECT * FROM tbl_permission WHERE role_id='".$_SESSION['user_type']."'");
          $getPages = mysqli_fetch_assoc($getPages);
          $getPages1 = mysqli_query($conn, "SELECT * FROM tbl_pages WHERE id IN(".$getPages['page_ids'].") AND head='Bill' ORDER BY sort ASC");
          if(mysqli_num_rows($getPages1)>0){
            ?>
            <li><a> Bills <span class="fa fa-chevron-down"></span></a>
                <ul class='menus'>
                  <?php 
                      while(  $pages = mysqli_fetch_array($getPages1) ) {
                        ?>
                          <li><a href="admin.php?action=<?=$pages['page_url'];?>"><?=$pages['page_name'];?></a></li>
                        <?php
                      }
                   ?>
                </ul>
              </li>
            <?php
          }
          ?>
          <!-- Bill Menu (Mobile View) END -->



              <li><a href="logout.php">Log Out</a></li>
          </ul>
        </div>