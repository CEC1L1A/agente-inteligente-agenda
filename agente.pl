:- dynamic tarea/5.

% ejemplo de fecha actual
fecha_actual(2026_05_13).

% 🔥 REGLA 1: tarea urgente (es hoy y pendiente)
es_urgente(ID) :-
    tarea(ID, _, _, Fecha, pendiente),
    fecha_actual(Fecha).

% 🔥 REGLA 2: examen cercano
es_examen(ID) :-
    tarea(ID, examen, _, _, pendiente).

% 🔥 REGLA 3: muchas tareas el mismo día
muchas_tareas(Fecha) :-
    findall(ID, tarea(ID, _, _, Fecha, pendiente), Lista),
    length(Lista, N),
    N >= 3.