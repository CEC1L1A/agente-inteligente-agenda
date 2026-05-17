<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Agenda Inteligente</title>

<style>
html, body {
    height: 100%;
    margin: 0;
    font-family: Arial;
    background: #f5f6fa;
    overflow: hidden;
}

body {
    display: flex;
    flex-direction: column;
}

/* Header */
header {
    background: #2c3e50;
    color: white;
    padding: 15px;
    font-size: 22px;
    text-align: center;
}

/* Contenedor principal */
#calendario {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Caja */
.cal-box {
    width: 95%;
    height: 90vh;
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    padding: 20px;
    display: flex;
    flex-direction: column;
}

/* Navegación */
.nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}

button {
    padding: 10px 15px;
    border: none;
    background: #3498db;
    color: white;
    border-radius: 8px;
    cursor: pointer;
    font-size: 16px;
}

button:hover {
    background: #2980b9;
}

/* Mes */
h2 {
    margin: 0;
}

/* Grid */
#dias {
    flex: 1;
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    grid-auto-rows: 1fr;
    gap: 8px;
}

/* Día */
.dia {
    background: #ecf0f1;
    border-radius: 10px;
    cursor: pointer;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: clamp(12px, 2vw, 20px);
    transition: 0.2s;
}

.dia:hover {
    background: #dcdde1;
    transform: scale(1.05);
}

.seleccionado {
    background: #2ecc71 !important;
    color: white;
}

/* FORMULARIO */
#formulario {
    margin-top: 10px;
    display: none;
    padding: 10px;
    border-top: 1px solid #ddd;
}

#formulario input, #formulario select {
    padding: 8px;
    margin: 5px;
}

/* LISTA DE TAREAS */
#listaTareas {
    margin-top: 10px;
    padding: 10px;
    border-top: 1px solid #ddd;
}
</style>
</head>

<body>

<header>
🗓️ Agenda Inteligente de Tareas
</header>

<div id="calendario">

<div class="cal-box">

    <div class="nav">
        <button onclick="cambiarMes(-1)">⬅</button>
        <h2 id="mesActual"></h2>
        <button onclick="cambiarMes(1)">➡</button>
    </div>

    <div id="dias"></div>

    <!-- FORMULARIO -->
    <div id="formulario">
        <h3 id="fechaTexto"></h3>

        <select id="tipo">
            <option value="tarea">Tarea</option>
            <option value="examen">Examen</option>
            <option value="proyecto">Proyecto</option>
        </select>

        <input type="text" id="materia" placeholder="Materia">

        <button onclick="guardarTarea()">Guardar</button>
    </div>

    <!-- LISTA DE TAREAS -->
    <div id="listaTareas"></div>

</div>

</div>

<script>
let fecha = new Date();
window.diaSeleccionado = null;

function renderCalendario() {
    const meses = [
        "Enero","Febrero","Marzo","Abril","Mayo","Junio",
        "Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre"
    ];

    let mes = fecha.getMonth();
    let año = fecha.getFullYear();

    document.getElementById("mesActual").innerText =
        meses[mes] + " " + año;

    let primerDia = new Date(año, mes, 1).getDay();
    let diasMes = new Date(año, mes + 1, 0).getDate();

    let contenedor = document.getElementById("dias");
    contenedor.innerHTML = "";

    for (let i = 0; i < primerDia; i++) {
        contenedor.innerHTML += "<div></div>";
    }

    for (let d = 1; d <= diasMes; d++) {
        contenedor.innerHTML += `
            <div class="dia" onclick="seleccionarDia(this, ${d})">
                ${d}
            </div>
        `;
    }

    // 🔥 AQUÍ VA EL AGENTE INTELIGENTE
    fetch("analizar_tareas.php")
        .then(res => res.json())
        .then(diasUrgentes => {

            document.querySelectorAll(".dia").forEach(d => {

                let mes = fecha.getMonth() + 1;
                let año = fecha.getFullYear();

                let dia = d.innerText;

                let fechaCompleta = `${año}-${String(mes).padStart(2,'0')}-${String(dia).padStart(2,'0')}`;

                if (diasUrgentes.includes(fechaCompleta)) {
                    d.style.background = "#e74c3c";
                    d.style.color = "white";
}

            });

        });
}

function cambiarMes(valor) {
    fecha.setMonth(fecha.getMonth() + valor);
    renderCalendario();
}

function seleccionarDia(elemento, dia) {
    let dias = document.querySelectorAll(".dia");
    dias.forEach(d => d.classList.remove("seleccionado"));

    elemento.classList.add("seleccionado");

    window.diaSeleccionado = dia;

    document.getElementById("formulario").style.display = "block";
    document.getElementById("fechaTexto").innerText =
        "Tarea para el día: " + dia;

    // 🔥 traer tareas del día
    fetch("obtener_tareas.php?dia=" + dia)
    .then(res => res.json())
    .then(data => {

        let html = "<h3>Tareas del día</h3>";

        if (data.length === 0) {
            html += "<p>No hay tareas</p>";
        } else {
            data.forEach(t => {
                html += `<p>📌 ${t.tipo} - ${t.materia}</p>`;
            });
        }

        document.getElementById("listaTareas").innerHTML = html;
    });
}

function guardarTarea() {
    let tipo = document.getElementById("tipo").value;
    let materia = document.getElementById("materia").value;

    fetch("guardar.php", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: `tipo=${tipo}&materia=${materia}&dia=${diaSeleccionado}`
    })
    .then(res => res.text())
    .then(data => {
        document.getElementById("materia").value = "";
        alert("Tarea guardada ✔");

        // refrescar lista
        seleccionarDia(document.querySelector(".seleccionado"), diaSeleccionado);
    });
}

renderCalendario();
</script>

</body>
</html>