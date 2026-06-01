<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Agenda Inteligente</title>

<style>
body{margin:0;font-family:Arial;background:#f5f6fa;}

header{
background:#2c3e50;
color:white;
padding:15px;
text-align:center;
}

#calendario{
display:flex;
justify-content:center;
align-items:center;
height:90vh;
}

.cal-box{
width:95%;
background:white;
border-radius:15px;
padding:20px;
}

.nav{display:flex;justify-content:space-between;}

#semana{
display:grid;
grid-template-columns:repeat(7,1fr);
text-align:center;
font-weight:bold;
margin-top:10px;
}

#dias{
display:grid;
grid-template-columns:repeat(7,1fr);
gap:8px;
margin-top:10px;
}

.dia{
background:#ecf0f1;
padding:15px;
border-radius:10px;
cursor:pointer;
text-align:center;
}

.hoy{background:#3498db;color:white;}
.seleccionado{background:#2ecc71 !important;color:white;}

.tiene{background:#f1c40f;color:black;}
.urgente{background:#e74c3c;color:white;}

#menuAcciones{display:none;margin-top:10px;}
#formTexto{display:none;}

#listaTareas img{width:60px;cursor:pointer;}

#modal{
display:none;
position:fixed;
top:0;left:0;
width:100%;height:100%;
background:rgba(0,0,0,0.8);
justify-content:center;
align-items:center;
color:white;
flex-direction:column;
}

#cerrar{
position:absolute;
top:20px;
right:30px;
font-size:30px;
cursor:pointer;
}

#grabando{
display:none;
color:red;
font-weight:bold;
}

#modalImg{
display:none;
position:fixed;
top:0;left:0;
width:100%;height:100%;
background:rgba(0,0,0,0.9);
justify-content:center;
align-items:center;
flex-direction:column;
z-index:9999;
}

#modalImg img{
max-width:90%;
max-height:90%;
border-radius:10px;
}

#cerrarImg{
position:absolute;
top:20px;
right:30px;
font-size:30px;
cursor:pointer;
color:white;
}
</style>
</head>

<body>

<header>
🗓️ Agenda Inteligente  
<div id="contador"></div>
</header>

<div id="calendario">
<div class="cal-box">

<div class="nav">
<button onclick="cambiarMes(-1)">⬅</button>
<h2 id="mesActual"></h2>
<button onclick="cambiarMes(1)">➡</button>
</div>

<div id="semana">
<div>Dom</div><div>Lun</div><div>Mar</div>
<div>Mié</div><div>Jue</div><div>Vie</div><div>Sáb</div>
</div>

<div id="dias"></div>

<div id="menuAcciones">
<h3 id="fechaTexto"></h3>

<button onclick="mostrarTexto()">✍️</button>
<button onclick="iniciarGrabacion()">🎤</button>
<button onclick="detenerGrabacion()">⏹️</button>
<span id="grabando">● Grabando...</span>
<button onclick="subirFoto()">📷</button>

<div id="formTexto">
<select id="tipo">
<option value="tarea">Tarea</option>
<option value="examen">Examen</option>
<option value="proyecto">Proyecto</option>
</select>

<input type="text" id="materia">
<button onclick="guardarTarea()">Guardar</button>
</div>
</div>

<div id="listaTareas"></div>

</div>
</div>

<input type="file" id="fotoInput" hidden accept="image/*">

<div id="modal">
<span id="cerrar" onclick="cerrarModal()">✖</span>
<div id="contenidoModal"></div>
</div>

<div id="modalImg">
    <span id="cerrarImg" onclick="cerrarImg()">✖</span>
    <img id="imgGrande" src="">
</div>
<script>

let fecha=new Date();
let diaSeleccionado=null;
let alertaMostrada=false;

/* AUDIO */
let mediaRecorder;
let audioChunks=[];
let streamGlobal;

/* CALENDARIO */
function renderCalendario(){

let meses=["Enero","Febrero","Marzo","Abril","Mayo","Junio",
"Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre"];

let mes=fecha.getMonth();
let año=fecha.getFullYear();

mesActual.innerText=meses[mes]+" "+año;

let primerDia=new Date(año,mes,1).getDay();
let diasMes=new Date(año,mes+1,0).getDate();

dias.innerHTML="";

let hoy=new Date();

for(let i=0;i<primerDia;i++) dias.innerHTML+="<div></div>";

for(let d=1;d<=diasMes;d++){

let clase="dia";

if(d===hoy.getDate() && mes===hoy.getMonth()) clase+=" hoy";

dias.innerHTML+=`<div class="${clase}" onclick="seleccionarDia(this,${d})">${d}</div>`;
}

fetch("analizar_tareas.php")
.then(r=>r.json())
.then(data=>{

contador.innerText="Urgentes: "+data.urgentes+" | Total: "+data.total;

if(data.urgentes>0 && !alertaMostrada){
modal.style.display="flex";
contenidoModal.innerHTML="<h1>⚠️ Tienes tareas urgentes</h1>";
alertaMostrada=true;
}

document.querySelectorAll(".dia").forEach(d=>{

let dia=d.innerText;
let f=`${año}-${String(mes+1).padStart(2,'0')}-${String(dia).padStart(2,'0')}`;

if(data.urgentesFechas.includes(f)){
d.classList.add("urgente");
}
else if(data.todasFechas.includes(f)){
d.classList.add("tiene");
}

});

});

}

