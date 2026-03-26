<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<style>

/* RESET */

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Segoe UI, sans-serif;
}

/* BODY */

body{
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
overflow:hidden;
color:white;
}

/* LIQUID BLOBS */

.blob{
position:absolute;
width:380px;
height:380px;
background:linear-gradient(45deg,#00f7ff,#ff0080);
border-radius:50%;
filter:blur(120px);
opacity:.45;
animation:blobMove 12s infinite alternate;
}

.blob2{
top:65%;
left:65%;
animation-duration:16s;
}

@keyframes blobMove{
0%{transform:translate(-120px,-80px)}
100%{transform:translate(120px,80px)}
}

/* GLASS CARD */

.container{

position:relative;
z-index:2;

width:360px;
padding:40px;

background:rgba(255,255,255,0.08);
border:1px solid rgba(255,255,255,0.2);

border-radius:16px;

backdrop-filter:blur(20px);
-webkit-backdrop-filter:blur(20px);

box-shadow:0 25px 60px rgba(0,0,0,.5);

animation:floatCard 6s ease-in-out infinite;

}

/* TITLE */

h2{
text-align:center;
margin-bottom:25px;
font-weight:500;
}

/* INPUTS */

input{

width:100%;
padding:13px;

margin:10px 0;

border-radius:8px;
border:1px solid rgba(255,255,255,0.2);

background:rgba(255,255,255,0.07);
color:white;

outline:none;
transition:.3s;

}

/* INPUT FOCUS */

input:focus{
border-color:#00f7ff;
box-shadow:0 0 10px #00f7ff;
}

/* BUTTON */

button{

width:100%;
padding:13px;
margin-top:12px;

border:none;
border-radius:8px;

background:linear-gradient(45deg,#ff0080,#ff4da6);

color:white;
font-size:15px;

cursor:pointer;

transition:.3s;

}

button:hover{

transform:scale(1.05);

box-shadow:0 0 15px #ff0080;

}

/* ERROR */

.error{

color:#ff4d4d;
font-size:13px;
margin-top:4px;

}

/* FLOATING CARD */

@keyframes floatCard{

0%{transform:translateY(0)}
50%{transform:translateY(-10px)}
100%{transform:translateY(0)}

}

</style>

</head>

<body>

<!-- LIQUID BACKGROUND -->

<div class="blob"></div>
<div class="blob blob2"></div>

<!-- LOGIN CARD -->

<div class="container">

<h2>System Login</h2>

<form action="auth.php" method="POST" onsubmit="return validateForm()">

<input type="text" name="username" id="username" placeholder="Username">

<div id="userError" class="error"></div>

<input type="password" name="password" id="password" placeholder="Password">

<div id="passError" class="error"></div>

<button type="submit">Login</button>

</form>

</div>

<script>

function validateForm(){

let username=document.getElementById("username").value;
let password=document.getElementById("password").value;

let valid=true;

document.getElementById("userError").innerHTML="";
document.getElementById("passError").innerHTML="";

if(username==""){
document.getElementById("userError").innerHTML="Username required";
valid=false;
}

if(password==""){
document.getElementById("passError").innerHTML="Password required";
valid=false;
}

return valid;

}

</script>

</body>
</html>