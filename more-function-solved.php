<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>More Functions</title>

    <link rel="stylesheet" href="more_function.css">

</head>
<body>


    <!-- TEMPERATURE FAHRENHEIT CONVERTER  -->
      <?php 

        $fahrenheitToCelsius = fn($f) => ($f - 32) * 5 / 9;
        $degToConvert = 60;

        $baseTemp = 32;
            //   
        $hardFarenHeightToCelsius = function($f) use ($baseTemp){
            return ($f - $baseTemp) * 5 /9;
        };

    ?>


    <!--   -->
    <?php
    
        $names = ["Jhunguide","Vanessa","Ian","Jayvee"];
    
        
        function uppserCase($names){
            foreach($names as $n){
                $upperCased = strtoupper($n);
                echo $upperCased . '<br><br>'; 
            }
        }
       
    ?>

    <?php 

        $sentence = 'The quick brown fox jumped over the lazy dog';
   

        function longestWordFinder($sentence){
            
            $words = explode(' ',$sentence);
            $longestWord = "";
        
            foreach($words as $word){
                
                $word = trim($word);

                if(strlen($word) > strlen($longestWord) || $longestWord === ""){
                    $longestWord = $word;
                };
            }
            
            return $longestWord;

        }

        $longestWord = longestWordFinder($sentence);
       
    ?>

    
    <main class="main_wrapper">

        <!-- SIDEBAR -->
        <div class="container sidebar">

            <ul class="logo_div"></ul>
            <ul class="button_div">

                <a href="average-salary-challenge-solved.php"  class="sb_links salary-nav">Salary</a>
                <a href="more-function-solved.php" class="sb_links temperature-nav">Temperature</a>

            </ul>

        </div>


        <!-- HEADER -->
        <div class="container header"></div>

        <!-- NUMBER DIV -->
        <div class="container number_div">

            
            <ul class="nd temperature">
                
                <ol class="ol label_ol">
                    <label>Celcius</label>
                </ol>

                <ol class="ol data_ol">
                    <p><?php   echo $degToConvert . '&degF = ' . round($fahrenheitToCelsius($degToConvert),2) . '&degC';
                ?></p>
                </ol>

            </ul>
            <ul class="nd uppercase" >

                <ol class="label_ol">
                    <label>UpperCase</label>
                </ol>

                <ol class="data_ol" style="flex-direction: column;">
                    <p><?php  uppserCase($names) . '+' ?></p>  
                </ol>

            </ul>

            <ul class="nd">

              <ol class="label_ol">
                    <label>Longest Word</label>
                </ol>

                <ol class="data_ol">
                    <p><?php echo $longestWord;   ?></p>
                </ol>


            </ul>

            

        </div>


        <!-- MAIN WORKSPACE -->
        <div class="container workspace">

           <ul class="wp_part header"></ul>

            <ul class="wp_part main_content">



            </ul>


        </div>


    </main>

  
    



    
</body>
</html>
