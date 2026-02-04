document.addEventListener('DOMContentLoaded',()=>{
    document.getElementById('signform').addEventListener('submit',(event)=>{
        event.preventDefault();
        var p1=document.getElementById('password').value;
        var p2=document.getElementById('pass2').value;
        if(p1===p2)
          
         document.getElementById('signform').submit();
       else alert('前后两次密码不相同，请重新输入！');
        
    });
    
    })
    
    