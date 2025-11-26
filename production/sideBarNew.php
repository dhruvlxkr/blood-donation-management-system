<style>
.btn-group-lg>.btn, .btn-lg {
    padding: .5rem .5rem;    font-size: 1.5rem;
    line-height: 0.5;}
    :root {
        --background: #F7F7F7;
        --navbar-width: 256px;
        --navbar-width-min: 80px;
        --navbar-dark-primary: #c82333!important;
        --navbar-dark-secondary: #c82333!important;
        --navbar-light-primary: #f5f6fa;
        --navbar-light-secondary: #8392a5;
    }

    html,
    body {
        margin: 0;
        background: var(--background);
    }

    #nav-toggle:checked~#nav-header {
        width: calc(var(--navbar-width-min) - 16px);
    }

    #nav-toggle:checked~#nav-content,
    #nav-toggle:checked~#nav-footer {
        width: var(--navbar-width-min);
    }

    #nav-toggle:checked~#nav-header #nav-title {
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.1s;
    }

    #nav-toggle:checked~#nav-header label[for=nav-toggle] {
        left: calc(50% - 8px);
        transform: translate(-50%);
    }

    #nav-toggle:checked~#nav-header #nav-toggle-burger {
        background: #fff;
    }

    #nav-toggle:checked~#nav-header #nav-toggle-burger:before,
    #nav-toggle:checked~#nav-header #nav-toggle-burger::after {
        width: 16px;
        background: #fff;
        transform: translate(0, 0) rotate(0deg);
    }

    #nav-toggle:checked~#nav-content .nav-button span {
        opacity: 0;
        transition: opacity 0.1s;
    }

    #nav-toggle:checked~#nav-content .nav-button .fas {
        min-width: calc(100% - 16px);
    }

    #nav-toggle:checked~#nav-footer #nav-footer-avatar {
        margin-left: 0;
        left: 50%;
        transform: translate(-50%);
    }

    #nav-toggle:checked~#nav-footer #nav-footer-titlebox,
    #nav-toggle:checked~#nav-footer label[for=nav-footer-toggle] {
        opacity: 0;
        transition: opacity 0.1s;
        pointer-events: none;
    }

    #nav-bar {
        position: absolute;
        left: 1vw;
        top: 1vw;
        height: calc(100% - 2vw);
        background: #c82333!important;
        border-radius: 16px;
        display: flex;
        flex-direction: column;
        color: var(--navbar-light-primary);
        font-family: Verdana, Geneva, Tahoma, sans-serif;
        overflow: hidden;
        user-select: none;
    }

    #nav-bar hr {
        margin: 0;
        position: relative;
        width: calc(100% - 0px);
        border: none;
        border-top: solid 1px var(--navbar-dark-secondary);
    }

    #nav-bar a {
        color: inherit;
        text-decoration: inherit;
    }

    #nav-bar input[type=checkbox] {
        display: none;
    }

    #nav-header {
        position: relative;
        width: var(--navbar-width);
        left: 16px;
        width: calc(var(--navbar-width) - 16px);
        min-height: 80px;
        background: var(--navbar-dark-primary);
        border-radius: 16px;
        z-index: 2;
        display: flex;
        align-items: center;
        transition: width 0.2s;
    }

    #nav-header hr {
        position: absolute;
        bottom: 0;
    }

    #nav-title {
        font-size: 1.5rem;
        transition: opacity 1s;
    }

    label[for=nav-toggle] {
        position: absolute;
        right: 0;
        width: 3rem;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    #nav-toggle-burger {
        position: relative;
        width: 16px;
        height: 2px;
        background: #fff;
        border-radius: 99px;
        transition: background 0.2s;
    }

    #nav-toggle-burger:before,
    #nav-toggle-burger:after {
        content: "";
        position: absolute;
        top: -6px;
        width: 10px;
        height: 2px;
        background: var(--navbar-light-primary);
        border-radius: 99px;
        transform: translate(2px, 8px) rotate(30deg);
        transition: 0.2s;
    }

    #nav-toggle-burger:after {
        top: 6px;
        transform: translate(2px, -8px) rotate(-30deg);
    }

    #nav-content {
        margin: -16px 0;
        padding: 16px 0;
        position: relative;
        flex: 1;
        width: var(--navbar-width);
        background: var(--navbar-dark-primary);
        box-shadow: 0 0 0 16px var(--navbar-dark-primary);
        direction: rtl;
        overflow-x: hidden;
        transition: width 0.2s;
    }

    #nav-content::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }

    #nav-content::-webkit-scrollbar-thumb {
        border-radius: 99px;
        background-color: #D62929;
    }

    #nav-content::-webkit-scrollbar-button {
        height: 16px;
    }

    #nav-content-highlight {
        position: absolute;
        left: 16px;
        top: -70px;
        width: calc(100% - 16px);
        height: 54px;
        background: var(--background);
        background-attachment: fixed;
        border-radius: 16px 0 0 16px;
        transition: top 0.2s;
    }

    #nav-content-highlight:before,
    #nav-content-highlight:after {
        content: "";
        position: absolute;
        right: 0;
        bottom: 100%;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        box-shadow: 16px 16px var(--background);
    }

    #nav-content-highlight:after {
        top: 100%;
        box-shadow: 16px -16px var(--background);
    }

    .nav-button {
        position: relative;
        margin-left: 16px;
        height: 54px;
        display: flex;
        align-items: center;
        color: #f9fcff;
        direction: ltr;
        cursor: pointer;
        z-index: 1;
        transition: color 0.2s;
    }

    .nav-button span {
        transition: opacity 1s;
    }

    .nav-button .fas {
        transition: min-width 0.2s;
    }

    .nav-button:nth-of-type(1):hover {
        color: var(--navbar-dark-primary);
    }

    .nav-button:nth-of-type(1):hover~#nav-content-highlight {
        top: 16px;
    }

    .nav-button:nth-of-type(2):hover {
        color: var(--navbar-dark-primary);
    }

    .nav-button:nth-of-type(2):hover~#nav-content-highlight {
        top: 70px;
    }

    .nav-button:nth-of-type(3):hover {
        color: var(--navbar-dark-primary);
    }

    .nav-button:nth-of-type(3):hover~#nav-content-highlight {
        top: 124px;
    }

    .nav-button:nth-of-type(4):hover {
        color: var(--navbar-dark-primary);
    }

    .nav-button:nth-of-type(4):hover~#nav-content-highlight {
        top: 178px;
    }

    .nav-button:nth-of-type(5):hover {
        color: var(--navbar-dark-primary);
    }

    .nav-button:nth-of-type(5):hover~#nav-content-highlight {
        top: 232px;
    }

    .nav-button:nth-of-type(6):hover {
        color: var(--navbar-dark-primary);
    }

    .nav-button:nth-of-type(6):hover~#nav-content-highlight {
        top: 286px;
    }

    .nav-button:nth-of-type(7):hover {
        color: var(--navbar-dark-primary);
    }

    .nav-button:nth-of-type(7):hover~#nav-content-highlight {
        top: 340px;
    }

    .nav-button:nth-of-type(8):hover {
        color: var(--navbar-dark-primary);
    }

    .nav-button:nth-of-type(8):hover~#nav-content-highlight {
        top: 394px;
    }

    .nav-button:nth-of-type(9):hover {
        color: var(--navbar-dark-primary);
    }

    .nav-button:nth-of-type(9):hover~#nav-content-highlight {
        top: 448px;
    }

    .nav-button:nth-of-type(10):hover {
        color: var(--navbar-dark-primary);
    }

    .nav-button:nth-of-type(10):hover~#nav-content-highlight {
        top: 502px;
    }

    .nav-button:nth-of-type(11):hover {
        color: var(--navbar-dark-primary);
    }

    .nav-button:nth-of-type(11):hover~#nav-content-highlight {
        top: 556px;
    }

    .nav-button:nth-of-type(12):hover {
        color: var(--navbar-dark-primary);
    }

    .nav-button:nth-of-type(12):hover~#nav-content-highlight {
        top: 610px;
    }

    .nav-button:nth-of-type(13):hover {
        color: var(--navbar-dark-primary);
    }

    .nav-button:nth-of-type(13):hover~#nav-content-highlight {
        top: 664px;
    }

    .nav-button:nth-of-type(14):hover {
        color: var(--navbar-dark-primary);
    }

    .nav-button:nth-of-type(14):hover~#nav-content-highlight {
        top: 718px;
    }

    .nav-button:nth-of-type(15):hover {
        color: var(--navbar-dark-primary);
    }

    .nav-button:nth-of-type(15):hover~#nav-content-highlight {
        top: 772px;
    }

    .nav-button:nth-of-type(16):hover {
        color: var(--navbar-dark-primary);
    }

    .nav-button:nth-of-type(16):hover~#nav-content-highlight {
        top: 826px;
    }

    .nav-button:nth-of-type(17):hover {
        color: var(--navbar-dark-primary);
    }

    .nav-button:nth-of-type(17):hover~#nav-content-highlight {
        top: 880px;
    }

    .nav-button:nth-of-type(18):hover {
        color: var(--navbar-dark-primary);
    }

    .nav-button:nth-of-type(18):hover~#nav-content-highlight {
        top: 934px;
    }

    .nav-button:nth-of-type(19):hover {
        color: var(--navbar-dark-primary);
    }

    .nav-button:nth-of-type(19):hover~#nav-content-highlight {
        top: 988px;
    }

    .nav-button:nth-of-type(20):hover {
        color: var(--navbar-dark-primary);
    }

    .nav-button:nth-of-type(20):hover~#nav-content-highlight {
        top: 1042px;
    }

    .nav-button:nth-of-type(21):hover {
        color: var(--navbar-dark-primary);
    }

    .nav-button:nth-of-type(21):hover~#nav-content-highlight {
        top: 1096px;
    }

    .nav-button:nth-of-type(22):hover {
        color: var(--navbar-dark-primary);
    }

    .nav-button:nth-of-type(22):hover~#nav-content-highlight {
        top: 1150px;
    }

    .nav-button:nth-of-type(23):hover {
        color: var(--navbar-dark-primary);
    }

    .nav-button:nth-of-type(23):hover~#nav-content-highlight {
        top: 1204px;
    }

    .nav-button:nth-of-type(24):hover {
        color: var(--navbar-dark-primary);
    }

    .nav-button:nth-of-type(24):hover~#nav-content-highlight {
        top: 1258px;
    }

    .nav-button:nth-of-type(25):hover {
        color: var(--navbar-dark-primary);
    }

    .nav-button:nth-of-type(25):hover~#nav-content-highlight {
        top: 1312px;
    }

    .nav-button:nth-of-type(26):hover {
        color: var(--navbar-dark-primary);
    }

    .nav-button:nth-of-type(26):hover~#nav-content-highlight {
        top: 1366px;
    }

    .nav-button:nth-of-type(27):hover {
        color: var(--navbar-dark-primary);
    }

    .nav-button:nth-of-type(27):hover~#nav-content-highlight {
        top: 1420px;
    }

    .nav-button:nth-of-type(28):hover {
        color: var(--navbar-dark-primary);
    }

    .nav-button:nth-of-type(28):hover~#nav-content-highlight {
        top: 1474px;
    }

    .nav-button:nth-of-type(29):hover {
        color: var(--navbar-dark-primary);
    }

    .nav-button:nth-of-type(29):hover~#nav-content-highlight {
        top: 1528px;
    }

    .nav-button:nth-of-type(30):hover {
        color: var(--navbar-dark-primary);
    }

    .nav-button:nth-of-type(30):hover~#nav-content-highlight {
        top: 1582px;
    }

    .nav-button:nth-of-type(31):hover {
        color: var(--navbar-dark-primary);
    }

    .nav-button:nth-of-type(31):hover~#nav-content-highlight {
        top: 1636px;
    }

    .nav-button:nth-of-type(32):hover {
        color: var(--navbar-dark-primary);
    }

    .nav-button:nth-of-type(32):hover~#nav-content-highlight {
        top: 1690px;
    }

    .nav-button:nth-of-type(33):hover {
        color: var(--navbar-dark-primary);
    }

    .nav-button:nth-of-type(33):hover~#nav-content-highlight {
        top: 1744px;
    }

    .nav-button:nth-of-type(34):hover {
        color: var(--navbar-dark-primary);
    }

    .nav-button:nth-of-type(34):hover~#nav-content-highlight {
        top: 1798px;
    }

    .nav-button:nth-of-type(35):hover {
        color: var(--navbar-dark-primary);
    }

    .nav-button:nth-of-type(35):hover~#nav-content-highlight {
        top: 1852px;
    }

    .nav-button:nth-of-type(36):hover {
        color: var(--navbar-dark-primary);
    }

    .nav-button:nth-of-type(36):hover~#nav-content-highlight {
        top: 1906px;
    }

    #nav-bar .fas {
        min-width: 3rem;
        text-align: center;
    }

    #nav-footer {
        position: relative;
        width: var(--navbar-width);
        height: 54px;
        background: var(--navbar-dark-secondary);
        border-radius: 16px;
        display: flex;
        flex-direction: column;
        z-index: 2;
        transition: width 0.2s, height 0.2s;
    }

    #nav-footer-heading {
        position: relative;
        width: 100%;
        height: 54px;
        display: flex;
        align-items: center;
    }

    #nav-footer-avatar {
        position: relative;
        margin: 11px 0 11px 16px;
        left: 0;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        overflow: hidden;
        transform: translate(0);
        transition: 0.2s;
    }

    #nav-footer-avatar img {
        height: 100%;
    }

    #nav-footer-titlebox {
        position: relative;
        margin-left: 16px;
        width: 10px;
        display: flex;
        flex-direction: column;
        transition: opacity 1s;
    }

    #nav-footer-subtitle {
        color: white;
        font-size: 0.6rem;
    }

    #nav-footer-toggle:checked+#nav-footer {
        height: 30%;
        min-height: 54px;
    }

    #nav-footer-toggle:checked+#nav-footer label[for=nav-footer-toggle] {
        transform: rotate(180deg);
    }

    label[for=nav-footer-toggle] {
        position: absolute;
        right: 0;
        width: 3rem;
        height: 100%;
        display: flex;
        align-items: center;
        cursor: pointer;
        transition: transform 0.2s, opacity 0.2s;
    }

    #nav-footer-content {
        margin: 0 16px 16px 16px;
        border-top: solid 1px var(--navbar-light-secondary);
        padding: 16px 0;
        color: var(--navbar-light-secondary);
        font-size: 0.8rem;
        overflow: auto;
    }

    #nav-footer-content::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }

    #nav-footer-content::-webkit-scrollbar-thumb {
        border-radius: 99px;
        background-color: #D62929;
    }






    @media print {
      #nav-bar{
        display:none;
      }
    }

    /* Mobile Styles */
    @media (max-width: 768px) {
        
        #leftDiv {
            z-index:999;
            display:none;
        }
        .left-div {
            width: 0; /* Collapse the left-div by setting width to 0 */
        }

        
    }
