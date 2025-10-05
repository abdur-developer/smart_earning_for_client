<?php require "includes/chack_users.php"; ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charSet="utf-8" />
      <title>TB Earn</title>
      <meta name="description" content="Earn Money with mobile phone" />
      <meta name="viewport" content="width=device-width, initial-scale=1" />
      <link rel="icon" href="/favicon.ico" />
      <meta name="theme-color" content="rgb(240, 33, 130)" />
      <meta name="next-head-count" content="6" />
      <link rel="stylesheet" href="bootstrap.min.css">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer">
      <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
      <style>
         *{
         margin: 0;
         padding: 0;
         }
         .hidden{ display: none; }
         .slider {
         width: 100%;
         overflow: hidden;
         }
         .slides {
         display: flex;
         transition: transform 1s ease; /* Longer transition for smoother slide */
         }
         .slide {
         min-width: 100%;
         flex: 1 0 0;
         }
         .slide img {
         max-width: 100%;
         height: auto;
         display: block;
         }
         .balance-container {
         background-color: #ffffff;
         color: crimson;
         padding: 6px;
         border-radius: 40px;
         cursor: pointer;
         transition: background-color 0.3s;
         width: 185px;
         margin-left: 100px;
         margin-top: 6px;
         }
         .balance-container:hover {
         background-color: #ffffff;
         }
         .balance-icon {
         display: inline-block;
         margin-right: 5px;
         }
         .mar{
         margin-left: 15px;
         }
         .profile img{
         border-radius: 50%;
         }
         .preload {
         height: 100vh;
         width: 100%;
         display: flex;
         justify-content: center;
         align-items: center;
         }
         .preload .x{
         /* bg-white p-5 px-10 rounded-lg  flex items-center flex-col justify-center */
         background-color: white;
         padding: 20px 50px;
         display: flex;
         align-items: center;
         justify-content: center;
         }
         .preload svg{
         /* animate-spin text-[] border-white mb-2 */
         color: #008000;
         border: 1px solid white;
         }
         /* =============================================== */
         .notice{
         position: fixed;
         bottom: 0;
         width: 100%;
         background-color: rgb(240, 33, 130);
         text-align: center;
         display: flex;
         justify-content: left;
         }
         .notice span{
         background: rgb(240, 33, 130);
         padding: 5px 10px;
         color: #54e714;
         }
         .notice marquee{
         color: #fff;
         font-size: 16px;
         padding-top: 5px;
         text-align: center;
         font-weight: 600;
         }
      </style>
   </head>
   <body>
      <div id="preload" class="preload">
         <div class="x">
            <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" width="24" height="24">
               <path
                  d="M32 3C35.8083 3 39.5794 3.75011 43.0978 5.20749C46.6163 6.66488 49.8132 8.80101 52.5061 11.4939C55.199 14.1868 57.3351 17.3837 58.7925 20.9022C60.2499 24.4206 61 28.1917 61 32C61 35.8083 60.2499 39.5794 58.7925 43.0978C57.3351 46.6163 55.199 49.8132 52.5061 52.5061C49.8132 55.199 46.6163 57.3351 43.0978 58.7925C39.5794 60.2499 35.8083 61 32 61C28.1917 61 24.4206 60.2499 20.9022 58.7925C17.3837 57.3351 14.1868 55.199 11.4939 52.5061C8.801 49.8132 6.66487 46.6163 5.20749 43.0978C3.7501 39.5794 3 35.8083 3 32C3 28.1917 3.75011 24.4206 5.2075 20.9022C6.66489 17.3837 8.80101 14.1868 11.4939 11.4939C14.1868 8.80099 17.3838 6.66487 20.9022 5.20749C24.4206 3.7501 28.1917 3 32 3L32 3Z"
                  stroke="currentColor" stroke-width="5" stroke-linecap="round"
                  stroke-linejoin="round"></path>
               <path
                  d="M32 3C36.5778 3 41.0906 4.08374 45.1692 6.16256C49.2477 8.24138 52.7762 11.2562 55.466 14.9605C58.1558 18.6647 59.9304 22.9531 60.6448 27.4748C61.3591 31.9965 60.9928 36.6232 59.5759 40.9762"
                  stroke="currentColor" stroke-width="5" stroke-linecap="round"
                  stroke-linejoin="round" class="text-blue-500"></path>
            </svg>
            <h2>Loading</h2>
         </div>
      </div>
      <!-- ================================================================== -->
      <div class="page-wrapper">
      <?php
          if(isset($_REQUEST['error'])){
              $error = $_REQUEST['error'];
              echo "
              <script>
                  Swal.fire({
                      icon: 'error',
                      title: 'Oops...',
                      text: '$error'
                      });
              </script>
              ";
          }
          if(isset($_REQUEST['success'])){
              $success = $_REQUEST['success'];
              echo "
              <script>
                  Swal.fire({
                      icon: 'success',
                      title: 'WOW...',
                      text: '$success'
                      });
              </script>
              ";
          }
      ?>
         <div class="page">
            <div class="page-main">
               <!-------header started-->
               <header style="background: rgb(240, 33, 130); width: 100%; height: 98px; border-bottom-left-radius: 25px; border-bottom-right-radius: 25px;float: left;">
                  <div class="container">
                     <div class="profile">
                        <img src="img/profile.jpg" style="width: 50px; float: left; margin-top: 22px; margin-left: 30px;">
                     </div>
                     <div class="username" style="margin-top: 8px;"> <span style="margin-left: 50px; color: white; font-weight: bold;"><?= $user["name"] ?></span></div>
                     <div class="balance-container" onclick="tapForBalance()">
                        <div class="mar">
                           <div class="balance-icon"><i class="fa-solid fa-bangladeshi-taka-sign" style="color: #ffffff; background: crimson; padding: 6px; border-radius: 12px;"></i></div>
                           <span class="balancebar"  id="bText">Tap for Balance</span>
                           <span class="hidden" id="bNumber"><?= $user['balance'] ?> BDT</sapn>
                        </div>
                     </div>
                  </div>
               </header>
               <!----------header ended-->
               <div class="container" style="margin-top: 24px; float: left;">
                  <div class="row" style="text-align: center;">
                     <div class="col">
                        <a href="deposit.php" style="text-decoration: none;">
                           <div class="iconbar">
                              <div class="icon"> <img src="img/icon/deposit.png" style="width: 45px;"></div>
                              <span style="font-size: 10px;text-align: center;">Deposit</span>
                           </div>
                        </a>
                     </div>
                     <div class="col">
                        <a href="withdraw.php" style="text-decoration: none;">
                           <div class="iconbar">
                              <div class="icon"> <img src="img/icon/withdraw.png" style="width: 45px;"></div>
                              <span style="font-size: 10px;text-align: center;text-decoration: none;">Cashout</span>
                           </div>
                        </a>
                     </div>
                     <div class="col">
                        <a href="task.php" style="text-decoration: none;">
                           <div class="iconbar">
                              <div class="icon"> <img src="img/icon/task.png" style="width: 45px;"></div>
                              <span style="font-size: 10px;text-align: center;text-decoration: none;margin-left: 10px;">Work</span>
                           </div>
                        </a>
                     </div>
                     <div class="col">
                        <a href="package.php" style="text-decoration: none;">
                           <div class="iconbar">
                              <div class="icon"> <img src="img/icon/plan.png" style="width: 45px;"></div>
                              <span style="font-size: 10px;text-align: center;text-decoration: none;">Plan</span>
                           </div>
                        </a>
                     </div>
                  </div>
                  <div class="row" style="text-align: center;">
                     <div class="col">
                        <a href="profile.php" style="text-decoration: none;">
                           <div class="iconbar">
                              <div class="icon"> <img src="img/icon/profile.webp" style="width: 45px;"></div>
                              <span style="font-size: 10px;text-align: center;text-decoration: none;margin-left: 10px;">Profile</span>
                           </div>
                        </a>
                     </div>
                     <div class="col">
                        <a href="transection.php" style="text-decoration: none;">
                           <div class="iconbar">
                              <div class="icon"> <img src="img/transactions.webp" style="width: 45px;"></div>
                              <span style="font-size: 10px;text-align: center;text-decoration: none;margin-left: 10px;">Transaction</span>
                           </div>
                        </a>
                     </div>
                     <div class="col">
                        <a href="helpline.php" style="text-decoration: none;">
                           <div class="iconbar">
                              <div class="icon"> <img src="img/icon/support.png" style="width: 45px;"></div>
                              <span style="font-size: 10px;text-align: center;text-decoration: none;margin-left: 10px;">Support</span>
                           </div>
                        </a>
                     </div>
                     <div class="col">
                        <a href="spin.php" style="text-decoration: none;">
                           <div class="iconbar">
                              <div class="icon"> <img src="img/spin.png" style="width: 45px;"></div>
                              <span style="font-size: 10px;text-align: center;text-decoration: none;margin-left: 10px;">Spin</span>
                           </div>
                        </a>
                     </div>
                  </div>
               </div>
               <div class="invite">
                  <div class="invite-img">
                     <div class="slider">
                        <div class="slides">
                           <?php
                              $sliders = mysqli_query($conn, "SELECT * FROM slider");
                              while($slider = mysqli_fetch_array($sliders)){
                                  echo "
                                      <div class='slide'>
                                          <img src='".$slider["link"]."'  style='width: 100%;'>
                                      </div> ";
                              }
                              ?>
                        </div>
                     </div>
                     <!-- <div class="slider">
                        <div class="slides">
                            <div class='slide'><img src='img/icon/banner.gif'  style="width: 100%;"></div>
                        </div> 
                        </div> -->
                  </div>
               </div>
               <div class="container">
                  <div class="middle-section">
                     <div class="content">
                        <div class="card" style="border: none; box-shadow: 0px 5px 20px #d9d9d9;">
                           <div class="card-body">
                              <div class="row">
                                 <div class="col">
                                    <a href="refer.php" style="text-decoration: none;">
                                       <div class="iconbar">
                                          <div class="icon"><img src="img/refer.webp" style="width: 45px;"> </div>
                                          <span style="font-size: 10px;text-align: center;text-decoration: none;margin-left: 10px;">Refer</span>
                                       </div>
                                    </a>
                                 </div>
                                 <div class="col">
                                    <a href="setting.php" style="text-decoration: none;">
                                       <div class="iconbar">
                                          <div class="icon"><img src="img/set.avif" style="width: 45px;"> </div>
                                          <span style="font-size: 10px;text-decoration: none;">Setting</span>
                                       </div>
                                    </a>
                                 </div>
                                 <div class="col">
                                    <a href="about.php" style="text-decoration: none;">
                                       <div class="iconbar">
                                          <div class="icon"><img src="img/about.webp" style="width: 45px;"> </div>
                                          <span style="font-size: 10px;text-decoration: none; margin-left: 10px;">About</span>
                                       </div>
                                    </a>
                                 </div>
                                 <div class="col">
                                    <a href="logout.php" style="text-decoration: none;">
                                       <div class="iconbar">
                                          <div class="icon"><img src="img/out.svg" style="width: 45px;"> </div>
                                          <span style="font-size: 10px;text-decoration: none;">Log out</span>
                                       </div>
                                    </a>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- ====================================================================== -->
      <!-- ====================================================================== -->
        <div class="container">
            <div class="middle-section">
                <div class="content">
                    <div class="card" style="border: none; box-shadow: 0px 5px 20px #d9d9d9;">
                        <div class="card-body">
                            <div class="row">
                                <div class="invite">
                                    <!-- ================================================= -->
                                     <style>
                                        .pack-list{
                                            overflow-x: scroll;
                                            overflow-y: hidden;
                                            white-space: nowrap;
                                        }
                                        .pack-list .item{
                                            width: 200px;
                                            display: inline-block;
                                            text-align: center;
                                            border-radius: 5px;
                                            background: #ddd;
                                            margin-right: 10px;
                                        }
                                        .pack-list .btn{
                                            background: #e2136e;
                                            color: white;
                                            padding: 3px 6px;
                                            border-radius: 5px;
                                            margin: 10px auto 0;
                                            display: block;
                                            width: 100%;
                                        }
                                        .pack-list .plan-item{
                                            background: white;
                                        }
                                        .plan-item .name{
                                            font-weight: 700;
                                            text-align: center;
                                            background: #e2136e;
                                            color: white;
                                            margin: 0;
                                        }
                                        .plan-item .price{
                                            padding: 15px;
                                            background: #ddd;
                                            text-align: center;
                                            color: #000;
                                        }
                                        .plan-item ul{
                                            margin: 10px 5px;
                                        }
                                        .plan-item .disabled{
                                            background: #f76aa8;
                                            color: #f9e78a;
                                        }
                                        .confirmation-dialog {
                                            display: none;
                                            position: fixed;
                                            top: 0;
                                            left: 0;
                                            width: 100%;
                                            height: 100%;
                                            background-color: rgba(0, 0, 0, 0.5);
                                            z-index: 999;
                                        }

                                        .confirmation-dialog .dialog-content {
                                            background-color: white;
                                            width: 300px;
                                            padding: 20px;
                                            border-radius: 8px;
                                            box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
                                            position: absolute;
                                            top: 50%;
                                            left: 50%;
                                            transform: translate(-50%, -50%);
                                        }

                                        .confirmation-dialog .buttons {
                                            text-align: right;
                                            margin-top: 20px;
                                        }

                                        .confirmation-dialog .buttons button {
                                            padding: 8px 16px;
                                            margin-left: 10px;
                                        }
                                        .pack-list .row{
                                            display: flex;
                                            justify-content: space-around;
                                        }
                                        .pack-list .row a{
                                            background: red;
                                            width: 50px;
                                            text-align: center;
                                            padding-top: 5px;
                                            border-radius: 5px;
                                            color: white;
                                        }
                                        .pack-list .row button{
                                            color: white;
                                            border-radius: 5px;
                                            background: green;
                                        }
                                        .pack-list form{
                                            display: inline-block;
                                            width: auto;
                                        }
                                     </style>
                                    <!-- ================================================= -->
                                     <div class="pack-list">
                                        <!-- ============================================= -->
                                        <!-- ============================================= -->
                                        <?php 
                                            $user_id = $user['id'];
                                            $sql = "SELECT * FROM plans";
                                            $pack_query = mysqli_query($conn, $sql);
                                            while($plan_loop = mysqli_fetch_array($pack_query)){
                                            
                                                $isExist = false;
                                                $plan_loop_id = $plan_loop['id'];
                                                $price = $plan_loop['price'];
                                                $name = $plan_loop['name'];
                                                $income = $plan_loop['daily_income'];
                                                $ads = $plan_loop['daily_limit'];
                                                $validity = $plan_loop['validity'];


                                                $sql = "SELECT * FROM buy_plans WHERE plan_id = '$plan_loop_id' AND user_id = '$user_id'";
                                                $query = mysqli_query($conn, $sql);
                                                $row = mysqli_fetch_assoc($query);
                                                $count = mysqli_num_rows($query);
                                                if($count > 0){
                                                    $buy_time = new DateTime($row['create_at']);
                                                    $interval = $buy_time->diff($today);
                                                    if($interval->days <= $validity){
                                                        $isExist = true;
                                                    }else{
                                                    $isExist = false;
                                                    $sql = "DELETE FROM buy_plans WHERE plan_id = '$plan_loop_id' AND user_id = '$user_id'";
                                                    mysqli_query($conn, $sql);
                                                    }
                                                }
                                        ?>
                                        <!-- ============================================= -->
                                        <!-- ============================================= -->
                                        <div class="item">
                                            <div class="plan-item">
                                                <div class="bg-white">
                                                <h2 class="name"><?= $name ?></h2>
                                                <h2 class="price">৳<?= $price ?></h2>
                                                <ul class="text-sm text-gray-700">
                                                    <!-- ============================================== -->
                                                    <li class="flex gap-2 items-center">
                                                    Daily <?= $ads ?> Ads 
                                                    </li>
                                                    <li class="flex gap-2 items-center">
                                                    Daily Income <?= $income ?>৳ 
                                                    </li>
                                                    <li class="flex gap-2 items-center">
                                                    Validity <?= $validity ?> days 
                                                    </li>
                                                    <!-- ================================================ -->
                                                </ul>
                                                <?php
                                                if($isExist){
                                                    echo "<button disabled class='btn disabled'>
                                                    Running Package
                                                    </button>";
                                                }else{
                                                ?>
                                                <button  onclick="openConfirmation(<?= $plan_loop_id ?>)"
                                                    class="btn"
                                                    type="button"> Buy now 
                                                </button>
                                                    <?php } ?>
                                                </div>
                                                <!-- alert -->
                                                <div id="<?= $plan_loop_id ?>" class="confirmation-dialog">
                                                    <div class="dialog-content">
                                                        <p>আপনি কি Package টি কিনতে চাচ্ছেন...?</p>
                                                        <div class="buttons">
                                                            <div class="row">
                                                                <form action="package.php" method="post">
                                                                    <input type="hidden" name="buying" value="<?= $plan_loop_id ?>"/>
                                                                    <input type="hidden" name="amount" value="<?= $price ?>"/>
                                                                    <button type="submit" onclick="confirmAction()">Yes</button>
                                                                </form>
                                                                <a href="home.php" style="text-decoration: none;">No</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- alert -->
                                            </div>
                                        </div>
                                        <?php } ?>
                                     </div>
                                     <script>
                                        function openConfirmation(x) {
                                            document.getElementById(x).style.display = 'block';
                                        }

                                        function closeConfirmation() {
                                            document.getElementById(x).style.display = 'none';
                                        }

                                        function confirmAction() {
                                            closeConfirmation();
                                            //window.location.href = "..home/";
                                        }
                                    </script>
                                    <!-- ================================================= -->
                                </div>
                                <div class="col">
                                    <a href="https://www.daraz.com.bd/" style="text-decoration: none;">
                                    <div class="iconbar">
                                        <div class="icon"><img src="img/daraz.webp" style="width: 45px;"/> </div>
                                        <span style="font-size: 10px;text-align: center;text-decoration: none;margin-left: 10px;">Daraz</span>
                                    </div>
                                    </a>
                                </div>
                                <div class="col">
                                    <a href="https://www.ajkerdeal.com/" style="text-decoration: none;">
                                    <div class="iconbar">
                                        <div class="icon"><img src="img/ajkerdeal.webp" style="width: 45px;"/> </div>
                                        <span style="font-size: 10px;text-decoration: none;">AjkerDeal</span>
                                    </div>
                                    </a>
                                </div>
                                <div class="col">
                                    <a href="https://www.Bikroy.com/" style="text-decoration: none;">
                                    <div class="iconbar">
                                        <div class="icon"><img src="img/bikroy.webp" style="width: 45px;"/> </div>
                                        <span style="font-size: 10px;text-decoration: none; margin-left: 10px;">Bikroy</span>
                                    </div>
                                    </a>
                                </div>
                                <div class="col">
                                    <a href="https://www.othoba.com/" style="text-decoration: none;">
                                    <div class="iconbar">
                                        <div class="icon"><img src="img/othoba.webp" style="width: 45px;"/> </div>
                                        <span style="font-size: 10px;text-decoration: none;">Othoba</span>
                                    </div>
                                    </a>
                                </div>
                                <div class="notice">
                                    <span>Notice</span>
                                    <marquee behavior="scroll" direction="left"><?= $sys_set['notice'] ?></marquee>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
      <!-- ================================================================== -->
      <script>
        function tapForBalance(){
        var balance = document.getElementById('bNumber');
        var bText = document.getElementById('bText');
        balance.classList.remove("hidden");
        bText.classList.add("hidden");
        setTimeout(() => {
            balance.classList.add("hidden");
            bText.classList.remove("hidden");
        }, 1500);
        }
        
        document.addEventListener('DOMContentLoaded', function(){
        setTimeout(() => {
            document.querySelector('#preload').style.display = "none";
            document.querySelector('#next').style.display = "block";
        }, 500);
        })
        
        window.onload = function () { 
                        
            const slides = document.querySelector('.slides');
            const slideWidth = document.querySelector('.slide').clientWidth;
            const totalSlides = document.querySelectorAll('.slide').length;

            let counter = 1;

            setInterval(() => {
                slides.style.transform = `translateX(${-slideWidth * counter}px)`;
                slides.style.transition = 'transform 1s ease'; // Smooth transition
                counter++;

                if (counter === totalSlides) {
                setTimeout(() => {
                    slides.style.transition = 'none'; // Remove transition temporarily
                    slides.style.transform = 'translateX(0px)';
                    counter = 1;
                    setTimeout(() => {
                    slides.style.transition = 'transform 1s ease'; // Restore transition
                    }, 50); // Small delay before adding transition back
                }, 2000); // Delay before resetting to first slide
                }
            }, 4000); // Interval for changing slides
        };
      </script>
   </body>
</html>