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
}

/* DARK OVERLAY */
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

@yield('content')

</div>

</body>
</html>