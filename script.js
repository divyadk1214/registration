$(function(){
  function bad(el,msg){ $(el).addClass('invalid').next('.err').text(msg).show(); return false; }
  function good(el){ $(el).removeClass('invalid').next('.err').hide(); return true; }
  $('#regForm').on('submit',function(e){
    var ok=true;
    var name=$('#fullname'), email=$('#email'), phone=$('#phone'), dob=$('#dob'), course=$('#course'), addr=$('#address');
    ok&=/^[A-Za-z .]{3,}$/.test(name.val().trim())?good(name):bad(name,'Enter a valid name (letters only, min 3).');
    ok&=/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(email.val())?good(email):bad(email,'Enter a valid email.');
    ok&=/^[6-9][0-9]{9}$/.test(phone.val())?good(phone):bad(phone,'Enter a valid 10-digit mobile number.');
    ok&=dob.val()?good(dob):bad(dob,'Select your date of birth.');
    ok&=course.val()?good(course):bad(course,'Select a course.');
    ok&=addr.val().trim().length>=10?good(addr):bad(addr,'Address must be at least 10 characters.');
    if(!$('input[name=gender]:checked').length){ $('#gErr').show(); ok=false; } else $('#gErr').hide();
    if(!ok) e.preventDefault();
  });
  $('#regForm input,#regForm select,#regForm textarea').on('input change',function(){ $(this).removeClass('invalid').next('.err').hide(); });
});
