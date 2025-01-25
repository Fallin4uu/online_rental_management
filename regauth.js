function validation()  
            {  
                var usn=document.form2.username.value;  
                var fn=document.form2.firstname.value;
                //var ln=document.form2.lastname.value;
                var em=document.form2.email.value;
                var ps=document.form2.password.value;
                var ps2=document.form2.password2.value;
                if(usn.length=="" && fn.length=="" && em.length=="" && ps.length=="" && ps2.length=="") {  
                    alert("All fields are empty");  
                    return false;  
                }  
                else  
                {
                    if(usn.length=="") {  
                        alert("Enter Username!");  
                        return false;  
                    }   
                    if (fn.length=="") {  
                    alert("Enter First Name!");  
                    return false;  
                    }  
                    if(em.length=="") {  
                        alert("Enter email!");  
                        return false;  
                    }  
                    if(ps.length=="") {  
                        alert("Enter Password!");  
                        return false;  
                    }  
                    if(ps2.length=="") {  
                        alert("Retype Password!");  
                        return false;  
                    }  
                }                             
            }