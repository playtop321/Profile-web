<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SportXFest Profile</title>

<style>

body{
    margin:0;
    font-family:Arial, Helvetica, sans-serif;
    background:linear-gradient(135deg,#ff4b5c,#4facfe);
    color:white;
    overflow-x:hidden;
}


header{
    width:100%;
    height:80px;
    display:flex;
    justify-content:center;
    align-items:center;
    position:fixed;
    top:0;
    left:0;
    z-index:1000;
    background:rgba(0,0,0,0.18);
    backdrop-filter:blur(12px);
    border-bottom:1px solid rgba(255,255,255,0.15);
}

nav{
    display:flex;
    gap:20px;
}

nav a{
    text-decoration:none;
    color:white;
    font-size:18px;
    padding:10px 18px;
    border-radius:10px;
    transition:.3s;
}

nav a:hover{
    background:rgba(255,255,255,.15);
}

nav a.active{
    background:rgba(255,255,255,.2);
}

/* ================= TOP SECTION ================= */

.top{
    margin-top:130px;

    display:flex;
    justify-content:center;
    align-items:center;

    gap:90px;

    flex-wrap:wrap;
}

.logo{
    width:700px;
    max-width:100%;
}

.desc{
    width:560px;

    background:rgba(255,255,255,.15);

    padding:30px;

    border-radius:30px;

    border:1px solid rgba(255,255,255,.2);

    backdrop-filter:blur(10px);

    font-size:20px;
    line-height:2;
}

/* ================= CARD ================= */

.card-container{
    display:flex;
    justify-content:center;
    align-items:flex-start;

    gap:25px;

    flex-wrap:nowrap;

    margin-top:70px;
    padding:50px;
}

.card{
    width:220px;

    text-align:center;
    position:relative;

    padding-top:70px;
    padding-bottom:20px;

    background:rgba(255,255,255,0.12);

    border-radius:25px;

    backdrop-filter:blur(12px);

    border:1px solid rgba(255,255,255,0.15);

    transition:0.4s;
}

.card:hover{
    transform:translateY(-10px);
}

.avatar{
    width:130px;
    height:130px;

    border-radius:50%;
    object-fit:cover;

    border:5px solid white;

    position:absolute;
    top:0;
    left:50%;

    transform:translate(-50%,-50%);

    cursor:pointer;
}

.card h3{
    font-size:24px;
    margin-top:18px;
    margin-bottom:8px;

    font-family:'Times New Roman', Times, serif;
}

.card p{
    font-size:14px;
}

.email{
    margin:15px;

    padding:10px;

    border-radius:12px;

    background:linear-gradient(90deg,#7b2ff7,#f107a3);

    font-weight:bold;

    font-size:14px;
}

/* ================= DETAIL ================= */

#detail{
    display:none;

    margin:70px 60px;

    padding:30px;

    border-radius:25px;

    background:rgba(255,255,255,.15);

    backdrop-filter:blur(12px);
}

#detail table{
    width:100%;
}

#detail h2{
    font-size:50px;
}

#detail p{
    font-size:24px;
    line-height:2;
}

#foto{
    width:500px;
    border-radius:20px;
}

/* ================= MOBILE ================= */

@media(max-width:1200px){

    .top{
        gap:40px;
    }

    .logo{
        width:500px;
    }

    .desc{
        width:90%;
    }
}

@media(max-width:900px){

    #detail table,
    #detail tr,
    #detail td{
        display:block;
        width:100%;
    }

    #foto{
        width:100%;
        margin-top:30px;
    }

    .card{
        width:90%;
    }

    .logo{
        width:90%;
    }
}

</style>

</head>
<body>

<header>
    <nav>
        <a href="#" class="active">Profile</a>
        <a href="#">Event</a>
        <a href="#">Documentation</a>
        <a href="#">Contact</a>
    </nav>
</header>



<div class="top">

    <img src="{{ asset('images/LOGO.png') }}" class="logo">

    <div class="desc">
        Web ini hadir untuk membantu pengguna menemukan
        berbagai event lari, mulai dari marathon hingga jogging
        dan lomba lari lainnya.<br><br>

        Dengan sistem pendaftaran yang mudah, cepat, dan gratis,
        pengguna dapat dengan nyaman mengikuti berbagai event
        tanpa kendala.<br><br>

        Platform ini dirancang untuk memberikan pengalaman
        terbaik bagi para pecinta olahraga lari.
    </div>

</div>



<div class="card-container">

@foreach($profiles as $profile)

<div class="card">

    <img
        src="{{ asset('images/'.$profile->foto) }}"
        class="avatar"

        onclick="tampilDetail(
            '{{ $profile->nama }}',
            '{{ $profile->deskripsi }}',
            '{{ asset('images/'.$profile->foto) }}'
        )">

    <h3>{{ $profile->nama }}</h3>

    <p>{{ $profile->role }}</p>

    <div class="email">
        {{ $profile->email }}
    </div>

</div>

@endforeach

</div>



<div id="detail">

    <table>

        <tr>

            <td width="60%">

                <h2 id="nama"></h2>

                <p id="deskripsi"></p>

            </td>

            <td width="40%" align="center">

                <img id="foto" src="">

            </td>

        </tr>

    </table>

</div>

<script>

function tampilDetail(nama, deskripsi, foto){

    document.getElementById("detail").style.display="block";

    document.getElementById("nama").innerHTML="Hai, saya "+nama;

    document.getElementById("deskripsi").innerHTML=deskripsi;

    document.getElementById("foto").src=foto;

    document.getElementById("detail").scrollIntoView({
        behavior:"smooth"
    });

}

</script>

</body>
</html>