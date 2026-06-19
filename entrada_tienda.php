<!DOCTYPE html>
<html lang="es">

<head>
<meta charset="UTF-8">
<title>DUREZA SPORTS | Bienvenido</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    height:100vh;
    overflow:hidden;
    background:#000;
    font-family:Arial, Helvetica, sans-serif;
}


/* =============================
   FONDO ESTADIO
============================= */

.estadio{
    position: fixed;
    width: 100%;
    height: 100%;

    background:
    linear-gradient(
        rgba(0,0,0,0.45),
        rgba(0,0,0,0.75)
    ),
    url("images/estadio-europeo.png");

    background-size: cover;
    background-position: center center;
    background-repeat: no-repeat;

    animation: zoomEstadio 10s ease-in-out forwards;
}


/* Efecto de cámara acercándose al campo */
@keyframes zoomEstadio {

    from{
        transform: scale(1);
    }

    to{
        transform: scale(1.15);
    }

}


/* =============================
   REFLECTORES
============================= */

.reflector{

    position:absolute;
    width:400px;
    height:100vh;
    background:
    linear-gradient(
        rgba(255,255,255,.35),
        transparent
    );

    filter: blur(50px);

    transform-origin: top center;

    animation:moverLuz 6s infinite alternate;

}

.reflector1{
    left:10%;
}

.reflector2{
    right:10%;
    animation-delay:2s;
}


@keyframes moverLuz{

0%{
    transform:
    rotate(-25deg);
}

100%{
    transform:
    rotate(25deg);
}

}


/* =============================
   NIEBLA
============================= */

.niebla{

position:absolute;
bottom:0;
width:200%;
height:250px;

background:
radial-gradient(
circle,
rgba(255,255,255,.3),
transparent 70%);

animation:
moverNiebla 20s linear infinite;

}


@keyframes moverNiebla{

from{
transform:translateX(-40%);
}

to{
transform:translateX(0);
}

}


/* =============================
   CONTENIDO
============================= */

.contenido{

position:absolute;

width:100%;
height:100%;

display:flex;
flex-direction:column;

justify-content:center;
align-items:center;

z-index:20;

color:white;

}


/* LOGO */

.logo{

font-size:70px;

font-weight:900;

letter-spacing:8px;

color:white;

text-shadow:
0 0 10px red,
0 0 25px red,
0 0 50px red;


animation:
entrada 2s ease,
brillo 2s infinite;

}


@keyframes entrada{

from{
opacity:0;
transform:
translateY(80px)
scale(.5);
}


to{
opacity:1;
transform:
translateY(0)
scale(1);
}

}


@keyframes brillo{

50%{
text-shadow:
0 0 15px #ff0000,
0 0 40px #ff0000,
0 0 70px #ff3333;
}

}



/* FRASE */

.frase{

margin-top:20px;

font-size:22px;

letter-spacing:6px;

color:#f5f5f5;

}


/* BALON */

.balon{

font-size:90px;

margin:40px;


animation:
girar 4s linear infinite,
saltar 2s ease infinite;

filter:
drop-shadow(0 25px 15px black);

}


@keyframes girar{

from{
transform:rotate(0deg);
}

to{
transform:rotate(360deg);
}

}


@keyframes saltar{

50%{
margin-top:20px;
}

}


/* CARGA */

.textoCarga{

font-size:18px;

margin-top:15px;

}


.barra{

width:300px;

height:8px;

background:#222;

border-radius:10px;

overflow:hidden;

margin-top:15px;

}


.progreso{

height:100%;

background:
linear-gradient(
90deg,
#008000,
#ffffff,
#ff0000);

animation:
cargar 10s linear forwards;

}


@keyframes cargar{

from{
width:0;
}

to{
width:100%;
}

}



/* =========================
   PARTÍCULAS
========================= */

.particula{

position:absolute;

color:white;

font-size:20px;

opacity:.6;

animation:
subir 8s linear infinite;

}


@keyframes subir{

from{

transform:
translateY(100vh);

opacity:0;

}


30%{
opacity:1;
}


to{

transform:
translateY(-100px);

opacity:0;

}

}


</style>

</head>


<body>


<div class="estadio">

<div class="reflector reflector1"></div>

<div class="reflector reflector2"></div>

<div class="niebla"></div>

</div>



<div class="contenido">


<div class="logo">
DUREZA SPORTS
</div>


<div class="frase">
EL PARTIDO ESTÁ POR COMENZAR
</div>


<div class="balon">
⚽
</div>


<div class="textoCarga">
PREPARANDO EL CAMPO...
</div>


<div class="barra">

<div class="progreso"></div>

</div>


</div>


<script>


/* Crear partículas */

for(let i=0; i<50; i++){

let p = document.createElement("div");

p.className="particula";

p.innerHTML="✨";

p.style.left=Math.random()*100+"%";

p.style.animationDelay=Math.random()*8+"s";

document.body.appendChild(p);

}


/* Entrar a la tienda */

setTimeout(function(){

window.location="articulos.php";

},10000);


</script>


</body>

</html>