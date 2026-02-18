<?php

/*
        Modelo: model.nuevo.php
        Descripción: genera los datos necesarios para añadir nuevo corredor
    */



# Creo un objeto de la clase tabla corredor
$corredores = new Class_tabla_corredores();

# Cargo tabla de categorias
$categorias = $corredores->getCategorias();

# Cargo tabla de categorias
$clubs = $corredores->getClubs();
