<?php
//In Terminal:
// cd /Applications/XAMPP
//cd /Applications/XAMPP/xamppfiles/bin
//./mysql -u root -p
//Just hit the 'Enter' key when password is prompted as there's no password yet
//type -  show databases;

//Plan our database:
//1. database : phpbasic
//2. table : student

//id int(3) - 3 means three digits - it can contain from no. 1 to 999. If > 999, it will not include in the database.

//id int - let it empty as it will find the biggest number according to its capacity

//id int primary key - make the id as primary key

//id int primary key auto_increment - auto_increment is an attribute to make it increase automatically

/*
//six fields in student table in phpbasic database:

id int primary key auto_increment 
name varchar(100) - maximum 100 digit of characters
srn varchar(10)
email varchar(100)
faculty varchar(100)
photo varchar(100)
*/

/*
To create database in terminal:
//1. create database phpbasic;
//2. show databases; - to check database
//3. use phpbasic; - to use the database
//4. create table student ( - to create table
-> id int primary key auto_increment, 
-> name varchar(100),
-> srn char(9), - this one is if you're confirm its 9 digits. If not, use srn varchar
-> email varchar(100),
-> faculty varchar(100),
-> photo varchar(100)
-> );
//5.  show tables; - to show the table
//6. describe student; - to look its structure.
//7. insert into student values () - to insert data | id no need to fill ('') just leave it as empty string, as it will be filled automatically by mysql.
//8.  insert into student values ('', 'Adrian Nandu', '08040506', 'adriannandu@mit.edu', 'Computer Science', 'adrian.jpg'); - the complete one but will produce error
//8b. insert into student values ('1', 'Adrian Nandu', '08040506', 'adriannandu@mit.edu', 'Computer Science', 'adrian.jpg'); - the correct one
//9. select * from student; - to check table
//10. select srn from student; - to display only the srn.
//11. select name, srn from student; - to display name and srn.
//12.  select * from student where srn = '08040456'; - to select a student based on srn.
//13. update student set faculty = 'Islamic Finance' where id = 3; - to update faculty | Or can use below code:
//14. update student set faculty = 'Islamic Finance' where srn - use whichever is unique
//15. delete from student where id = 3; - to delete a student 
//16. drop table student; - to delete table.
//17. select * from student; - to check back after delete | or,
//18. show tables; 
//19. drop database phpbasic; - to delete database.
//20. show databases; - to check database.

 

//id int(11) - why 11 - its capacity for int data type. If it's empty, it will be 11.  
//if error, don't worry, just repeat it



*/


?>