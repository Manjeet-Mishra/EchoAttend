<x-app-layout>

<style>

/* RESET */

*{
margin:0;
padding:0;
box-sizing:border-box;
}

body{
font-family:Inter,Segoe UI;
background:#f1f5f9;
}


/* LAYOUT */

.layout{
display:flex;
min-height:100vh;
padding-top: 50px;
}

/* SIDEBAR */

aside{

width:240px;
background:linear-gradient(180deg,#020617,#020617);
color:white;

}

.logo{

padding:22px;
font-size:20px;
font-weight:700;
border-bottom:1px solid #1e293b;

}

aside nav{

margin-top:10px;

}

aside nav a{

display:flex;
gap:10px;
align-items:center;
padding:14px 22px;
color:#cbd5e1;
text-decoration:none;
transition:.3s;
font-size:15px;

}

aside nav a:hover{

background:#2563eb;
color:white;
}


/* MAIN */

.main-panel{

flex:1;

}


/* HEADER */

header{

background:white;
padding:18px 25px;
box-shadow:0 5px 15px rgba(0,0,0,0.05);

font-weight:600;

}


/* MARQUEE */

.notice{

background:#2563eb;
color:white;
padding:6px;

}


/* MAIN CONTENT */

main{

padding:30px;

}


/* ATTENDANCE CARD */

.attendance-card{

background:white;
border-radius:20px;
padding:30px;
box-shadow:0px 10px 30px rgba(0,0,0,0.08);

}

.attendance-card h3{

margin-bottom:20px;
font-size:18px;

}


/* CAMERA BOX */

.camera-box{

display:flex;
flex-direction:column;
align-items:center;
gap:20px;

}


/* VIDEO FIX */

#camera{

width:320px;
height:240px;

background:black;

border-radius:14px;

border:4px solid #2563eb;

object-fit:cover;

}


/* BUTTON */

.btn-main{

background:#16a34a;

color:white;

padding:14px 40px;

border:none;

border-radius:10px;

font-size:16px;

font-weight:700;

cursor:pointer;

transition:.3s;

}

.btn-main:hover{

background:#15803d;

transform:scale(1.05);

}


/* STATS */

.stats{

margin-top:25px;

display:grid;

grid-template-columns:repeat(auto-fit,minmax(250px,1fr));

gap:20px;

}

.stat{

background:white;

border-radius:16px;

padding:30px;

text-align:center;

text-decoration:none;

color:black;

box-shadow:0px 6px 20px rgba(0,0,0,0.07);

transition:.3s;

}

.stat:hover{

transform:translateY(-5px);

}


.stat h4{

color:#64748b;

margin-bottom:10px;

}


.stat p{

font-size:32px;

font-weight:700;

}



/* MOBILE */

@media(max-width:768px){

.layout{

flex-direction:column;

}

aside{

width:100%;

}

#camera{

width:100%;

height:auto;

}

}

</style>


<div class="layout">


<aside>

<div class="logo">

📊 Manager Panel

</div>

<nav>

<a href="#">🏠 Dashboard</a>

<a href="{{ route('manager.attendance') }}">
📅 Attendance
</a>

<a href="{{ route('manager.team') }}">
👥 My Team
</a>

<a href="{{ route('manager.site-data') }}">
📡 Site Data
</a>

<a href="{{ route('manager.leaves') }}">
📝 Leave
</a>

<a href="{{ route('manager.conveyance.index') }}">
🚗 Conveyance
</a>

<a href="#">
⚙️ Profile
</a>

</nav>

</aside>


<div class="main-panel">


<header>

<h2>

Welcome, {{ $manager->name }}

</h2>

<div>

📍 Manager Dashboard

</div>

</header>


<div class="notice">

<marquee>

✔ Attendance system active |
✔ GPS Enabled |
✔ Camera Enabled |
✔ Welcome {{ $manager->name }}

</marquee>

</div>


<main>


<div class="attendance-card">

<h3>

📸 My Attendance ({{ now()->toDateString() }})

</h3>

@php
$isCheckedIn = $attendance && $attendance->status === 'present' && !$attendance->checkout_time;
@endphp

<form id="attendance-form" method="POST" action="{{ route('manager.attendance.action') }}">

@csrf

<input type="hidden" name="employee_id" value="{{ $manager->id }}">

<input type="hidden" id="latitude" name="latitude">

<input type="hidden" id="longitude" name="longitude">

<input type="hidden" id="photo_data" name="photo_data">


<div class="camera-box">

<video id="camera" autoplay playsinline></video>

<canvas id="canvas" hidden></canvas>


<button type="button" id="checkin-btn" class="btn-main">

{{ $isCheckedIn ? '⏹ Check-Out' : '✅ Check-In' }}

</button>


</div>

</form>

</div>


<div class="stats">

<a class="stat" href="{{ route('manager.attendance', ['filter' => 'all']) }}">

<h4>Total Members</h4>

<p>

{{ $teamCount ?? 0 }}

</p>

</a>


<a class="stat" href="{{ route('manager.attendance', ['filter' => 'present']) }}">

<h4>Present Today</h4>

<p style="color:#16a34a">

{{ $presentCount ?? 0 }}

</p>

</a>


<a class="stat" href="{{ route('manager.attendance', ['filter' => 'absent']) }}">

<h4>Absent Today</h4>

<p style="color:#dc2626">

{{ $absentCount ?? 0 }}

</p>

</a>


</div>


</main>


</div>

</div>

<script>

document.addEventListener("DOMContentLoaded",()=>{

const video=document.getElementById('camera');
const canvas=document.getElementById('canvas');
const btn=document.getElementById('checkin-btn');
const form=document.getElementById('attendance-form');


navigator.mediaDevices.getUserMedia({
video:{ facingMode:"user" }
})
.then(stream=>{
video.srcObject=stream;
})
.catch(err=>{
alert("Camera access required");
});


btn.addEventListener('click',()=>{

const ctx=canvas.getContext('2d');

canvas.width=video.videoWidth;
canvas.height=video.videoHeight;

ctx.drawImage(video,0,0);

document.getElementById('photo_data').value=
canvas.toDataURL('image/jpeg',0.4);


navigator.geolocation.getCurrentPosition(pos=>{

latitude.value=pos.coords.latitude;
longitude.value=pos.coords.longitude;

setTimeout(()=>{
form.submit();
},1500);

});

});


});

</script>

</x-app-layout>