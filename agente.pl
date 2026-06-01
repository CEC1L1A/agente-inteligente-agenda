:- dynamic tarea/5.
:- dynamic fecha_actual/1.
 
% urgente si es hoy
es_urgente(ID) :-
    tarea(ID, _, _, Fecha, 'pendiente'),
    fecha_actual(Fecha).
 
% urgente si es examen
es_urgente(ID) :-
    tarea(ID, 'examen', _, _, 'pendiente').
 
% urgente si ya paso la fecha
es_urgente(ID) :-
    tarea(ID, _, _, Fecha, 'pendiente'),
    fecha_actual(Hoy),
    Fecha @< Hoy.
 
% muchas tareas ese dia
muchas_tareas(Fecha) :-
    findall(X, tarea(X, _, _, Fecha, 'pendiente'), L),
    length(L, N),
    N >= 3.
 
% urgente por saturacion
es_urgente(ID) :-
    tarea(ID, _, _, Fecha, 'pendiente'),
    muchas_tareas(Fecha).
 