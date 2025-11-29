<?php
/*
File Handling
1. <input type='file'... -> to handle file

2. enctype (encoding type) - what type to handle file, before this we just handle text

3. $_FILES - one of superglobal variables -> this for handling the data in the input above 

4. move_uploaded_file: a function in PHP to upload the photo from computer to server.

5. we can also directly put the photo inside our database, as in SQL there's data type called BLOB(binary large object) - but we are not going to do this, as:
i) it will make the database size become big as we are not giving text input anymore and
ii) it will make the database heavy due to the big size. 
iii) we are working with file and the file is located in a directory and not in database. How we work? We'll upload the file in a directory, and the one to be inserted in the database is the name file. So there are two things:
a) file we'll upload in a directory
b) the photo file name, we'll keep in database as string  

6. All files such as delete.php etc should be kept in its own folder to make looked it neat.
*/

/*
array(5) {
  ["name"]=>
  string(7) "ekekeke"
  ["srn"]=>
  string(8) "12334556"
  ["email"]=>
  string(22) "alqamarsabah@gmail.com"
  ["faculty"]=>
  string(10) "Accounting"
  ["submit"]=>
  string(0) ""
}
array(1) {
  ["photo"]=>
  array(6) {
    ["name"]=>
    string(9) "fariq.jpg"
    ["full_path"]=>
    string(9) "fariq.jpg"
    ["type"]=>
    string(10) "image/jpeg"
    ["tmp_name"]=>
    string(45) "/Applications/XAMPP/xamppfiles/temp/php6pxdUa"
    ["error"]=>
    int(0)
    ["size"]=>
    int(10791)
  }
}

1. The array in the above is $_POST, while at below is $_FILES.

2. The elements in $_FILES are associative array. But, it's in two dimensions, which is different compared to $_POST.

3. The first dimension is ["photo"] from <input type="file" name="photo"..

4. The ["photo"] is an associative array, which has another associative array inside it.

5. ["name"] -> the file name that we upload

6. ["type"] -> to know what file we upload, the type is image/jpeg

7. ["tmp_name"] -> temporary place to keep the file that we upload. When we click the submit button, we already uploaded the file in the specified temporary storage. Then, when we really want to upload it, we move the file to the place that we want. So, the name of the function is move_uploaded_file

8. ["error"] -> this will output number. If the number is 0, it's not an error. But, other than 0, then it's error depends what number it is. For example, if the number is 4, there's no uploaded file. We'll use this for example if there's no uploaded file than we'll message our users to upload their files. Error occured due to several reasons. 

9. ["size"] -> the size in byte, we'll use this if the photo we upload has its max size.
*/

?>