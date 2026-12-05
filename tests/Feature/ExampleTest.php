<?php

test('la página principal abre la documentación de Swagger', function () {
    $this->get('/')->assertRedirect('/api/documentation');
});
