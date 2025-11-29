//$ = jQuery
//$(document) means jQuery please take me a document
$(document).ready(function () {
  //hide our find button
  $("#find-button").hide();

  //event when keyword is written
  //on = addEventListener
  //val = value
  //load can only be used by using $_GET method only. If post, need to use another ajax function
  $("#keyword").on("keyup", function () {
    //display the loading icon
    $(".loader").show();

    //ajax using load
    $("#container").load("ajax/student.php?keyword=" + $("#keyword").val());

    //$.get()
    $.get("ajax/student.php?keyword=" + $("#keyword").val(), function (data) {
      $("#container").html(data);
      $(".loader").hide();
    });
  });
});
