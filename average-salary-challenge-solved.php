<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Average Salary</title>
    <link rel="stylesheet" href="challenge.css">
</head>
<body>


      <?php 
       
        $jobListings = [
            [
                'name' => 'Jhun',
                'title' => 'Frontend Developer',
                'salary' => 25000,
            ],
            [   
                'name' => 'Jayvee',
                'title' => 'Backend Developer',
                'salary' => 35000,
            ],
            [
                'name' => 'Ian',
                'title' => 'Fullstack',
                'salary' => 60000,
            ],
            [
                'name' => 'Vanessa',
                'title' => 'UI/UX',
                'salary' => 22000,
            ]
        
        
        ];

    
        function getSalary($jobListings){
            foreach ($jobListings as $job) {
                echo "<p>{$job['title']} - {$job['salary']}</p>";
            }
        }
       

        function calculateAverageSalary($jobListings) {
            $totalSalary = 0;
            $count = count($jobListings);

            foreach ($jobListings as $job) {
                $totalSalary += $job['salary'];
            }

            $averageSalary = ($count > 0) ? $totalSalary / $count : 0;

            return number_format($averageSalary, 2); // Format nicely
        }
    ?>


    
    <main class="main_wrapper">

        <!-- SIDEBAR -->
        <div class="container sidebar">

            <ul class="logo_div"></ul>
            <ul class="button_div">

                <a href="average-salary-challenge-solved.php" class="sb_links salary-nav">Salary</a>
                <a href="more-function-solved.php" class="sb_links temperature-nav">Temperature</a>

            </ul>

        </div>


        <!-- HEADER -->
        <div class="container header">header</div>

        <!-- NUMBER DIV -->
        <div class="container number_div">

            <ul class="nd average_salary">
                
                <ol class="ol label_ol">
                    <label>Average Salary</label>
                </ol>

                <ol class="ol data_ol">
                    <p><?php echo calculateAverageSalary($jobListings); ?></p>
                </ol>

            </ul>
            <ul class="nd">

                <ol class="label_ol">
                    <label></label>
                </ol>

                <ol class="data_ol">
                    <p></p>
                </ol>

            </ul>

            <ul class="nd">

              <ol class="label_ol">
                    <label></label>
                </ol>

                <ol class="data_ol">
                    <p></p>
                </ol>


            </ul>

        </div>


        <!-- MAIN WORKSPACE -->
        <div class="container workspace">

            <ul class="wp_part header">header</ul>

            <ul class="wp_part main_content">

                <ol class="table_frame">
                    
                    <table>

                        <tr class="header_tr">
                            <th>Name</th>
                            <th>Job</th>
                            <th>Salary</th>
                        </tr>

                        <?php 

                        foreach($jobListings as $jobs){
                            echo "<tr class='data_tr'>
                                    <td>{$jobs["name"]}</td>
                                    <td>{$jobs["title"]}</td>
                                    <td>{$jobs["salary"]}</td>
                                    </tr> ";
                        }
                        
                        ?>
                      
                    </table>

                </ol>


            </ul>

        </div>


    </main>

  
    



    
</body>
</html>
