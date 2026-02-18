<?php

/*
    Operaciones básicas de archivos

    - copiar
    - eliminar
    - renombrar
    - mover

    Operaciones basicas carpeta
    - renombrar
*/

//Copiar
//copiar el archivo archivo.txt a la carpeta txt
copy('files/archivo.txt', 'files/txt/archivo.txt');

//Copiar
//copiar el archivo archivo2.txt a la carpeta txt
copy('files/archivo2.txt', 'files/txt/archivo2.txt');

//nueva version del archivo.txt
copy('files/archivo.txt', 'files/txt/archivo_ver_new.txt');

//copiar el archivo archivo2.txt a la carpeta txt con otro nombre
copy('files/archivo2.txt', 'files/txt/archivo_ver_new_2.txt');


//copiar un archivo a una carpeta donde ya existe
copy('files/archivo.txt', 'files/txt/archivo_ver_new.txt');

//Cambiar el nombre a un archivo
rename('files/txt/archivo_ver_new.txt', 'files/txt/programa.txt');

//Cambiar el nombre a un archivo
rename('files/txt/archivo_ver_new_2.txt', 'files/txt/programa_2.txt');

//mover un archivo
//Cambiar el nombre a un archivo
rename('files/txt/archivo_ver_new_2.txt', 'files/txt/programa.txt');

# ------------------ Renombrar ------------------
    // Cambiar el nombre a un archivo
    rename('files/txt/archivo.txt', 'files/txt/archivo_renombrado.txt');

    # ------------------ Mover ------------------ 
    // Mover el archivo 'archivo3.txt' a la carpeta files/txt
    rename('files/archivo3.txt', 'files/txt/archivo3.txt');

    # ------------------ Eliminar ------------------
    // Eliminar el archivo 'archivo.txt' de la carpeta files/txt
    unlink('files/txt/archivo.txt');