.right_col {
  height: 100vh; /* Set the height of your container */
  /* overflow-y: auto; Enable vertical scrolling */
}

body, html {
  height: 100%;
  margin: 0;
  padding: 0;
}

.main_container {
  display: flex;
  height: 100%;
  transition: margin-left 0.3s ease; /* Add smooth transition effect to margin-left property */
}

.left-div {
  flex: 0 0 auto; /* Don't allow left-div to grow */
  width: 200px; /* Set an initial width */
  background-color: #F7F7F7;
  overflow: hidden; 
}

.right-div {
  flex: 1; /* Allow right-div to take remaining space */
  background-color: #F7F7F7;
  /* overflow: hidden; */
  overflow-x:hidden;
}

.collapsed .left-div {
  width: 0; /* Collapse the left-div by setting width to 0 */
}

.collapsed .right-div {
  margin-left: 0; /* Adjust the margin-left when left-div is collapsed */
}

#forMobile{
    position:fixed;
    top:0px;
    left:0px;
    display:none;
}
.titleclass{
    font-size:11px;
}


</style>



<div id="nav-bar" style="position:fixed;z-index:1" >
    <input id="nav-toggle" type="checkbox" checked />
    <div id="nav-header">
        <a id="nav-title" href="admin.php?action=dashboard" style="font-size:medium;">ADMIN<br/>
        </a>
        <label for="nav-toggle" id="forDeskTop" onclick="toggleLeftDiv();"><span id="nav-toggle-burger"></span></label>
        <label for="nav-toggle" id="forMobile" onclick="closeSideBar();" style="margin-left:216px;font-size:x-large;">X</label>
        
        <hr />
    </div>
    <div id="nav-content">
        <div class="nav-button" onclick="goTo('admin.php?action=dashboard');" title="Donor Detail">&nbsp;&nbsp;<i class="fa fa-users" style="font-size:x-large;" aria-hidden="true"></i>&nbsp;&nbsp;<span>Donor Detail</span></div>
        
        <hr>
        <!-- Admin Menu (Desktop View) START -->
        <?php 
          $getPages = mysqli_query($conn, "SELECT * FROM tbl_permission WHERE role_id='".$_SESSION['user_type']."'");
          $getPages = mysqli_fetch_assoc($getPages);
          
          $getPages1 = mysqli_query($conn, "SELECT * FROM tbl_pages WHERE id IN(".$getPages['page_ids'].") and head='Admin' ORDER BY `sort` ASC");
          if(mysqli_num_rows($getPages1)>0){
            ?>
                  <?php 
                      while(  $pages = mysqli_fetch_array($getPages1) ) {
                        ?>
                          <div class="nav-button" onclick="goTo('admin.php?action=<?=$pages['page_url'];?>');" title="<?=$pages['page_name'];?>">&nbsp;&nbsp;<i class="fa <?=$pages['icon'];?>" style="font-size:x-large;" aria-hidden="true"></i>&nbsp;&nbsp;<span><?=$pages['page_name'];?></span></div>
                        <?php
                      }
                   ?>
            <?php
          }
          ?>
          
          <!-- Admin Menu (Desktop View) END -->
          <hr>
          <!-- Master Menu (Desktop View) START -->
          <?php 
          $getPages = mysqli_query($conn, "SELECT * FROM tbl_permission WHERE role_id='".$_SESSION['user_type']."'");
          $getPages = mysqli_fetch_assoc($getPages);
          $getPages1 = mysqli_query($conn, "SELECT * FROM tbl_pages WHERE id IN(".$getPages['page_ids'].") AND head='Master' ORDER BY sort ASC");
          if(mysqli_num_rows($getPages1)>0){
            ?>
                  <?php 
                      while(  $pages = mysqli_fetch_array($getPages1) ) {
                        ?>
                          <div class="nav-button" onclick="goTo('admin.php?action=<?=$pages['page_url'];?>');" title="<?=$pages['page_name'];?>">&nbsp;&nbsp;<i class="fa <?=$pages['icon'];?>" style="font-size:x-large;" aria-hidden="true"></i>&nbsp;&nbsp;<span><?=$pages['page_name'];?></span></div>
                        <?php
                      }
                   ?>
            <?php
          }
          ?>
          <!-- Master Menu (Desktop View) END -->
          <hr>
          <!-- Bill Menu (Desktop View) START -->
          <?php 
          $getPages = mysqli_query($conn, "SELECT * FROM tbl_permission WHERE role_id='".$_SESSION['user_type']."'");
          $getPages = mysqli_fetch_assoc($getPages);
          $getPages1 = mysqli_query($conn, "SELECT * FROM tbl_pages WHERE id IN(".$getPages['page_ids'].") AND head='Bill' ORDER BY sort ASC");
          if(mysqli_num_rows($getPages1)>0){
            ?>
                  <?php 
                      while(  $pages = mysqli_fetch_array($getPages1) ) {
                        ?>
                          <div class="nav-button" onclick="goTo('admin.php?action=<?=$pages['page_url'];?>');" title="<?=$pages['page_name'];?>">&nbsp;&nbsp;<i class="fa <?=$pages['icon'];?>" style="font-size:x-large;" aria-hidden="true"></i>&nbsp;&nbsp;<span><?=$pages['page_name'];?></span></div>
                        <?php
                      }
                   ?>
            <?php
          }
          ?>
          <!-- Bill Menu (Desktop View) END -->
