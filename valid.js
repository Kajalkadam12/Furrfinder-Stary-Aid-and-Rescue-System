
        function data()
        {
            var a = document.getElementById("a").value;
            var b = document.getElementById("b").value;
            var c = document.getElementById("c").value;
            var d = document.getElementById("d").value;

            var n1 = document.getElementById("n1").value;
           

            if(a=="" || b=="" |c=="" || d=="" ||n1=="" )
        {
            alert("All fields are mandatory");
            return false;
        }
            else if(c.length<10 || c.length>10)
               
        {
            alert("Please Enter 10 digit number");
            return false;
        }
        else if(isNaN(c))
        {
            alert("Only digits are allowed , alphabats are not allowed");
            return false;
        }
        else if(!b.value.match(/^[A-Za-z\._\-0-9][@][A-Za-z][\.][a-z]{2,4}$/))
        {
            alert("Enter valid email");
            return false;
        }
        else
        {
        return true;
        }

        }

