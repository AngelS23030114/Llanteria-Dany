<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;
use OpenApi\Attributes as OA;

class LoginController extends Controller
{
    #[OA\Post(
        path: "/api/login",
        summary: "Iniciar sesión",
        tags: ["Autenticación"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["correo", "contraseña"],
                properties: [
                    new OA\Property(
                        property: "correo",
                        type: "string",
                        format: "email",
                        example: "admin@llanteridany.com"
                    ),
                    new OA\Property(
                        property: "contraseña",
                        type: "string",
                        example: "Password123!"
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Inicio de sesión exitoso"
            ),
            new OA\Response(
                response: 401,
                description: "Credenciales inválidas"
            ),
            new OA\Response(
                response: 422,
                description: "Datos de validación incorrectos"
            )
        ]
    )]
    public function login(Request $request)
    {
        $request->validate([
            'correo' => 'required|email',
            'contraseña' => 'required',
        ]);

        $user = User::where('email', $request->correo)->first();

        if (!$user || !Hash::check($request->contraseña, $user->password)) {
            return response()->json([
                'message' => 'Credenciales inválidas'
            ], Response::HTTP_UNAUTHORIZED);
        }

        return response()->json([
            'data' => [
                'atributos' => [
                    'id' => $user->id,
                    'nombre' => $user->name,
                    'correo' => $user->email,
                ],
                'token' => $user->createToken('token-llanteria')->plainTextToken,
            ],
        ], Response::HTTP_OK);
    }

    #[OA\Post(
        path: "/api/logout",
        summary: "Cerrar sesión",
        tags: ["Autenticación"],
        security: [["sanctum" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Sesión cerrada correctamente"
            ),
            new OA\Response(
                response: 401,
                description: "No autenticado"
            )
        ]
    )]
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Sesión cerrada correctamente'
        ], Response::HTTP_OK);
    }
}
