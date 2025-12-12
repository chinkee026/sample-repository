<html>  
<body>  
<form method="post">  
Prelim Grade:  
<input type="number" name="prelim" /><br><br>  
Midterm Grade:  
<input type="number" name="midterm" /><br><br>  
Final Grade:  
<input type="number" name="finals" /><br><br>
<input  type="submit" name="submit" value="Compute">  
</form>  

<?php  
    if(isset($_POST['submit']))  
    {  
        $prelim = $_POST['prelim'];  
        $midterm = $_POST['midterm'];
        $finals = $_POST['finals'];
        $average =  ($prelim+$midterm+$finals)/3;     
        echo "The average is: ".$average;   
        
        if ($average < 75) {
            echo "</br> FAILED!";
        } else {
            echo "</br> PASSED!";
        }
       // echo nl2br ("\n PASSED!");

    }

?> 

</body>  
</html> 