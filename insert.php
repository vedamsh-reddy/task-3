<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student System</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Segoe UI;
}

/* Background gradient */

body{
height:100vh;
display:flex;
flex-direction:column;
background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
color:white;
overflow:hidden;
}

/* HEADER */

.header{
display:flex;
justify-content:space-between;
align-items:center;
padding:20px 40px;
}

.logo{
font-size:20px;
font-weight:600;
letter-spacing:1px;
}

.login-btn{
padding:6px 15px;
font-size:13px;
background:rgba(255,255,255,0.15);
border:1px solid rgba(255,255,255,0.2);
border-radius:6px;
color:white;
cursor:pointer;
backdrop-filter:blur(10px);
transition:.3s;
}

.login-btn:hover{
background:rgba(255,255,255,0.25);
}

/* CENTER */

.main{
flex:1;
display:flex;
justify-content:center;
align-items:center;
}

/* GLASS CARD */

.container{
width:420px;
padding:35px;
border-radius:15px;

background:rgba(255,255,255,0.08);
border:1px solid rgba(255,255,255,0.2);

backdrop-filter:blur(20px);
-webkit-backdrop-filter:blur(20px);

box-shadow:
0 10px 40px rgba(0,0,0,0.4),
inset 0 0 20px rgba(255,255,255,0.05);

animation:float 6s ease-in-out infinite;
}

.title{
text-align:center;
margin-bottom:20px;
font-size:22px;
}

/* INPUTS */

input, select{
width:100%;
padding:12px;
margin:10px 0;
border-radius:8px;
border:1px solid rgba(255,255,255,0.15);

background:rgba(255,255,255,0.07);
color:white;

outline:none;
}

input::placeholder{
color:#ddd;
}

/* BUTTONS */

button{
width:100%;
padding:12px;
border:none;
border-radius:8px;
cursor:pointer;
margin-top:10px;
font-size:15px;
transition:.3s;
}

.register{
background:linear-gradient(45deg,#ff0080,#ff4da6);
color:white;
}

.register:hover{
transform:scale(1.05);
box-shadow:0 0 15px #ff0080;
}

.view{
background:linear-gradient(45deg,#00f7ff,#4df7ff);
color:black;
}

.view:hover{
transform:scale(1.05);
box-shadow:0 0 15px #00f7ff;
}

/* POPUP */

.popup{
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(0,0,0,0.5);
display:flex;
justify-content:center;
align-items:center;
visibility:hidden;
opacity:0;
transition:.4s;
}

.popup.show{
visibility:visible;
opacity:1;
}

.popup-box{
background:rgba(255,255,255,0.1);
border:1px solid rgba(255,255,255,0.2);
backdrop-filter:blur(20px);
padding:30px;
border-radius:12px;
text-align:center;
}

/* animation */

@keyframes float{
0%{transform:translateY(0)}
50%{transform:translateY(-10px)}
100%{transform:translateY(0)}
}

</style>
</head>

<body>

<div class="header">

<div class="logo">Student System</div>

<a href="login.php">
<button class="login-btn">Login</button>
</a>

</div>

<div class="main">

<div class="container">

<h2 class="title">Student Registration</h2>

<form action="insert.php" method="POST">

<input type="text" name="name" placeholder="Full Name" required>

<input type="email" name="email" placeholder="Email Address" required>

<input type="date" name="dob" required>

<select name="department" required>
<option value="">Select Department</option>
<option>CSE</option>
<option>ECE</option>
<option>IT</option>
<option>MECH</option>
</select>

<input type="text" name="phone" placeholder="Phone Number" required>

<button class="register">Register Student</button>

</form>

<a href="view.php">
<button class="view">View Students</button>
</a>

<a href="records.php">
<button class="view">Advanced Records</button>
</a>

</div>

</div>

</body>
</html>