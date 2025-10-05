<?php

require 'includes/chack_users.php';

$spin = $user['spin'];
if(isset($_GET['dobvofdbodosogvbodfobof'])){
    $spin--;
    $sql = "UPDATE users SET spin = '$spin' WHERE id = '$sessionId'";

    if(mysqli_query($conn, $sql)){
        $z = $_GET['z'];
        $sql = "INSERT INTO transaction (user_id, amount, massage, trx_id, is_add)
                VALUES ('$sessionId', '$z', 'earn from spin', '".generateRandomText()."', 1)";

        mysqli_query($conn, $sql);

        $balance = $user['balance']+$z;        
        $sql = "UPDATE users SET balance = '$balance' WHERE id = '$sessionId'";

        if(mysqli_query($conn, $sql)) header("location: home.php?success=you win $z taka");
        else header("location: home.php?error=you win 0 taka");

    }else header("location: spin.php");
}else {
    $x = 1;

    if($spin > 0) $x = 0;

?>;
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Spin Wheel App</title>

  <link href="//maxcdn.bootstrapcdn.com/font-awesome/4.1.0/css/font-awesome.min.css" rel="stylesheet">
  <style>
        /* Reset margins and paddings */
        * {
        margin: 0;
        padding: 0;
        }

        /* General styles for body */
        body {
        background: #eaeaea;
        color: #fff;
        font-size: 18px;
        font-family: 'Exo 2', sans-serif;
        }

        a {
        color: #34495e;	
        }

        /* Wrapper styles */
        #wrapper {
        margin: 40px auto 0;	
        width: 266px; 
        position: relative;
        }

        /* Text color for the element with id #txt */
        #txt {
        color: #eaeaea;	
        }

        /* Wheel container styles */
        #wheel {
        width: 250px;
        height: 250px;
        border-radius: 50%;	
        position: relative;
        overflow: hidden;
        border: 8px solid #fff;
        box-shadow: rgba(0, 0, 0, 0.2) 0px 0px 10px, rgba(0, 0, 0, 0.05) 0px 3px 0px;
        transform: rotate(0deg);
        }

        /* Inner wheel to ensure smooth transitions */
        #wheel:before {
        content: '';
        position: absolute;
        border: 4px solid rgba(0, 0, 0, 0.1);
        width: 242px;
        height: 242px;
        border-radius: 50%;
        z-index: 1000;	
        }

        #inner-wheel {
        width: 100%;
        height: 100%;
        transition: all 6s cubic-bezier(0, .99, .44, .99);
        }

        /* Wheel sections */
        #wheel div.sec {
        position: absolute;
        width: 0;
        height: 0;
        border-style: solid;
        border-width: 130px 75px 0;
        border-color: #19c transparent;
        transform-origin: 75px 129px;
        left: 50px;
        top: -4px;	
        opacity: 1;
        }

        /* Styling for each section */
        #wheel div.sec:nth-child(1) { transform: rotate(60deg); border-color: #16a085 transparent; }
        #wheel div.sec:nth-child(2) { transform: rotate(120deg); border-color: #2980b9 transparent; }
        #wheel div.sec:nth-child(3) { transform: rotate(180deg); border-color: #086bce transparent; }
        #wheel div.sec:nth-child(4) { transform: rotate(240deg); border-color: #f39c12 transparent; }
        #wheel div.sec:nth-child(5) { transform: rotate(300deg); border-color: #d35400 transparent; }
        #wheel div.sec:nth-child(6) { transform: rotate(360deg); border-color: #bf3020 transparent; }

        /* Font Awesome icon styling */
        #wheel div.sec span {
        margin-top: -100px;
        color: #faf8f8;
        position: relative;
        z-index: 10000000;
        display: block;
        text-align: center;
        font-size: 36px;
        margin-left: -15px;
        text-shadow: rgba(255, 255, 255, 0.1) 0px -1px 0px, rgba(0, 0, 0, 0.2) 0px 1px 0px;
        }

        /* Spin button styles */
        #spin {
        width: 68px;
        height: 68px;
        position: absolute;
        top: 50%;
        left: 50%;
        margin: -34px 0 0 -34px;
        border-radius: 50%;
        box-shadow: rgba(0, 0, 0, 0.1) 0px 3px 0px;
        z-index: 1000;
        background: #fff;
        cursor: pointer;
        font-family: 'Exo 2', sans-serif;
        user-select: none;   
        }

        /* Spin button text styling */
        #spin:after {
        content: "SPIN";	
        text-align: center;
        line-height: 68px;
        color: #CCC;
        text-shadow: 0 2px 0 #fff, 0 -2px 0 rgba(0, 0, 0, 0.3);
        position: relative;
        z-index: 100000;
        width: 68px;
        height: 68px;
        display: block;
        }

        /* Spin button arrow styling */
        #spin:before {
        content: "";
        position: absolute;
        width: 0;
        height: 0;
        border-style: solid;
        border-width: 0 20px 28px 20px;
        border-color: transparent transparent #ffffff transparent;
        top: -12px;
        left: 14px;
        }

        /* Inner spin element */
        #inner-spin {
        width: 54px;
        height: 54px;
        position: absolute;
        top: 50%;
        left: 50%;
        margin: -27px 0 0 -27px;
        border-radius: 50%;
        background: rgb(255, 255, 255); /* Old browsers */
        background: radial-gradient(circle, rgba(255, 255, 255, 1) 0%, rgba(234, 234, 234, 1) 100%); /* Modern browsers */
        box-shadow: rgba(255, 255, 255, 1) 0px -2px 0px inset, rgba(255, 255, 255, 1) 0px 2px 0px inset, rgba(0, 0, 0, 0.4) 0px 0px 5px;
        }

        /* Active state for spin button */
        #spin:active #inner-spin {
        box-shadow: rgba(0, 0, 0, 0.4) 0px 0px 5px inset;
        }

        #spin:active:after {
        font-size: 15px;	
        }

        /* Shine effect on wheel */
        #shine {
        width: 250px;
        height: 250px;
        position: absolute;
        top: 0;
        left: 0;
        background: radial-gradient(circle, rgba(255, 255, 255, 1) 0%, rgba(255, 255, 255, 0.99) 1%, rgba(255, 255, 255, 0.91) 9%, rgba(255, 255, 255, 0) 100%);
        opacity: 0.1;
        }

        /* Spin animation */
        @keyframes hh {
        0%, 100% {
            transform: rotate(0deg);
        }
        50% {
            transform: rotate(7deg);
        }
        }

        .spin {
        animation: hh 0.1s;
        }

  </style>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    let clicks = <?=$x?>;
  </script>
