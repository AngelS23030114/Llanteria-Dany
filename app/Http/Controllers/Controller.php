<?php

namespace App\Http\Controllers;
use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    title: "API Llanteria Dany",
    description: "Documentación de la API de Llanteria Dany",
    contact: new OA\Contact(
        name: "API Support",
        email: "support@example.com",
        url: "https://example.com/support"
    ),
    license: new OA\License(
        name: "Apache 2.0",
        url: "https://www.apache.org/licenses/LICENSE-2.0.html"
    )
)]
#[OA\SecurityScheme(
    securityScheme: "sanctum",
    type: "http",
    scheme: "bearer",
    bearerFormat: "token",
    in: "header",
    name: "Authorization"
)]
#[OA\Server(
    url: "/",
    description: "Servidor actual"
)]
abstract class Controller
{
    //
}