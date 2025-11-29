//fetch the needed elements

let keyword = document.getElementById("keyword");
let findButton = document.getElementById("find-button");
let container = document.getElementById("container");

//add event when keyword is written
keyword.addEventListener("keyup", function () {
  //do object ajax
  let xhr = new XMLHttpRequest();

  //check ajax readiness
  xhr.onreadystatechange = function () {
    if (xhr.readyState === 4 && xhr.status === 200) {
      //console.log("ajax ok!");
      //console.log(xhr.responseText); //responseText is whatever the content available in the source. In our case is try.txt. It will display Hello World!
      //container.innerHTML = xhr.responseText; //whatever we key in, the Hello World! from try.txt will be displayed in web page
      container.innerHTML = xhr.responseText;
    }
  };

  //ajax execution
  //xhr.open("GET", "ajax/try.txt", true); //1st para is request method, the 2nd para is its source, 3rd para is asyn or synchronous (true is async | false is sync). But, if false, better don't use ajax

  xhr.open("GET", "ajax/student.php?keyword=" + keyword.value, true); //try type <h1>Hello World</h1> in student.php and then try to key in something in input. It will display Hello World
  //?keyword = ... we are sending the keyword, while 'accessing the file (before the ? means ajax/student.php)'
  xhr.send(); //final execution

  //to check ajax ok or not, open console, and type something in input. If the message is ajax ok!, then it's working due to   console.log("ajax ok!");
});
