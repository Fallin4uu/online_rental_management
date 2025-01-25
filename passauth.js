function validation()  
            {  
                var id=document.form1.email.value;  
                var ps=document.form1.password.value;  
                if(id.length=="" && ps.length=="") {  
                    alert("Email and Password fields are empty");  
                    return false;  
                }  
                else  
                {  
                    if(id.length=="") {  
                        alert("Enter email!");  
                        return false;  
                    }   
                    if (ps.length=="") {  
                    alert("Enter Password!");  
                    return false;  
                    }  
                }                             
            }