</head>
<body>


<div id="wrapper">
            
        <div id="wheel">
            <div id="inner-wheel">
                <div class="sec" data-name="12"><span class="fa">12</span></div>
                <div class="sec" data-name="10"><span class="fa">10</span></div>
                <div class="sec" data-name="16"><span class="fa">16</span></div>
                <div class="sec" data-name="09"><span class="fa">09</span></div>
                <div class="sec" data-name="34"><span class="fa">34</span></div>
                <div class="sec" data-name="23"><span class="fa">23</span></div>
            </div>       
           
            <div id="spin">
                <div id="inner-spin"></div>
            </div>
            
            <div id="shine"></div>
        </div>
        
        
        <div id="txt"></div>
  </div>
  <h1 style="margin-top: 50px; text-align: center; color: black;">Lorem ipsum, dolor sit amet consectetur adipisicing.</h1>
  <p style="margin: 50px; color: black;">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Animi odit alias repellendus ipsa ullam ipsam optio totam quasi ex ducimus quia obcaecati neque voluptates aliquid reiciendis soluta inventore, debitis cupiditate. Lorem ipsum dolor sit amet consectetur adipisicing elit. Amet iusto obcaecati porro voluptates voluptatum, sunt architecto facilis magnam repellat asperiores perspiciatis ducimus, pariatur sit ex aliquam temporibus, aut facere in!</p>
  <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

  <!-- ======================================================================= -->
  <script>
    //set default degree (360*5)
    var degree = 1800;
    //number of clicks = 0
    var position = [];
    var position_name = [];
    var position_left = [];

    $(document).ready(function () {

        /*WHEEL SPIN FUNCTION*/
        $('#spin').click(function () {

            //add 1 every click
            if(clicks < 1){
                    
                clicks++;

                var extraDegree = Math.floor(Math.random() * (360 - 1 + 1)) + 1;
                totalDegree = degree + (extraDegree * Math.floor(Math.random() * 15) + 1);

                console.log(totalDegree);

                var function_call = false;
                $('#wheel .sec').each(function () {
                    var t = $(this);
                    var noY = 0;

                    var c = 0;
                    var n = 700;
                    var interval = setInterval(function () {
                        c++;
                        if (c === n) {
                            clearInterval(interval);
                        }

                        var aoY = t.offset().top;
                        $("#txt").html(aoY);
                    
                        if (aoY < 23.89) {
                            console.log('<<<<<<<<');
                            $('#spin').addClass('spin');
                            setTimeout(function () {
                                $('#spin').removeClass('spin');
                            }, 100);
                        }

                        if (c == n) {
                            if (function_call == false) {
                                console.log('done');
                                console.log('ans', t.data('name'));
                                function_call = true;
                                getCounterData(aoY);

                            }

                        }
                    }, 10);

                    $('#inner-wheel').css({
                        'transform': 'rotate(' + totalDegree + 'deg)'
                    });

                    noY = t.offset().top;

                });
            }else{
                Swal.fire({
                    icon: 'error',
                    title: 'Opps...',
                    text: "You don't have spin, please refer now"
                    });
            }
        });
        function setPosition() {
            position = [];
            position_name = [];
            position_left = [];
            console.log('reset');
            $('.sec').each(function () {
                var pos = $(this).offset().top;
                var left_pos = $(this).offset().left;
                position_left.push(left_pos);
                position.push(pos);
                position_name.push($(this).data('name'));
                $(this).attr('data-position', pos);
            });
        }
        setPosition();

        //console.log(position); 


        function getCounterData(num) {
            setPosition();
            //console.log("position",position_left,position_name);
            current = position[0];
            current_name = position_name[0];
            console.log(current_name);
            var $i = 0;
            position = sortWithIndeces(position);
            console.log('wqewew', position, position[1], position.sortIndices[1]); current_name = position_name[position.sortIndices[1]];
            //console.log('kk',current_name);
            location.href = "spin.php?dobvofdbodosogvbodfobof=sofgdhosghvodehgddu&z="+current_name;
            setPosition();
        }

    });//DOCUMENT READY 


    function sortWithIndeces(toSort) {
        for (var i = 0; i < toSort.length; i++) {
            toSort[i] = [toSort[i], i];
        }
        toSort.sort(function (left, right) {
            return left[0] < right[0] ? -1 : 1;
        });
        toSort.sortIndices = [];
        for (var j = 0; j < toSort.length; j++) {
            toSort.sortIndices.push(toSort[j][1]);
            toSort[j] = toSort[j][0];
        }
        return toSort;
    }
  </script>
  <!-- ======================================================================= -->
  </body>
</html>
<?php } ?>