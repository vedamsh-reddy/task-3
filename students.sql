<?php

$conn = mysqli_connect("localhost","root","","student_db");

$department="";
$sort="";

if(isset($_GET['department'])){
$department=$_GET['department'];
}

if(isset($_GET['sort'])){
$sort=$_GET['sort'];
}

$sql="SELECT * FROM students";

if($department!=""){
$sql.=" WHERE department='$department'";
}

if($sort=="name"){
$sql.=" ORDER BY name ASC";
}

if($sort=="dob"){
$sql.=" ORDER BY dob ASC";
}

$result=mysqli_query($conn,$sql);

$countQuery="SELECT department,COUNT(*) as total FROM students GROUP BY department";
$countResult=mysqli_query($conn,$countQuery);

?>

<!DOCTYPE html>
<html>
<head>
<title>Advanced Records</title>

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
min-height:100vh;
background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
color:white;
padding:40px;
overflow-x:hidden;
}

/* LIQUID BLOBS */

.blob{
position:absolute;
width:420px;
height:420px;
background:linear-gradient(45deg,#00f7ff,#ff0080);
border-radius:50%;
filter:blur(130px);
opacity:.45;
animation:blobMove 12s infinite alternate;
z-index:-1;
}

.blob2{
top:65%;
left:60%;
animation-duration:16s;
}

@keyframes blobMove{
0%{transform:translate(-120px,-80px)}
100%{transform:translate(120px,80px)}
}

/* TITLE */

h1{
text-align:center;
margin-bottom:30px;
font-weight:500;
}

/* GLASS PANEL */

.controls{

margin:auto;
width:500px;
padding:20px;

background:rgba(255,255,255,0.08);
border:1px solid rgba(255,255,255,0.2);
border-radius:14px;

backdrop-filter:blur(20px);

text-align:center;
margin-bottom:30px;

}

/* SELECTS */

select{

padding:10px;
border-radius:8px;
border:1px solid rgba(255,255,255,0.2);

background:rgba(255,255,255,0.07);
color:white;
margin:5px;

}

/* BUTTON */

button{

padding:10px 16px;
border:none;
border-radius:8px;

background:linear-gradient(45deg,#ff0080,#ff4da6);
color:white;

cursor:pointer;
transition:.3s;

}

button:hover{

transform:scale(1.05);
box-shadow:0 0 12px #ff0080;

}

/* TABLE CONTAINER */

.table-box{

background:rgba(255,255,255,0.08);
border:1px solid rgba(255,255,255,0.2);

border-radius:14px;
backdrop-filter:blur(20px);

padding:25px;

width:90%;
margin:auto;

box-shadow:0 20px 40px rgba(0,0,0,.5);

}

/* TABLE */

table{

width:100%;
border-collapse:collapse;

}

th{

padding:12px;
background:rgba(255,255,255,0.2);

}

td{

padding:10px;
text-align:center;

}

tr:nth-child(even){

background:rgba(255,255,255,0.05);

}

tr:hover{

background:rgba(255,255,255,0.12);

}

/* STATS */

.stats{

margin:40px auto;
width:300px;

background:rgba(255,255,255,0.08);
border:1px solid rgba(255,255,255,0.2);
border-radius:14px;

backdrop-filter:blur(20px);

padding:20px;
text-align:center;

}

/* BACK BUTTON */

.back{

display:block;
width:220px;
margin:30px auto;

text-align:center;

padding:12px;
border-radius:8px;

background:linear-gradient(45deg,#00f7ff,#4df7ff);

color:black;
text-decoration:none;

transition:.3s;

}

.back:hover{

transform:scale(1.05);
box-shadow:0 0 15px #00f7ff;

}

</style>

</head>

<body>

<div class="blob"></div>
<div class="blob blob2"></div>

<h1>Advanced Student Records</h1>

<div class="controls">

<form method="GET">

<select name="department">
<option value="">All Departments</option>
<option>CSE</option>
<option>ECE</option>
<option>IT</option>
<option>MECH</option>
</select>

<select name="sort">
<option value="">Sort</option>
<option value="name">Sort by Name</option>
<option value="dob">Sort by DOB</option>
</select>

<button type="submit">Apply</button>

</form>

</div>

<div class="table-box">

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>DOB</th>
<th>Department</th>
<th>Phone</th>
</tr>

<?php

while($row=mysqli_fetch_assoc($result)){

echo "<tr>
<td>".$row['id']."</td>
<td>".$row['name']."</td>
<td>".$row['email']."</td>
<td>".$row['dob']."</td>
<td>".$row['department']."</td>
<td>".$row['phone']."</td>
</tr>";

}

?>

</table>

</div>

<div class="stats">

<h3>Students per Department</h3>

<?php

while($row=mysqli_fetch_assoc($countResult)){
echo "<p>".$row['department']." : ".$row['total']."</p>";
}

?>

</div>

<a class="back" href="index.html">Back to Registration</a>

</body>
</html>