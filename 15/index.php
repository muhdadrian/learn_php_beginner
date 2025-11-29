<?php
//php has many 'Built-in Function' to make it easier for us to do apps
// User-Defined Function - that we make on our own.

//built-in function

//1. Date/Time 
//time()
//date()
//mktime()
//strtotime()

//date()
//we call a function in php library
//there's a function that required as to put parameter/argument

//date("l");
//this already okay but there's nothing to be displayed as there's no echo keyword at the front

//echo date("l"); //today's day

//echo date("d"); //today's date

//echo date("M"); //month | m lowercase is also a month but in number

//echo date("l, d-M-Y");

// Time
//time(); //can use empty parameter - it already has its value but is yet to be displayed

//echo time(); //UNIX Timestamp / EPOCH time - the time that has occured since 1 January 1970 until this moment

 //echo date("l", time() + 172800);
 //60 * 60 * 24 * 2 = 172,800 -> to count the seconds in two days
 //to display day on the next two days

 //echo date("l", time() + 60*60*24*100);// the day in 100 days from todays -> use php function to calculate instead of calculating it manually

 //echo date("l", time() - 60*60*24*100); // to calculate the 100 days before today

 //echo date("d-M-Y", time() - 60*60*24*100);

//Or remove the dash line and using only space

//echo date("d M Y", time() - 60*60*24*100);

//to search the day we were born by using mktime
//mktime - to make own time that has passed from 1 January 1970 to the time that we want

//there are 6 parameters
//mktime(0,0,0,0,0,0,0);//hour, minutes, seconds, month, day, year 

//echo mktime(0,0,0,8,6,1982);// this is the seconds that has passed from 1 January 1972 until 6 August 1982

//echo date("l", mktime(0,0,0,8,6,1982)); //the day I was born

//strtotime
//echo strtotime("6 Aug 1982");
//echo date("l", strtotime("6 Aug 1982"));//it conversely with mktime | you input string, but the result is same 
//can use "aug", "Aug", "august" or "August".
?>