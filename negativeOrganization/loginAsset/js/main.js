$(function() {
	'use strict';
  $('.form-control').on('input', function() {
	  var $field = $(this).closest('.form-group');
	  if (this.value) {
	    $field.addClass('field--not-empty');
	  } else {
	    $field.removeClass('field--not-empty');
	  }
	});

});
$('#username').keyup(function(event){
	if(event.keyCode == 13){
   event.preventDefault();
   submitLogin();
  }
});
$('#password').keyup(function(event){
	if(event.keyCode == 13){
   event.preventDefault();
   submitLogin();
  }
});
function submitLogin()
{
	var username = $("#username").val();
	var password = $("#password").val();
	
	if(username=="")
	{
		alert("Please Provide User Name Befor Submit.");
		return;
	}
	else if(password=="")
	{
		alert("Please Provide Password Befor Submit.");
		return;
	}
	else
	{
		$("#submitForm").submit();
	}
} 