<hr>
<!-- Bill Menu (Desktop View) START -->
<?php 
          $getPages = mysqli_query($conn, "SELECT * FROM tbl_permission WHERE role_id='".$_SESSION['user_type']."'");
          $getPages = mysqli_fetch_assoc($getPages);
          $getPages1 = mysqli_query($conn, "SELECT * FROM tbl_pages WHERE id IN(".$getPages['page_ids'].") AND head='Report' ORDER BY sort ASC");
          if(mysqli_num_rows($getPages1)>0){
            ?>
                  <?php 
                      while(  $pages = mysqli_fetch_array($getPages1) ) {
                        ?>
                          <div class="nav-button" onclick="goTo('admin.php?action=<?=$pages['page_url'];?>');" title="<?=$pages['page_name'];?>">&nbsp;&nbsp;<i class="fa <?=$pages['icon'];?>" style="font-size:x-large;" aria-hidden="true"></i>&nbsp;&nbsp;<span><?=$pages['page_name'];?></span></div>
                        <?php
                      }
                   ?>
            <?php
          }
          ?> <div class="nav-button" onclick="goTo('logout.php');" title="Log-Out">&nbsp;&nbsp;<i class="fa fa-sign-out" style="font-size:x-large;" aria-hidden="true"></i>&nbsp;&nbsp;<span>Log-Out</span></div>
          <!-- Bill Menu (Desktop View) END -->
        <hr />
        <div id="nav-content-highlight"></div>
    </div>
    
    </div>
</div>







<script>
    function toggleLeftDiv() {
  var container = document.querySelector('.main_container');

  // Toggle the 'collapsed' class on container
  container.classList.toggle('collapsed');
}

function goTo(link){
    window.location.assign(link);
}



function collapseSideBar(){
    $(".main_container").addClass("collapsed");
    $("#nav-toggle").prop("checked", true);
}
</script>