 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>form</title>
    <link rel="stylesheet" href="form.css">
    <script src="valid.js"></script>
    <style>
        .container { 
    width: 80%; 
    margin: auto; 
    padding: 20px; 
    background-color: rgba(255, 255, 255, 0.8); /* Slightly transparent white background for readability */
    border-radius: 10px;
    margin-top: 50px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}
    </style>

</head>
<body>
<div class="container">


    <form  action="submit.php" method="POST" >


       
        <div class="form">
        <div class="container">
            
            <center>
                <marquee behavior="" direction="right to left">Welcome to FurrFinder</marquee>
                <h2> User Information </h2>
        <br>User Name : <input class = "box" type="text" class="box" name="username" placeholder="Enter Your name" id="a"><br>
        <br>User Email : <input type="email" name="Email" placeholder="Enter Your Email" id="b"><br>
        <br>Phone number : <input type="text" name="PhoneNumber" placeholder="Enter Your phone number" id="c" ><br>
        <br>Injury Status : <input type="radio" name="Injury_Status"  value="1" id="d">HIGH<br>
        <br>  <input type="radio" name="Injury_Status"  value="2" > MEDIUM <br>
        <br>  <input type="radio" name="Injury_Status"  value="3" > LOW <br>

    </center>
    </div>
</div>
<br>
<br>
<br>
<br>
    <div class="form2">
    <div class="container">
        <center>
        <h2> Animal Information </h2>
        <br>Address of Animal : <input type="address" name="Address" placeholder="Enter Address of Animal" id="n1"> <br>
        <br>Category : <select name="Category" >
            <option value="1">Dog</option>
            <option value="2">Cat</option>
           
        </select>
        <br>
        <br>Status : <input type="radio" name="Status" value="1">Injured <br>
                    <br> <input type="radio" name="Status" value="2">Skin disease <br>
                      <br> <input type="radio" name="Status" value="3">Accident

                      <br>
                      <br>
                   
                      <input type="submit" name="Submit" value="Submit" onclick="return data() ">
                   
                      <input type="reset" name="clear" value="clear">
                   
    </center>
        </div>
</div>
    </form>
    </form>
</div>
</body>
</html>