/* SELECCION */
function seleccionarDia(el,dia){
document.querySelectorAll(".dia").forEach(d=>d.classList.remove("seleccionado"));
el.classList.add("seleccionado");

diaSeleccionado=dia;

menuAcciones.style.display="block";
fechaTexto.innerText="Día "+dia;

cargarTareas();
}

/* TEXTO */
function mostrarTexto(){ formTexto.style.display="block"; }

/* CARGAR */
function cargarTareas(){

fetch(`obtener_tareas.php?dia=${diaSeleccionado}&mes=${fecha.getMonth()+1}&anio=${fecha.getFullYear()}`)
.then(r=>r.json())
.then(data=>{

let html="<h3>Tareas</h3>";

data.forEach(t=>{

if(t.tipo=="audio"){
html+=`<p>
🎤 <audio controls src="audios/${t.materia}"></audio>
<button onclick="completar(${t.id})">✔</button>
<button onclick="eliminar(${t.id})">🗑️</button>
</p>`;
}
else if(t.tipo=="foto"){
html+=`<p>
📷 <img src="imagenes/${t.materia}" style="cursor:pointer;" onclick="verImagen('imagenes/${t.materia}')">
<button onclick="completar(${t.id})">✔</button>
<button onclick="eliminar(${t.id})">🗑️</button>
</p>`;
}
else{
html+=`<p>
${t.tipo} - ${t.materia}
<button onclick="completar(${t.id})">✔</button>
<button onclick="eliminar(${t.id})">🗑️</button>
</p>`;
}

});

listaTareas.innerHTML=html;

});

}

/* AUDIO CORRECTO */
function iniciarGrabacion(){

navigator.mediaDevices.getUserMedia({audio:true})
.then(stream=>{

streamGlobal = stream;

mediaRecorder=new MediaRecorder(stream);
audioChunks=[];

mediaRecorder.ondataavailable=e=>{
if(e.data.size>0){
audioChunks.push(e.data);
}
};

mediaRecorder.onstop=guardarAudio; // 🔥 SOLO AQUÍ

mediaRecorder.start();

grabando.style.display="inline";

});
}

function detenerGrabacion(){

if(!mediaRecorder) return;

mediaRecorder.stop();

grabando.style.display="none";

/* apagar micrófono */
if(streamGlobal){
streamGlobal.getTracks().forEach(track=>track.stop());
}

}
/* GUARDAR TEXTO */
function guardarTarea(){

if(!diaSeleccionado){
mostrarMensaje("⚠️ Selecciona un día");
return;
}

if(!materia.value.trim()){
mostrarMensaje("⚠️ Escribe algo");
return;
}

fetch("guardar.php",{
method:"POST",
headers:{"Content-Type":"application/x-www-form-urlencoded"},
body:`tipo=${tipo.value}&materia=${encodeURIComponent(materia.value)}&dia=${diaSeleccionado}&mes=${fecha.getMonth()+1}&anio=${fecha.getFullYear()}`
})
.then(res=>res.text())
.then(r=>{

//console.log("RESPUESTA TEXTO:", r);

//mostrarMensaje("✍️ Guardado");

materia.value="";          // limpiar input
formTexto.style.display="none";

cargarTareas();
renderCalendario();

});

}

/* GUARDAR AUDIO */
function guardarAudio(){

let blob = new Blob(audioChunks, { type: "audio/webm" });

let form=new FormData();
form.append("audio", blob, "audio.webm");
form.append("dia",diaSeleccionado);
form.append("mes",fecha.getMonth()+1);
form.append("anio",fecha.getFullYear());

fetch("guardar_audio.php",{method:"POST",body:form})
.then(res=>res.text())
.then(r=>{
console.log("RESPUESTA:", r);

mostrarMensaje("🎤 Audio guardado");

cargarTareas();
renderCalendario();
});

}

/* FOTO */
function subirFoto(){ fotoInput.click(); }

fotoInput.onchange=function(){
let form=new FormData();
form.append("foto",this.files[0]);
form.append("dia",diaSeleccionado);
form.append("mes",fecha.getMonth()+1);
form.append("anio",fecha.getFullYear());

fetch("subir_foto.php",{method:"POST",body:form})
.then(()=>cargarTareas());
};

function verImagen(src){
document.getElementById("imgGrande").src = src;
document.getElementById("modalImg").style.display = "flex";
}

function cerrarImg(){
document.getElementById("modalImg").style.display = "none";
document.getElementById("imgGrande").src = "";
}

/* COMPLETAR */
function completar(id){
fetch("completar.php?id="+id)
.then(()=>{
mostrarMensaje("✅ Completado");
renderCalendario();
cargarTareas();
});
}

/* ELIMINAR */
function eliminar(id){
fetch("eliminar.php?id="+id)
.then(()=>{
mostrarMensaje("🗑️ Eliminado");
renderCalendario();
cargarTareas();
});
}

/* MODAL */
function mostrarMensaje(txt){
modal.style.display="flex";
contenidoModal.innerHTML=`<h1>${txt}</h1>`;
}

function cerrarModal(){
modal.style.display="none";
}

/* MES */
function cambiarMes(v){
fecha.setMonth(fecha.getMonth()+v);
renderCalendario();
}

renderCalendario();

</script>
</body>
</html>