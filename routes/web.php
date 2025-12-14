<?php


$router->group(['prefix' => 'clientes'], function () use ($router) {
    $router->post('/', 'ClienteController@store');
    $router->get('/', 'ClienteController@index');
    $router->get('/{id}', 'ClienteController@show');
    $router->put('/{id}', 'ClienteController@update');
    $router->delete('/{id}', 'ClienteController@destroy');
});

$router->group(['prefix' => 'ventas'], function () use ($router) {
    $router->post('/', 'VentaController@store'); 
    $router->get('/', 'VentaController@index');
    $router->get('/{id}', 'VentaController@show');
    $router->put('/{id}', 'VentaController@update');
    $router->delete('/{id}', 'VentaController@destroy');
});