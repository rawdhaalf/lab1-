<!DOCTYPE html>
<html>
    <head>
        <title>Lab 1: Lecture 3</title>
    </head>
    <body>
		<h1> This is your first lab. Good luck </h1>
		<p> Complete the lab by adding the necessary code following the given instructions. <p>
		
		<!-- In the line below, add the code to state this is the begining of a php code -->
        <?php
		   //Declare a variable name, which should have the value: Amna Rashed.
		   $name="Amna Rashed";
		
		   //Declare a variable birthday, which should have the value: 1962.
		   $birthday=1990;
		   
		   /*Declare a variable salary, which should have the value: 2500.58*/
		   $salary=2500.58;
		   
		   /*Declare a variable raise, which should have the value: 0.1 (0.1 represents a raise of 10%)*/
		   $raise=0.1;
		   
		   /*Declare a variable new_salary, which should represent the salary increased by raise */
		   $new_salary=$salary + (salary * raise);
		   
		   /*Declare a variable age, which should represent the user age */
		   $age=2025-$birthday; 
		   
		   
		    /*Declare a variable msg, which should contain a message by concatenating the different variables you declared.
			  An example of the message to be diplayed woul be:  
					Welcome Amna Rashed, your have recently turned 35 years old. 
					On this occasion, your salary is increased by '10%'. 
					Your new salary is therefore "27500.638".*/
			
			$msg= "welcome $name, you have recently turned $age years old.<br/>".
			 "On this occasion, your salary is increased by ($raise * 100)<br/>" 
			  Your new salary is therefore $new_salary<br/>" ;
		   
		   /* In a new line, display the message*/
           echo $msg;

		   /*In a new line, display 'The message length is: ', followed by the message length*/
		   echo "The message length is : . strlen($msg);
		   
		   # In the line below, add the code to state the end of the php code
        ?>
		<!-- add below: (a) two empty lines (new line), (b) the following text in italic: "This was a summary of the key concepts of Lecture-3." -->
		
		<br><br>
		<i> This was a summary of the key concepts of Lecture-3 </i>
		
    </body>
</html>
