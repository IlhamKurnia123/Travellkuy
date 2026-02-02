<?php
$router->post('/auth/register', 'AuthController@register');
$router->post('/auth/login', 'AuthController@login');

$router->group(['middleware' => 'auth'], function () use ($router) {
    // Kereta [cite: 51]
    $router->get('/kereta', 'TicketController@indexKereta');
    $router->post('/kereta', 'TicketController@storeKereta');
    $router->put('/kereta/{id}', 'TicketController@updateKereta');
    $router->delete('/kereta/{id}', 'TicketController@destroyKereta');

    // Pesawat [cite: 78]
    $router->get('/pesawat', 'TicketController@indexPesawat');
    $router->post('/pesawat', 'TicketController@storePesawat');
    $router->put('/pesawat/{id}', 'TicketController@updatePesawat');
    $router->delete('/pesawat/{id}', 'TicketController@destroyPesawat');
});