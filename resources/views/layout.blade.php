<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Anthony Video Portfolio</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#0f0f0f;
color:white;
font-family:Arial;
}

.navbar{
background:#111;
border-bottom:1px solid rgba(255,255,255,0.15);
padding:18px 0;
font-size:18px;
}

.video-card{
background:#1c1c1c;
padding:10px;
border-radius:8px;
transition:0.3s;
}

.video-card:hover{
transform:scale(1.05);
}

.video-card img{
width:100%;
border-radius:6px;
}

#bg-video{
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
object-fit:cover;
z-index:-2;
filter: blur(8px) brightness(0.6);
}

body::before{
content:"";
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(0,0,0,0.75);
z-index:-1;
}

.hero-section{
min-height:90vh;
display:flex;
align-items:flex-start;
justify-content:center;
text-align:center;
padding-top:120px;
}

.hero-section h1{
font-size:3rem;
font-weight:600;
}

.hero-section h3{
font-size:1.6rem;
}

.hero-section img{
width:200px;
height:200px;
object-fit:cover;
}

.skill-card{
background:#1c1c1c;
border:none;
border-radius:12px;
overflow:hidden;
transition:0.3s;
}

.skill-card:hover{
transform:translateY(-6px);
box-shadow:0 10px 25px rgba(0,0,0,0.6);
}

.skill-img{
max-height:100px;
width:auto;
object-fit:contain;
}

.skill-image{
height:120px;
display:flex;
align-items:center;
justify-content:center;

margin-bottom:15px;
}

.skill-card img{
height:180px;
object-fit:cover;
border-radius:10px 10px 0 0;
}

.skill-card{
background:#1c1c1c;
border-radius:12px;
padding:25px;
text-align:center;

display:flex;
flex-direction:column;
align-items:center;

height:280px;
}

.skill-card:hover{
transform:translateY(-6px);
box-shadow:0 10px 25px rgba(0,0,0,0.6);
}

.card-title{
color:white;
font-weight:600;
margin-bottom:8px;
}

.card-text{
color:#cfcfcf;
font-size:14px;
}

.card-body{
text-align:center;
padding:15px;
}

.card-title{
color:white;
font-weight:600;
font-size:18px;
}

.card-img-top{
height:140px;
display:flex;
align-items:center;
justify-content:center;
background:transparent;
}

.skills-grid .col-md-4{
border-right:1px solid rgba(255,255,255,0.15);
}

.skills-grid .col-md-4:nth-child(3n){
border-right:none;
}

.skills-grid .col-md-4:nth-child(-n+3){
border-bottom:1px solid rgba(255,255,255,0.15);
padding-bottom:30px;
margin-bottom:30px;
}

.projects-container{
max-width:900px;
margin:auto;
}

.video-card{
background:#1c1c1c;
padding:15px;
border-radius:10px;
text-align:center;
height:100%;
display:flex;
flex-direction:column;
justify-content:center;
align-items:center;
}

.video-card img{
width:100%;
max-height:180px;
object-fit:cover;
border-radius:8px;
margin-bottom:10px;
}

.experience-container{
max-width:1100px;
margin:auto;
}

.experience-card{
background:#1c1c1c;
padding:20px;
border-radius:12px;
text-align:center;
height:100%;
display:flex;
flex-direction:column;
justify-content:center;
transition:0.3s;
}

.experience-card:hover{
transform:translateY(-5px);
}

.experience-card h5{
font-weight:600;
margin-bottom:8px;
}

.exp-company{
font-size:22px;
font-weight:600;
margin-bottom:12px;
}

.exp-role{
color:#ff4d5a;
font-size:15px;
font-weight:500;
margin-bottom:8px;
}

.exp-date{
font-size:14px;
color:#bdbdbd;
margin-bottom:16px;
}

.exp-desc{
font-size:14px;
color:#cfcfcf;
line-height:1.6;
max-width:260px;
margin:auto;
}

.experience-wrapper{
max-width:1500px;
margin:auto;
padding-top:40px;
}

.experience-container{
max-width:1100px;
margin:auto;
}

.experience-card{
background:#1a1a1a;

border-radius:16px;

padding:40px 30px;

text-align:center;

height:100%;

display:flex;
flex-direction:column;
justify-content:center;

transition:0.3s;

border:1px solid rgba(255,255,255,0.05);
}

.experience-card:hover{
transform:translateY(-8px);
box-shadow:0 20px 40px rgba(0,0,0,0.6);
border:1px solid rgba(255,255,255,0.12);
}

.experience-card h4{
font-size:20px;
font-weight:600;
margin-bottom:8px;
}

.exp-role{
color:#ff4d5a;
font-weight:500;

margin-bottom:6px;
}

.exp-date{
font-size:14px;
color:#cfcfcf;

margin-bottom:15px;
}

.exp-desc{
font-size:14px;
color:#d0d0d0;

max-width:260px;
min-height:90px;
}

.exp-content{
display:flex;
flex-direction:column;
align-items:center;

height:100%;
}

.contact-wrapper{
max-width:800px;
margin:auto;
}

.contact-box{
background:#1c1c1c;

padding:40px;

border-radius:16px;

text-align:center;

font-size:16px;

line-height:1.8;

border:1px solid rgba(255,255,255,0.05);

transition:0.3s;
}

.contact-box:hover{
transform:translateY(-5px);
box-shadow:0 20px 40px rgba(0,0,0,0.6);
}

.contact-box a{
color:#ff4d5a;
text-decoration:none;
}

.contact-box a:hover{
text-decoration:underline;
}

</style>

</head>

<body>

<video autoplay muted loop id="bg-video">
    <source src="{{ asset('images/Backgroundclip.mp4') }}" type="video/mp4">
</video>

<nav class="navbar navbar-expand-lg navbar-dark">

<div class="container">

<a class="navbar-brand" href="/">Anthony735</a>

<div>

<a class="nav-link d-inline text-white" href="/">Home</a>
<span class="text-secondary"> | </span>

<a class="nav-link d-inline text-white" href="/skills">Skills</a>
<span class="text-secondary"> | </span>

<a class="nav-link d-inline text-white" href="/projects">Projects</a>
<span class="text-secondary"> | </span>

<a class="nav-link d-inline text-white" href="/experience">Experience</a>
<span class="text-secondary"> | </span>

<a class="nav-link d-inline text-white" href="/contact">Contact</a>

</div>

</div>

</nav>

<div class="container mt-5">

@if(session('error'))
<div style="
background:#ff4d5a;
color:white;
padding:12px;
border-radius:8px;
text-align:center;
margin-bottom:20px;
">
{{ session('error') }}
</div>
@endif

@yield('content')

</div>

</body>
</html>